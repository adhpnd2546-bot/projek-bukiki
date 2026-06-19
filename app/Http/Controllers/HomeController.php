<?php

namespace App\Http\Controllers;

use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $articles = Article::published()->latest('tanggal_terbit')->take(4)->get();

        return view('pages.home', compact('articles'));
    }
}
