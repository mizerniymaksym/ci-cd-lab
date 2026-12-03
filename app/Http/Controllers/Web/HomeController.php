<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'placesCount' => Place::count(),
            'verifiedCount' => Place::where('is_verified', true)->count(),
            'categoriesCount' => Category::count(),
            'tagsCount' => Tag::count(),
        ]);
    }
}
