<?php

namespace App\Http\Controllers;

use App\Models\Ebook;
use App\Models\Category;
use Illuminate\Http\Request;

class EbookController extends Controller
{
    public function index(Request $request)
    {
        $query = Ebook::where('is_active', true)->with('category');
        
        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('author', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }
        
        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        // Price filter
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        
        // Author filter
        if ($request->filled('author')) {
            $query->where('author', 'like', "%{$request->author}%");
        }
        
        $ebooks = $query->paginate(12);
        $categories = Category::where('is_active', true)->get();
        $authors = Ebook::where('is_active', true)->distinct()->pluck('author');
        
        return view('customer.ebook-catalog', compact('ebooks', 'categories', 'authors'));
    }
    
    public function show(Ebook $ebook)
    {
        if (!$ebook->is_active) {
            abort(404);
        }
        
        $ebook->load(['category', 'blogPosts' => function($query) {
            $query->where('is_published', true)->latest('published_at')->take(3);
        }]);
        
        $relatedEbooks = Ebook::where('is_active', true)
            ->where('category_id', $ebook->category_id)
            ->where('id', '!=', $ebook->id)
            ->take(4)
            ->get();
            
        return view('customer.ebook-details', compact('ebook', 'relatedEbooks'));
    }
}
