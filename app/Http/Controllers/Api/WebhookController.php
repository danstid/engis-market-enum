<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function paystack(Request $request): JsonResponse
    {
        // Signature verification will be implemented in PaymentService phase
        return response()->json(['status' => 'received']);
    }

    public function flutterwave(Request $request): JsonResponse
    {
        return response()->json(['status' => 'received']);
    }
}
