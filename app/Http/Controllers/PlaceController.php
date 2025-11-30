<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function index(Request $request)
    {
        $query = Place::query();

        
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $places = $query->orderByDesc('avg_rating')->paginate(20);

        return response()->json($places);
    }

    public function show(Place $place)
    {
        $place->load(['reviews.user']);

        return response()->json($place);
    }
    
}