<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(): JsonResponse    { return response()->json(['data' => []]); }
    public function store(Request $r): JsonResponse  { return response()->json([], 201); }
    public function show($id): JsonResponse  { return response()->json(['data' => []]); }
    public function update(Request $r, $id): JsonResponse { return response()->json(['data' => []]); }
    public function destroy($id): JsonResponse { return response()->json([], 204); }
    public function assignRole(Request $r, $id): JsonResponse { return response()->json(['data' => []]); }
    public function toggleActive(Request $r, $id): JsonResponse { return response()->json(['data' => []]); }
}
