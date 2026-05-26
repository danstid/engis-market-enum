<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function send(Request $r): JsonResponse     { return response()->json(['data' => []]); }
    public function sendBulk(Request $r): JsonResponse { return response()->json(['data' => []]); }
}
