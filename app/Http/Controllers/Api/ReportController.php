<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function summary(): JsonResponse  { return response()->json(['data' => []]); }
    public function revenue(): JsonResponse  { return response()->json(['data' => []]); }
    public function insurance(): JsonResponse { return response()->json(['data' => []]); }
}
