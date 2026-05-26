<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function push(Request $r): JsonResponse { return response()->json(['synced' => 0]); }
    public function pull(Request $r): JsonResponse { return response()->json(['data' => []]); }
}
