<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewFilterRequest;
use App\Http\Requests\StoreSiteRequest;
use App\Http\Requests\UpdateSiteRequest;
use App\Http\Resources\ReviewResource;
use App\Http\Resources\SiteResource;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
class SiteController extends Controller
{
    /**
     * Вывод всех сайтов авторизованного админа
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $sites = $request->user()->sites;
        return SiteResource::collection($sites);
    }

    /**
     * Создание новой сущности (сайта)
     */
    public function store(StoreSiteRequest $request): SiteResource
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['public_key'] = 'pub_' . Str::random(16);

        $site = Site::create($data);

        return new SiteResource($site);
    }

    /**
     * Получить данные по сайту
     */
    public function show(Site $site): SiteResource
    {
        $this->authorize('view', $site);
        return new SiteResource($site);
    }

    /**
     * Обновить данные сайта
     */
    public function update(UpdateSiteRequest $request, Site $site): SiteResource
    {
        $this->authorize('update', $site);
        $site->update($request->validated());
        return new SiteResource($site);
    }

    /**
     * Remove the specified resource from storage.
     */
    /*
    public function destroy(Site $site): JsonResponse
    {
        $this->authorize('delete', $site);
        $site->delete();
        return response()->json(null, 204);
    }
    */

    /**
     * Вывод всех отзывов авторизованного админа со статусом approved
     */
    public function reviews(ReviewFilterRequest $request, Site $site)
    {
        $this->authorize('view', $site);
        $statusReview = $request->validated()['status'] ?? null;

        if ($statusReview !== null)
        {
            $reviews = $site->reviews()
                ->where('status', 'approved')
                ->get();
        } else {
            $reviews = $site->reviews()
            ->get();
        }

        return ReviewResource::collection($reviews);
    }
}
