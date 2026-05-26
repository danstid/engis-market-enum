<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(): JsonResponse    { return response()->json(['data' => []]); }
    public function store(Request $r): JsonResponse  { return response()->json([], 201); }
    public function show($id): JsonResponse  { return response()->json(['data' => []]); }
    public function update(Request $r, $id): JsonResponse { return response()->json(['data' => []]); }
    public function generateQr($id): JsonResponse { return response()->json(['data' => []]); }
    public function verifyByToken(string $token): JsonResponse { return response()->json(['data' => []]); }
}
