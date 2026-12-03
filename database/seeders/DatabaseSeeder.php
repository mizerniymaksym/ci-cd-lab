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
        User::factory()->admin()->create([
            'name' => 'Адміністратор',
            'email' => 'admin@routewise.test',
        ]);

        $drivers = collect([
            User::factory()->create(['name' => 'Водій Максим', 'email' => 'driver@routewise.test']),
            User::factory()->create(['name' => 'Водій Олена', 'email' => 'olena@routewise.test']),
        ]);

        $tags = Tag::factory()->count(10)->create();

        Category::factory()
            ->count(5)
            ->has(Place::factory()->count(6)->recycle($drivers))
            ->create();

        Place::all()->each(function (Place $place) use ($tags): void {
            $place->tags()->attach($tags->random(rand(1, 3))->pluck('id'));
        });
    }
}
