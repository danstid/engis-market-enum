<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Receipt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class ReceiptService
{
    public function generate(Payment $payment): Receipt
    {
        $payment->loadMissing(['bill.billType', 'shop.market', 'shop.line', 'shop.category']);

        $receipt = $payment->receipt;

        if (! $receipt) {
            $receipt = Receipt::create([
                'receipt_number' => 'RCP-' . strtoupper(Str::random(10)),
                'payment_id'     => $payment->id,
                'bill_id'        => $payment->bill_id,
                'shop_id'        => $payment->shop_id,
                'amount'         => $payment->amount,
                'billing_year'   => $payment->bill->year,
                'qr_code'        => Str::uuid()->toString(),
                'generated_at'   => now(),
            ]);
        }

        if (! $receipt->pdf_path) {
            $pdfPath = $this->renderPdf($receipt, $payment);
            $receipt->update(['pdf_path' => $pdfPath]);
        }

        return $receipt->fresh();
    }

    private function renderPdf(Receipt $receipt, Payment $payment): string
    {
        $shop    = $payment->shop;
        $bill    = $payment->bill;
        $verifyUrl = url("/verify/receipt/{$receipt->qr_code}");

        // Generate QR code PNG for embedding in PDF
        $qrPng = $this->buildQrPng($verifyUrl);

        $html = View::make('receipts.pdf', compact('receipt', 'payment', 'shop', 'bill', 'qrPng', 'verifyUrl'))->render();

        $pdf = $this->htmlToPdf($html);

        $path = sprintf(
            'receipts/%d/%02d/%s.pdf',
            now()->year,
            now()->month,
            $receipt->receipt_number
        );

        Storage::disk('local')->put($path, $pdf);

        return $path;
    }

    private function buildQrPng(string $data): string
    {
        $result = \Endroid\QrCode\Builder\Builder::create()
            ->writer(new \Endroid\QrCode\Writer\PngWriter())
            ->data($data)
            ->encoding(new \Endroid\QrCode\Encoding\Encoding('UTF-8'))
            ->errorCorrectionLevel(\Endroid\QrCode\ErrorCorrectionLevel::High)
            ->size(200)
            ->margin(5)
            ->build();

        return 'data:image/png;base64,' . base64_encode($result->getString());
    }

    private function htmlToPdf(string $html): string
    {
        // Uses Dompdf if available, falls back to raw HTML stored as-is
        if (class_exists(\Dompdf\Dompdf::class)) {
            $dompdf = new \Dompdf\Dompdf(['isRemoteEnabled' => true]);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            return $dompdf->output();
        }

        // Fallback: store HTML (install dompdf/dompdf for real PDFs)
        return $html;
    }

    public function getDownloadResponse(Receipt $receipt): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        abort_unless($receipt->pdf_path && Storage::disk('local')->exists($receipt->pdf_path), 404, 'Receipt PDF not found.');

        return Storage::disk('local')->download(
            $receipt->pdf_path,
            $receipt->receipt_number . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }
}
