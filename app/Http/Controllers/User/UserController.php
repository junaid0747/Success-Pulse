<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('category.category','allLikes','comments','user')->get();
        return view('user.dashboard', get_defined_vars());
    }

    public function profile()
    {
        return view('user.profile');
    }

    public function blogs()
    {
        $blogs = Blog::get();
        return view('user.blogs',get_defined_vars());
    }

    public function interviews()
    {
        return view('user.interviews');
    }

    public function successStories()
    {
        return view('user.success-stories');
    }

    public function businessIdeas()
    {
        return view('user.businessIdeas');
    }
}
