<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // Get all movies and search movies
    public function index(Request $request)
    {
        $query = Movie::query();

        // Search by title or description
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('Title', 'like', "%{$search}%")
                  ->orWhere('Description', 'like', "%{$search}%");
            });
        }

        $movies = $query->get();

        return response()->json([
            'success' => true,
            'message' => $movies->isEmpty()
                ? 'No movies found'
                : 'Movies retrieved successfully',
            'data' => $movies
        ]);
    }

    // Get movie details
    public function show($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Movie details retrieved successfully',
            'data' => $movie
        ]);
    }
}
