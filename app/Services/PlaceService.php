<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendPlaceCreatedNotificationJob;
use App\Models\Place;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Бізнес-логіка роботи з місцями, спільна для Web- та API-контролерів.
 * Не залежить від HTTP: приймає перевірені масиви даних і моделі, а не Request.
 */
class PlaceService
{
    private const EARTH_RADIUS_KM = 6371.0;

    /**
     * @param  array{category_id?: int|string|null}  $filters
     */
    public function getPaginatedList(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return Place::query()
            ->with(['category', 'tags', 'user'])
            ->when(! empty($filters['category_id']), fn ($query) => $query->where('category_id', (int) $filters['category_id']))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data, User $author): Place
    {
        $place = DB::transaction(function () use ($data, $author): Place {
            $place = Place::create([
                ...Arr::except($data, ['tags']),
                'user_id' => $author->id,
            ]);

            $place->tags()->sync($data['tags'] ?? []);

            return $place;
        });

        SendPlaceCreatedNotificationJob::dispatch($place);

        return $place->load(['category', 'tags', 'user']);
    }

    public function update(Place $place, array $data): Place
    {
        return DB::transaction(function () use ($place, $data): Place {
            $place->update(Arr::except($data, ['tags']));

            if (array_key_exists('tags', $data)) {
                $place->tags()->sync($data['tags'] ?? []);
            }

            return $place->load(['category', 'tags', 'user']);
        });
    }

    public function delete(Place $place): void
    {
        DB::transaction(function () use ($place): void {
            $place->tags()->detach();
            $place->delete();
        });
    }

    public function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        foreach ([$lat1, $lat2] as $lat) {
            if ($lat < -90 || $lat > 90) {
                throw new InvalidArgumentException('Широта має бути в межах від -90 до 90.');
            }
        }

        foreach ([$lng1, $lng2] as $lng) {
            if ($lng < -180 || $lng > 180) {
                throw new InvalidArgumentException('Довгота має бути в межах від -180 до 180.');
            }
        }

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $h = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return round(2 * self::EARTH_RADIUS_KM * asin(sqrt($h)), 2);
    }
}
