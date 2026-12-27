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
            $body = mb_substr($response->body(), 0, 500);
            throw new \RuntimeException(
                'AI gagal merespons: ' . $response->status() . ' | ' . $body
            );
        }

        $parts = $response->json('candidates.0.content.parts', []);
        if (is_array($parts)) {
            foreach ($parts as $part) {
                if (!empty($part['thought'])) {
                    continue;
                }
                if (isset($part['text']) && trim((string) $part['text']) !== '') {
                    return (string) $part['text'];
                }
            }
        }

        return 'Maaf, saya belum bisa menjawab pertanyaan tersebut.';
    }
}
