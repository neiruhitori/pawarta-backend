<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    public function sendBulkMessage(Request $request)
    {
        try {
            $sessionId = $request->input('session');
            $data = json_decode($request->input('data'), true);
            $delay = $request->input('delay', 1000);

            if (!$sessionId) {
                Log::error('Session ID not found');
                return response()->json([
                    'status' => false,
                    'data' => [
                        'error' => 'Session Not Found',
                    ],
                ], 400);
            }

            foreach ($data as $dt) {
                $to = $dt['to'];
                $text = $dt['text'];
                $isGroup = $dt['isGroup'] ?? false;
                $mediaFile = $request->file('media');
                $filename = $mediaFile ? $mediaFile->getClientOriginalName() : null;
                $media = null;

                if ($mediaFile) {
                    $mediaPath = $mediaFile->store('media', 'public');
                    $media = Storage::disk('public')->path($mediaPath);
                }

                $payload = [
                    'session' => $sessionId,
                    'to' => $to,
                    'text' => $text,
                    'isGroup' => $isGroup,
                ];

                if ($media) {
                    $payload['filename'] = $filename;
                    $payload['media'] = $media;
                }

                Log::info('Sending payload', $payload);

                $response = Http::post('http://localhost:5000/send-message', $payload);
                Log::info('Response from send-message', $response->json());

                usleep($delay * 1000);
            }

            return response()->json([
                'status' => true,
                'data' => [
                    'message' => 'Bulk Message is Processing',
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error in sendBulkMessage: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'status' => false,
                'data' => [
                    'error' => 'Internal Server Error',
                ],
            ], 500);
        }
    }
}
