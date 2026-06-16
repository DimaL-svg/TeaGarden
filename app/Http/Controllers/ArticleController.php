<?php



namespace App\Http\Controllers;



use App\Models\Article;

use Illuminate\Http\Request;

use Illuminate\View\View;



class ArticleController extends Controller

{

    // Вивід списку статей

public function index(): View
    {
        $articles = Article::where('is_published', true) 
            ->orderBy('published_at', 'desc')           
            ->get();
        
        return view('pages.blog', compact('articles'));
    }

    public function show(string $slug): View
    {
        $article = Article::where('slug', $slug)
            ->where('is_published', true) 
            ->firstOrFail();               
        
        return view('pages.blog-show', compact('article'));
    }
}