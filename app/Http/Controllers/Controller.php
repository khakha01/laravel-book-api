<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

abstract class Controller
{
    public function sendSuccessResponse($data = [], $code = 200, $success = true, $msg = 'success'): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'code' => $code,
            'success' => $success,
            'msg' => $msg,
        ], $code);
    }

    public function sendErrorResponse($error = '', $code = 400): JsonResponse
    {
        $data = [
            'code' => $code,
            'success' => false,
            'msg' => $error,
            'data' => null,
            'time' => time()
        ];

        return response()->json($data, $code);
    }

    public function sendPaginateResponse(?LengthAwarePaginator $paginator = null): JsonResponse
    {
        return response()->json([
            'code' => 200,
            'success' => true,
            'data' => [
                'data' => $paginator->items(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ]
            ],
            'time' => now()->timestamp,
        ]);
    }
}

/**
 * API Response Base
 *
 * Định nghĩa một chuẩn JSON format thống nhất, giúp frontend dễ parse dữ liệu vì luôn có cùng format
 */
