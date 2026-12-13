<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class FrontendController extends Controller
{


    public function aboutIndex()
    {
        return view('frontend/about');
    }

    // show All data in home page
    public function index()
    {
        $all_category = Category::published()->get();
        $latest_posts = Post::published()
            ->whereHas('category', fn ($q) => $q->published())
            ->with('category')
            ->latest()
            ->take(15)
            ->get();
        return view('frontend/index', compact('all_category', 'latest_posts'));
    }


    public function viewcategory(string $category_slug)
    {
        $category = Category::published()->where('slug', $category_slug)->first();
        if (!$category) {
            return redirect('/')->with('message', 'Could not find this category');
        }
        $post = Post::published()
            ->where('category_id', $category->id)
            ->with('user')
            ->latest()
            ->paginate(10);
        return view('frontend/post/index', compact('post', 'category'));
    }

    public function viewpost(string $category_slug, string $post_slug)
    {
        $category = Category::published()->where('slug', $category_slug)->first();
        if (!$category) {
            return redirect('/')->with('message', 'Could not find this post');
        }
        $post = Post::published()->where('category_id', $category->id)->where('slug', $post_slug)->with(['category', 'user'])->first();
        if (!$post) {
            return redirect('/')->with('message', 'Could not find this post');
        }
        $latest_post = Post::published()
            ->where('category_id', $category->id)
            ->with('category')
            ->latest()
            ->take(15)
            ->get();
        return view('frontend/post/view', compact('post', 'latest_post'));
    }
}
