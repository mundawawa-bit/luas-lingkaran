<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class AreaController extends BaseController
{
    public function calculate(Request $request)
    {
        $data = $request->json()->all();

        //kalo angkanya ga ada atau bukan angka
        if (!isset($data['radius'])) {
            return response()->json([
                'error' => 'Input radius tidak valid.'
            ], 422);
        }

        //kalo yg di input bukan angka
        if (!is_numeric($data['radius'])) {
            return response()->json([
                'error' => 'Radius harus berupa angka.'
            ], 422);
        }

        $radius = (float) $data['radius'];

        //kalo radius yg di input angka negatif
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
