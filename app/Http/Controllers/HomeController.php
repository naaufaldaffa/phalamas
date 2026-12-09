<?php

namespace App\Http\Controllers;

use App\Models\ArticleNews;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $latestArticles = ArticleNews::query()
            ->with('category')
            ->newestFirst()
            ->limit(3)
            ->get();

        return view('pages.home', compact('latestArticles'));
    }
}
