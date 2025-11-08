<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    // Публичный метод для создания отзыва
    public function store(Request $request)
    {
        $validated = $request->validate([
            'author_name' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'rating' => 'required|integer|between:1,5'
        ]);

        Review::create($validated);

        // Редирект с параметром успеха
        return redirect()->back()->with('success', 'Отзыв отправлен!')->with('review_success', true);
    }

    public function index()
    {
        $reviews = Review::where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('reviews.index', compact('reviews'));
    }

    // Методы админки (защищены через маршруты)
    public function adminIndex()
    {
        $reviews = Review::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.reviews', compact('reviews'));
    }

    public function approve($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => true]);

        return redirect()->route('admin.reviews')->with('success', 'Отзыв одобрен и опубликован');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()->route('admin.reviews')->with('success', 'Отзыв удален');
    }
}