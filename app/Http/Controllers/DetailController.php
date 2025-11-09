<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class DetailController extends Controller
{
     public function showCategory($string)
    {
        $category = Category::where('string', $string)->firstOrFail();

      $articles = Article::with('writer')
            ->where('category_id', $category->id)
            ->orderByDesc('published_at')
            ->get();
          
        return view('category', compact('category', 'articles'));
    }

    public function specific($id){
        $article = Article::findOrFail($id);
        // $article = Article::with('writers', 'category')->findOrFail($id);
        $article->increment('views');
        return view('detail', compact('article'));
    }
}
