<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ReviewResource;
use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Метод возвращает все отзывы со всех сайтов текущего авторизованного админа.
     * Проверка через Bearer токен.
     */
        public function index(Request $request)
        {
            $user = $request->user();
            $reviews = Review::whereHas('site', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->paginate(15);

            return ReviewResource::collection($reviews);
        }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Review $review)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Review $review)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        //
    }
}
