<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class PopularController extends Controller
  {
      public function index() {
        $articles = Article::orderByDesc('views')->simplePaginate(3);
        return view('popular', compact('articles'));
      }
}
