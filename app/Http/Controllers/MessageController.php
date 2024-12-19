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

                $response = Http::post('https://blastengine.awandigital.id/send-message', $payload);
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

    public function sendTestMessage(Request $request)
    {
        try {
            $apiKey = $request->header('x-api-key');
            if (!$apiKey) {
                return response()->json([
                    'status' => false,
                    'data' => [
                        'error' => 'API Key is required',
                    ],
                ], 401);
            }

            $validApiKey = $this->validateApiKey($apiKey);
            if (!$validApiKey) {
                return response()->json([
                    'status' => false,
                    'data' => [
                        'error' => 'Invalid API Key',
                    ],
                ], 403);
            }

            $sessionId = $request->input('session');
            $testPhoneNumber = $request->input('testPhoneNumber', '6281234567890');

            if (!$sessionId) {
                Log::error('Session ID not found');
                return response()->json([
                    'status' => false,
                    'data' => [
                        'error' => 'Session Not Found',
                    ],
                ], 400);
            }

            $testMessage = $request->input('testMessage', 'This Is Test Message');

            $payload = [
                'session' => $sessionId,
                'to' => $testPhoneNumber,
                'text' => $testMessage,
                'isGroup' => false,
            ];

            Log::info('Sending test message', $payload);

            $response = Http::post('https://blastengine.awandigital.id/send-message', $payload);
            $responseData = $response->json();

            Log::info('Response from test message', $responseData);

            if ($response->successful()) {
                return response()->json([
                    'status' => true,
                    'data' => [
                        'message' => 'Test message sent successfully',
                        'response' => $responseData,
                    ],
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'data' => [
                        'error' => 'Failed to send test message',
                        'response' => $responseData,
                    ],
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Error in sendTestMessage: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'status' => false,
                'data' => [
                    'error' => 'Internal Server Error',
                ],
            ], 500);
        }
    }

    private function validateApiKey($apiKey)
    {
        $userToken = \DB::table('user_tokens')->where('token', $apiKey)->first();
        return $userToken ? true : false;
    }

    public function updateUserTemplate(Request $request)
    {
        try {
            $userId = $request->input('user_id');
            $templateContent = $request->input('template');
            $templateName = $request->input('template_name');

            if (!$userId) {
                return response()->json([
                    'status' => false,
                    'data' => [
                        'error' => 'User ID is required',
                    ],
                ], 400);
            }

            $existingTemplate = \DB::table('template')->where('user_id', $userId)->first();

            if ($existingTemplate) {
                \DB::table('template')->where('id', $existingTemplate->id)->update([
                    'nama_template' => $templateContent ? $templateName : 'No Template',
                    'preview_template' => $templateContent ? $templateContent : '',
                    'updated_at' => now(),
                ]);

                \DB::table('users')->where('id', $userId)->update([
                    'id_template' => $existingTemplate->id,
                ]);

                return response()->json([
                    'status' => true,
                    'data' => [
                        'message' => 'Template updated successfully',
                        'template_id' => $existingTemplate->id,
                    ],
                ]);
            } else {
                $templateId = \DB::table('template')->insertGetId([
                    'user_id' => $userId,
                    'nama_template' => $templateContent ? $templateName : 'No Template',
                    'preview_template' => $templateContent ? $templateContent : '',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                \DB::table('users')->where('id', $userId)->update([
                    'id_template' => $templateId,
                ]);

                return response()->json([
                    'status' => true,
                    'data' => [
                        'message' => 'Template created with No Template',
                        'template_id' => $templateId,
                    ],
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error in updateUserTemplate: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'status' => false,
                'data' => [
                    'error' => 'Internal Server Error',
                ],
            ], 500);
        }
    }

    public function getUserTemplate($userId)
    {
        try {
            $template = \DB::table('template')->where('user_id', $userId)->first();

            if (!$template) {
                return response()->json([
                    'status' => false,
                    'data' => [
                        'message' => 'No template found for this user',
                    ],
                ], 404);
            }

            return response()->json([
                'status' => true,
                'data' => [
                    'template' => [
                        'id' => $template->id,
                        'nama_template' => $template->nama_template,
                        'preview_template' => $template->preview_template,
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getUserTemplate: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json([
                'status' => false,
                'data' => [
                    'error' => 'Internal Server Error',
                ],
            ], 500);
        }
    }

    public function sendMessageWithTemplate(Request $request)
    {
        try {
            $apiKey = $request->header('x-api-key');
            if (!$apiKey) {
                return response()->json([
                    'status' => false,
                    'data' => [
                        'error' => 'API Key is required',
                    ],
                ], 401);
            }

            $userToken = \DB::table('user_tokens')->where('token', $apiKey)->first();
            if (!$userToken) {
                return response()->json([
                    'status' => false,
                    'data' => [
                        'error' => 'Invalid API Key',
                    ],
                ], 403);
            }

            $sessionId = (string)$userToken->user_id;

            $template = \DB::table('template')->where('user_id', $sessionId)->first();
            if (!$template) {
                return response()->json([
                    'status' => false,
                    'data' => [
                        'error' => 'No template found for this user',
                    ],
                ], 404);
            }

            // Ambil data request
            $phoneNumber = $request->input('phone_number');
            $namaPelanggan = $request->input('name');
            $namaBranch = $request->input('branch_name');
            $kodeBooking = $request->input('booking_code');
            $noAntrian = $request->input('queue_number');
            $tanggal = $request->input('appointment_date');
            $startTime = $request->input('start_time');
            $endTime = $request->input('end_time');
            $namaLayanan = $request->input('service_name');
            $lokasi = $request->input('address');
            $bookingStatus = $request->input('booking_status');
            $linkBranch = $request->input('link_branch');

            // Format pesan berdasarkan template
            $message = str_replace(
                ['{nama-pelanggan}', '{nama-branch}', '{kode-booking}', '{no-antrian}', '{tanggal}', '{jam-mulai}', '{jam-berakhir}', '{nama-layanan}', '{alamat}', '{booking-status}', '{link-branch}'],
                [$namaPelanggan, $namaBranch, $kodeBooking, $noAntrian, $tanggal, $startTime, $endTime, $namaLayanan, $lokasi, $bookingStatus, $linkBranch],
                $template->preview_template
            );

            // Payload untuk pengiriman pesan
            $payload = [
                'session' => $sessionId,  // Menggunakan user_id sebagai sessionId
                'to' => $phoneNumber,
                'text' => $message,
                'isGroup' => false, // Asumsikan bukan pesan ke grup
            ];

            Log::info('Sending message with template', $payload);

            // Kirim pesan menggunakan HTTP request ke service WhatsApp
            $response = Http::post('https://blastengine.awandigital.id/send-message', $payload);
            $responseData = $response->json();

            Log::info('Response from send-message', $responseData);

            // Cek apakah pengiriman berhasil
            if ($response->successful()) {
                return response()->json([
                    'status' => true,
                    'data' => [
                        'message' => 'Message sent successfully',
                        'response' => $responseData,
                    ],
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'data' => [
                        'error' => 'Failed to send message',
                        'response' => $responseData,
                    ],
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Error in sendMessageWithTemplate: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'status' => false,
                'data' => [
                    'error' => 'Internal Server Error',
                ],
            ], 500);
        }
    }

}
