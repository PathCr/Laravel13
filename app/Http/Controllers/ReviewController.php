<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewStatusRequest;
use App\Models\Review;

class ReviewController extends Controller
{
    /**
     * Изменение статуса отзыва
     */
    public function update(ReviewStatusRequest $request, Review $review)
    {
        $this->authorize('update', $review);

        if ($review->status !== Review::STATUS_PENDING)
        {
            return response()->json(['message' => 'Статус уже был изменён'], 422);
        }

        $review->status = $request->validated()['status'];
        $review->save();

        return response()->json("Статус обновлен");
    }

}
