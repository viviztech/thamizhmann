<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'nullable|string|max:100',
        ]);

        if (Subscriber::where('email', $request->email)->where('status', 'active')->exists()) {
            return response()->json(['message' => 'ஏற்கனவே சந்தா செய்யப்பட்டுள்ளது.'], 422);
        }

        $subscriber = Subscriber::updateOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'status' => 'active',
                'source' => 'api',
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ]
        );

        return response()->json(['message' => 'சந்தா வெற்றிகரமாக சேர்க்கப்பட்டது.'], 201);
    }
}
