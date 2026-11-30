<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Store\Models\ProductReview;

class AdminReviewController extends Controller
{
    public function index()
    {
        $reviews = ProductReview::with('product:id,name,slug')->latest()->paginate(20);

        return view('admin.store.reviews.index', compact('reviews'));
    }

    public function toggle(int $id)
    {
        $review = ProductReview::findOrFail($id);
        $review->update(['is_approved' => ! $review->is_approved]);

        return back()->with('success', 'Status ulasan diperbarui.');
    }

    public function destroy(int $id)
    {
        ProductReview::findOrFail($id)->delete();

        return back()->with('success', 'Ulasan dihapus.');
    }
}
