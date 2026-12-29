<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::query()
            ->with(['user:id,name', 'product:id,name'])
            ->latest()
            ->paginate(15);

        $ratingStats = [];
        for ($r = 5; $r >= 1; $r--) {
            $ratingStats[$r] = Review::where('rating', $r)->count();
        }

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'ratingStats' => $ratingStats,
            'totalReviews' => Review::count(),
            'avgRating' => round((float) Review::avg('rating'), 1),
        ]);
    }

    public function toggleApproval(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        return back()->with('status', 'Status visibilitas ulasan diperbarui.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'Ulasan berhasil dihapus.');
    }
}
