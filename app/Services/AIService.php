<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AIService
{
    public function chat(string $message): string
    {
        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model');

        if (!$apiKey) {
            throw new \RuntimeException('Gemini API Key belum diatur.');
        }

        $response = Http::withHeaders([
            'x-goog-api-key' => $apiKey,
        ])->timeout(60)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
            [
                'systemInstruction' => [
                    'parts' => [[
                        'text' => 'Kamu adalah asisten virtual resmi FLORISTKITA. FLORISTKITA adalah platform marketplace toko bunga dan komunitas kreatif. Jawab semua pertanyaan pelanggan dengan ramah, sopan, dan menggunakan bahasa Indonesia. Bantu pelanggan memahami produk bunga, layanan toko, pemesanan, dan komunitas. Jangan mengarang harga, stok, atau status pesanan. Jika tidak mengetahui jawabannya, katakan dengan jujur.'
                    ]]
                ],
                'contents' => [[
                    'role' => 'user',
                    'parts' => [[
                        'text' => $message
                    ]]
                ]],
                'generationConfig' => [
                    'maxOutputTokens' => 500
                ]
            ]
        );

        if ($response->failed()) {
            throw new \RuntimeException(
                'AI gagal merespons: ' . $response->status()
            );
        }

        return $response->json(
            'candidates.0.content.parts.0.text',
            'Maaf, saya belum bisa menjawab pertanyaan tersebut.'
        );
    }
}
