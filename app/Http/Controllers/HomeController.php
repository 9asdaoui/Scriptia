<?php

namespace App\Http\Controllers;

use App\Models\Ebook;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredEbooks = Ebook::where('is_active', true)
            ->where('featured', true)
            ->with('category')
            ->latest()
            ->take(6)
            ->get();
            
        $recentEbooks = Ebook::where('is_active', true)
            ->with('category')
            ->latest()
            ->take(8)
            ->get();
            
        $recentBlogPosts = BlogPost::where('is_published', true)
            ->with(['author', 'category'])
            ->latest('published_at')
            ->take(3)
            ->get();
            
        return view('welcome', compact('featuredEbooks', 'recentEbooks', 'recentBlogPosts'));
    }
}
