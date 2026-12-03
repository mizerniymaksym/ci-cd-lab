<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Place;
use App\Models\User;

class PlacePolicy
{
    /**
     * Викликається ПЕРЕД будь-яким методом політики.
     * true — дозволити без подальших перевірок (адміністратор),
     * null — передати рішення відповідному методу нижче.
     */
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    /** Гість (?User = null) теж може переглядати список. */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Place $place): bool
    {
        return true;
    }

    /** Додати місце може будь-який зареєстрований водій. */
    public function create(User $user): bool
    {
        return true;
    }

    /** Редагувати — лише автор запису. */
    public function update(User $user, Place $place): bool
    {
        return $user->id === $place->user_id;
    }

    public function delete(User $user, Place $place): bool
    {
        return $user->id === $place->user_id;
    }
}
