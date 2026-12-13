<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'categories' => Category::count(),
            'posts' => Post::count(),
            'hidden_posts' => Post::where('status', 0)->count(),
            'users' => User::count(),
            'admins' => User::where('role_as', 1)->count(),
        ];

        return view('admin/index', compact('stats'));
    }
}
