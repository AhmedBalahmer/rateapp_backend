<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Place $place)
    {
        $reviews = $place->reviews()
            ->with('user:id,name')
            ->latest()
            ->paginate(20);

        return response()->json($reviews);
    }

    public function store(Request $request, Place $place)
    {
        $data = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        
        $review = Review::updateOrCreate(
            [
                'user_id'  => $request->user()->id,
                'place_id' => $place->id,
            ],
            [
                'rating'  => $data['rating'],
                'comment' => $data['comment'] ?? '',
            ]
        );

        $stats = $place->reviews()
            ->selectRaw('COUNT(*) as count, AVG(rating) as avg')
            ->first();

        $place->update([
            'avg_rating'   => $stats->avg ?? 0,
            'rating_count' => $stats->count ?? 0,
        ]);

        return response()->json([
            'message' => 'Review saved',
            'review'  => $review->load('user:id,name'),
        ], 201);
    }
}