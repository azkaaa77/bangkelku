<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
            'product_id' => ['nullable', 'exists:products,id'],
        ]);

        $review = Review::create([
            'user_id' => Auth::id(),
            'product_id' => $validated['product_id'] ?? null,
            'rating' => $validated['rating'],
            'comment' => strip_tags($validated['comment']),
            'is_approved' => true,
        ]);

        $review->load(['user:id,name', 'product:id,name']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Ulasan Anda telah dipublikasikan.',
                'review' => [
                    'id' => $review->id,
                    'author' => $review->user?->name,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'created_at' => $review->created_at->translatedFormat('d M Y'),
                ],
            ], 201);
        }

        return back()->with('status', 'Ulasan Anda telah dipublikasikan.');
    }
}
