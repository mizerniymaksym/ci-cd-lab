<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $tags = Tag::factory()->count(10)->create();

        Category::factory()
            ->count(5)
            ->has(Place::factory()->count(6))
            ->create();

        Place::all()->each(function (Place $place) use ($tags): void {
            $place->tags()->attach($tags->random(rand(1, 3))->pluck('id'));
        });
    }
}
