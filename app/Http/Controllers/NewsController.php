<?php

namespace App\Http\Controllers;

use App\Models\ArticleNews;
use App\Models\Category;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:255'],
        ]);

        $q = trim($filters['q'] ?? '');
        $selectedCategory = $filters['category'] ?? '';

        $query = ArticleNews::query()
            ->with('category');

        if ($q !== '') {
            $query->where(function (Builder $query) use ($q): void {
                $query
                    ->where('name', 'like', '%' . $q . '%')
                    ->orWhere('content', 'like', '%' . $q . '%');
            });
        }

        if ($selectedCategory !== '') {
            $query->whereHas(
                'category',
                function (Builder $query) use ($selectedCategory): void {
                    $query->where('slug', $selectedCategory);
                }
            );
        }

        $articles = $query
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $featured = ArticleNews::query()
            ->with('category')
            ->latest('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('pages.news', compact(
            'articles',
            'featured',
            'categories',
            'q',
            'selectedCategory',
        ));
    }

    public function show(ArticleNews $article): View
    {
        $article->load('category');

        $content = RichContentRenderer::make($article->content)
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsVisibility('public');

        return view('pages.news-detail', compact(
            'article',
            'content',
        ));
    }
}
