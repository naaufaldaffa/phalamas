<?php

namespace Tests\Feature;

use App\Models\ArticleNews;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Belum ada berita terbaru.')
            ->assertSee(route('company.news'));
    }

    public function test_home_links_to_the_three_latest_news_articles(): void
    {
        $category = Category::create([
            'name' => 'Operasional',
            'slug' => 'operasional',
            'icon' => 'heroicon-o-newspaper',
        ]);

        $articles = collect();

        foreach (range(1, 5) as $number) {
            $article = ArticleNews::create([
                'name' => 'Kabar pelabuhan '.$number,
                'slug' => 'kabar-pelabuhan-'.$number,
                'content' => '<p>Kabar dari terminal pelabuhan.</p>',
                'thumbnail' => 'articles/terminal.jpg',
                'category_id' => $category->id,
            ]);
            $article->created_at = now()->subDays(5 - $number);
            $article->save();
            $articles->push($article);
        }

        $articles[4]->delete();

        $this->get(route('company.home'))
            ->assertOk()
            ->assertSeeInOrder([
                route('company.news.show', ['article' => $articles[3]->slug]),
                route('company.news.show', ['article' => $articles[2]->slug]),
                route('company.news.show', ['article' => $articles[1]->slug]),
            ])
            ->assertDontSee($articles[0]->name)
            ->assertDontSee($articles[4]->name)
            ->assertSee(route('company.news'));

        $this->get(route('company.news'))
            ->assertOk()
            ->assertSee($articles[3]->name);

        $this->get(route('company.news.show', ['article' => $articles[3]->slug]))
            ->assertOk()
            ->assertSee($articles[3]->name);
    }
}
