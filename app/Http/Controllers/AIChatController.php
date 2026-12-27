<?php

namespace App\Http\Controllers;

use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AIChatController extends Controller
{
    public function sendMessage(Request $request, AIService $ai)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        try {
            $reply = $ai->chat($validated['message']);

            return response()->json([
                'success' => true,
                'reply' => $reply,
            ]);

        } catch (\Throwable $e) {
            Log::error('AI Chat Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'reply' => 'Maaf, AI FLORISTKITA sedang mengalami gangguan. Silakan coba kembali.',
            ], 500);
        }
    }
}
