<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShopOwnerController extends Controller
{
    public function shop(Request $r): JsonResponse            { return response()->json(['data' => []]); }
    public function bills(Request $r): JsonResponse           { return response()->json(['data' => []]); }
    public function payments(Request $r): JsonResponse        { return response()->json(['data' => []]); }
    public function receipts(Request $r): JsonResponse        { return response()->json(['data' => []]); }
    public function initiatePayment(Request $r): JsonResponse { return response()->json(['data' => []]); }
}
