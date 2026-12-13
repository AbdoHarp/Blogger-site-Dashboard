<?php

namespace App\Http\Controllers\Admin\Posts;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostFormRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('category')
            ->when(request('search'), fn ($q, $search) => $q->where('name', 'like', '%' . $search . '%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        return view('admin/posts/index', compact('posts'));
    }

    public function create()
    {
        $category = Category::orderBy('name')->get();
        return view('admin/posts/create', compact('category'));
    }
    public function store(PostFormRequest $request)
    {
        $data = $request->validated();

        $post = new Post;
        $post->category_id = $data['category_id'];
        $post->name = $data['name'];
        $post->slug = Str::slug($data['slug']);
        $post->description = $data['description'];
        $post->yt_iframe = $data['yt_iframe'] ?? null;
        $post->meta_title = $data['meta_title'];
        $post->meta_description = $data['meta_description'] ?? null;
        $post->meta_keyword = $data['meta_keyword'] ?? null;
        $post->status = $request->status == true ? '1' : '0';
        $post->created_by = Auth::user()->id;
        $post->save();
        return redirect('admin/post')->with('message', 'Post Created Successfully');
    }

    public function edit($post_id)
    {
        $posts = Post::findOrFail($post_id);
        $category = Category::orderBy('name')->get();
        return view('admin/posts/edit', compact('posts', 'category'));
    }

    public function update(PostFormRequest $request, $post_id)
    {
        $data = $request->validated();
        $post = Post::findOrFail($post_id);
        $post->category_id = $data['category_id'];
        $post->name = $data['name'];
        $post->slug = Str::slug($data['slug']);
        $post->description = $data['description'];
        $post->yt_iframe = $data['yt_iframe'] ?? null;
        $post->meta_title = $data['meta_title'];
        $post->meta_description = $data['meta_description'] ?? null;
        $post->meta_keyword = $data['meta_keyword'] ?? null;
        $post->status = $request->status == true ? '1' : '0';
        $post->update();
        return redirect('admin/post')->with('message', 'Post Updated Successfully');
    }

    public function destroy($post_id)
    {
        $post = Post::findOrFail($post_id);
        $post->delete();
        return redirect('admin/post')->with('message', 'Post Deleted Successfully');
    }
}
