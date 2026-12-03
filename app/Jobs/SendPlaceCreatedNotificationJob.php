<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Place;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendPlaceCreatedNotificationJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public Place $place) {}

    public function handle(): void
    {
        Log::info('Нове місце очікує перевірки адміністратором', [
            'place_id' => $this->place->id,
            'name' => $this->place->name,
            'author_id' => $this->place->user_id,
        ]);
    }
}
