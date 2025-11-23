<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class AreaController extends BaseController
{
    public function calculate(Request $request)
    {
        $data = $request->json()->all();

        if (!isset($data['radius'])) {
            return response()->json([
                'error' => 'Input radius tidak valid.'
            ], 422);
        }

        if (!is_numeric($data['radius'])) {
            return response()->json([
                'error' => 'Radius harus berupa angka.'
            ], 422);
        }

        $radius = (float) $data['radius'];

        if ($radius < 0) {
            return response()->json([
                'error' => 'Radius harus berupa angka non-negatif.'
            ], 422);
        }

        // Hitung luas lingkaran
        $luas = pi() * $radius * $radius;

        // Response JSON
        return response()->json([
            'Radius' => $radius,
            'Luas Lingkaran'   => round($luas, 6)
        ]);
    }
}
