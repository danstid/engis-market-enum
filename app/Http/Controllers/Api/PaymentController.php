<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\InitializePaymentRequest;
use App\Http\Requests\Payment\OfflinePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Bill;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Services\ReceiptService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
        private readonly ReceiptService $receiptService,
    ) {}

    // ── 1. POST /api/payments/initialize ─────────────────────────────────────

    public function initiateOnline(InitializePaymentRequest $request): JsonResponse
    {
        $data = $request->validated();
        $bill = Bill::findOrFail($data['bill_id']);

        $result = $this->paymentService->initializeOnline(
            $bill,
            $data['channel'],
            $data['idempotency_key'],
            $data['callback_url'] ?? null
        );

        $status = $result['already_exists'] ? 200 : 201;

        return response()->json([
            'message'      => $result['already_exists'] ? 'Existing pending payment returned.' : 'Payment initialized.',
            'checkout_url' => $result['checkout_url'],
            'data'         => new PaymentResource($result['payment']),
        ], $status);
    }

    // ── 2. GET /api/payments/verify/{reference} ───────────────────────────────

    public function verify(string $reference): JsonResponse
    {
        $payment = $this->paymentService->verifyOnline($reference);

        return response()->json([
            'message' => $payment->status === 'completed' ? 'Payment verified successfully.' : 'Payment verification failed.',
            'data'    => new PaymentResource($payment),
        ]);
    }

    // ── 3. POST /api/payments/offline ─────────────────────────────────────────

    public function recordCash(OfflinePaymentRequest $request): JsonResponse
    {
        $data    = $request->validated();
        $bill    = Bill::findOrFail($data['bill_id']);
        $payment = $this->paymentService->recordOffline($bill, $data, $request->user()->id);

        return response()->json([
            'message' => 'Payment recorded successfully.',
            'data'    => new PaymentResource($payment),
        ], 201);
    }

    // ── 4. GET /api/payments ──────────────────────────────────────────────────

    public function index(Request $request): JsonResponse
    {
        $query = Payment::with(['bill', 'shop', 'collectedBy', 'receipt'])
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }
        if ($request->filled('channel')) {
            $query->where('payment_channel', $request->channel);
        }
        if ($request->filled('shop_id')) {
            $query->where('shop_id', $request->shop_id);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $payments = $query->paginate($request->integer('per_page', 20));

        return response()->json([
            'data' => PaymentResource::collection($payments->items()),
            'meta' => [
                'total'        => $payments->total(),
                'current_page' => $payments->currentPage(),
                'last_page'    => $payments->lastPage(),
                'per_page'     => $payments->perPage(),
            ],
        ]);
    }

    // ── 5. GET /api/payments/{payment}/receipt ────────────────────────────────

    public function receipt(Payment $payment): mixed
    {
        $payment->loadMissing(['bill.billType', 'shop.market', 'shop.line', 'shop.category']);

        $receipt = $this->receiptService->generate($payment);

        return $this->receiptService->getDownloadResponse($receipt);
    }

    // ── Legacy show ───────────────────────────────────────────────────────────

    public function show(Payment $payment): JsonResponse
    {
        $payment->load(['bill', 'shop', 'collectedBy', 'receipt']);

        return response()->json(['data' => new PaymentResource($payment)]);
    }
}
