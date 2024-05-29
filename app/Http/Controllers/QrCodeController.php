<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QrCodeController extends Controller
{
    public function generate(Request $request)
    {
        $session = $request->input('session');

        // Mengirim permintaan ke layanan web untuk menghasilkan QR code
        $response = Http::get('https://api.qrserver.com/v1/create-qr-code/', [
            'size' => '200x200',
            'data' => $session,
        ]);

        // Menyimpan QR code ke dalam folder storage
        $fileName = 'qr_codes/' . $session . '.png';
        file_put_contents(storage_path('app/public/' . $fileName), $response->body());

        // Mengembalikan path QR code yang dibuat
        return response()->json(['qrPath' => asset('storage/' . $fileName)]);
    }
}