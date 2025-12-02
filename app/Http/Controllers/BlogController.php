<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Category;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::where('is_published', true)
            ->with(['author', 'category']);
            
        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('excerpt', 'like', "%{$searchTerm}%")
                  ->orWhere('content', 'like', "%{$searchTerm}%");
            });
        }
        
        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        $posts = $query->latest('published_at')->paginate(10);
        $categories = Category::where('is_active', true)
            ->has('blogPosts')
            ->get();
            
        return view('customer.blog', compact('posts', 'categories'));
    }
    
    public function show(BlogPost $post)
    {
        if (!$post->is_published) {
            abort(404);
        }
        
        $post->load(['author', 'category', 'ebooks']);
        
        $relatedPosts = BlogPost::where('is_published', true)
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();
            
        return view('customer.blog-post', compact('post', 'relatedPosts'));
    }
}
