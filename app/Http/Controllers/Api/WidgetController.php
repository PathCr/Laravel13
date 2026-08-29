<?php

namespace App\Http\Controllers\Api;

use App\Events\ReviewSubmitted;
use App\Http\Requests\ReviewCreateRequest;
use App\Http\Resources\ReviewResource;
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Site;

class WidgetController extends Controller
{
    /**
     * Вывод всех отзывов со статусами:
     * 
     * is_active => true
     * 
     * status => approved
     */
    public function reviews(string $publicKey)
    {
        $site = Site::where('public_key', $publicKey)->where('is_active', true)->first();

        if (!$site) {
            return response()->json(['message' => 'Сайт не найден'], 404);
        }

        $reviews = $site->reviews()->where('status', 'approved')->get();

        return ReviewResource::collection($reviews);
    }

    /**
     * Отправка отзыва на модерацию
     * 
     * status => pending
     */
    public function store(ReviewCreateRequest $request, string $publicKey)
    {
        $site = Site::where('public_key', $publicKey)->where('is_active', true)->first();
        if (!$site) {
            return response()->json(['message' => 'Сайт не найден'], 404);
        }

        if ($request->filled('website')) {
            return response()->json(['message' => 'Отзыв отправлен на модерацию'], 201);
        }

        $validated = $request->validated();

        $validated['status'] = Review::STATUS_PENDING;
        $validated['ip'] = $request->ip();

        $review = $site->reviews()->create($validated);

        event(new ReviewSubmitted($review));

        return response()->json(['message' => 'Отзыв отправлен на модерацию'], 201);
    }
}
