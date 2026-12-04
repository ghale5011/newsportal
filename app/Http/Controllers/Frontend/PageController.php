<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Advertise;
use App\Models\Article;
use App\Models\Category;

class PageController extends BaseController
{


    public function home()
    {
        $latest_article = Article::latest()->first();
        return view('frontend.home', compact('latest_article'));
    }


    public function category($slug)
    {
        $category = Category::where("slug", $slug)->first();
        $articles = $category->articles()->latest()->get();
        $advertises = Advertise::where("expire_date", ">=",today())->get();

        return view('frontend.category', compact('category', 'articles',"advertises"));
    }

        public function article($slug)
    {
        $article = Article::where("slug", $slug)->first();
        $advertises = Advertise::where("expire_date", ">=",today())->get();

        return view('frontend.article', compact('article',"advertises"));
    }
    public function search()
    {
        return view('frontend.search');
    }
}
