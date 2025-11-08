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

        return redirect()->back()->with('success', 'Спасибо за ваш отзыв! Он будет опубликован после проверки.');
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