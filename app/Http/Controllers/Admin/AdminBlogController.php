<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminBlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with(['author', 'category']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->get('category'));
        }

        // Filter by author
        if ($request->filled('author')) {
            $query->where('author_id', $request->get('author'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $status = $request->get('status');
            if ($status === 'published') {
                $query->where('is_published', true);
            } elseif ($status === 'draft') {
                $query->where('is_published', false);
            }
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        // Sort options
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if (in_array($sortBy, ['title', 'created_at', 'published_at', 'author_id'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $blogPosts = $query->paginate(10)->appends($request->query());

        // Get filter options
        $categories = Category::where('is_active', true)->get();
        $authors = User::whereHas('blogPosts')->get();

        // Statistics
        $stats = [
            'total_posts' => BlogPost::count(),
            'published_posts' => BlogPost::where('is_published', true)->count(),
            'draft_posts' => BlogPost::where('is_published', false)->count(),
            'posts_this_month' => BlogPost::whereMonth('created_at', now()->month)
                                         ->whereYear('created_at', now()->year)
                                         ->count(),
        ];

        return view('admin.blog.index', compact('blogPosts', 'categories', 'authors', 'stats'));
    }

    public function show(BlogPost $blog)
    {
        $blog->load(['author', 'category', 'ebooks']);
        
        return view('admin.blog.show', compact('blog'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $authors = User::all();
        
        return view('admin.blog.create', compact('categories', 'authors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_posts,slug',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:users,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'ebook_ids' => 'nullable|array',
            'ebook_ids.*' => 'exists:ebooks,id'
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            
            // Ensure slug is unique
            $originalSlug = $validated['slug'];
            $count = 1;
            while (BlogPost::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $originalSlug . '-' . $count;
                $count++;
            }
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');
            $imageName = time() . '_' . Str::slug($validated['title']) . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('blog/featured-images', $imageName, 'public');
            $validated['featured_image'] = $imagePath;
        }

        // Set published_at if publishing
        if (isset($validated['is_published']) && $validated['is_published'] && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }
        
        // Set default is_published if not provided
        if (!isset($validated['is_published'])) {
            $validated['is_published'] = false;
        }

        $blogPost = BlogPost::create($validated);

        // Attach related ebooks
        if (!empty($validated['ebook_ids'])) {
            $blogPost->ebooks()->sync($validated['ebook_ids']);
        }

        return redirect()->route('admin.blog.index')
                        ->with('success', 'Blog post created successfully!');
    }

    public function edit(BlogPost $blog)
    {
        $categories = Category::where('is_active', true)->get();
        $authors = User::all();
        $blog->load('ebooks');
        
        return view('admin.blog.edit', compact('blog', 'categories', 'authors'));
    }

    public function update(Request $request, BlogPost $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blog_posts', 'slug')->ignore($blog->id)
            ],
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:users,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'ebook_ids' => 'nullable|array',
            'ebook_ids.*' => 'exists:ebooks,id'
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            
            // Ensure slug is unique (excluding current post)
            $originalSlug = $validated['slug'];
            $count = 1;
            while (BlogPost::where('slug', $validated['slug'])->where('id', '!=', $blog->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $count;
                $count++;
            }
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($blog->featured_image) {
                Storage::disk('public')->delete($blog->featured_image);
            }

            $image = $request->file('featured_image');
            $imageName = time() . '_' . Str::slug($validated['title']) . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('blog/featured-images', $imageName, 'public');
            $validated['featured_image'] = $imagePath;
        }

        // Set published_at if publishing for the first time
        if (isset($validated['is_published']) && $validated['is_published'] && !$blog->is_published && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }
        
        // Set default is_published if not provided
        if (!isset($validated['is_published'])) {
            $validated['is_published'] = false;
        }

        $blog->update($validated);

        // Update related ebooks
        if (isset($validated['ebook_ids'])) {
            $blog->ebooks()->sync($validated['ebook_ids']);
        } else {
            $blog->ebooks()->detach();
        }

        return redirect()->route('admin.blog.index')
                        ->with('success', 'Blog post updated successfully!');
    }

    public function destroy(BlogPost $blog)
    {
        // Delete featured image
        if ($blog->featured_image) {
            Storage::disk('public')->delete($blog->featured_image);
        }

        // Detach related ebooks
        $blog->ebooks()->detach();

        $blog->delete();

        return redirect()->route('admin.blog.index')
                        ->with('success', 'Blog post deleted successfully!');
    }

    public function togglePublish(BlogPost $blog)
    {
        $blog->update([
            'is_published' => !$blog->is_published,
            'published_at' => !$blog->is_published ? now() : $blog->published_at
        ]);

        $status = $blog->is_published ? 'published' : 'unpublished';
        
        return redirect()->back()
                        ->with('success', "Blog post {$status} successfully!");
    }

    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:publish,unpublish,delete',
            'blog_posts' => 'required|array',
            'blog_posts.*' => 'exists:blog_posts,id'
        ]);

        $blogPosts = BlogPost::whereIn('id', $validated['blog_posts']);

        switch ($validated['action']) {
            case 'publish':
                $blogPosts->update([
                    'is_published' => true,
                    'published_at' => now()
                ]);
                $message = 'Selected blog posts published successfully!';
                break;

            case 'unpublish':
                $blogPosts->update(['is_published' => false]);
                $message = 'Selected blog posts unpublished successfully!';
                break;

            case 'delete':
                foreach ($blogPosts->get() as $blogPost) {
                    if ($blogPost->featured_image) {
                        Storage::disk('public')->delete($blogPost->featured_image);
                    }
                    $blogPost->ebooks()->detach();
                }
                $blogPosts->delete();
                $message = 'Selected blog posts deleted successfully!';
                break;
        }

        return redirect()->route('admin.blog.index')
                        ->with('success', $message);
    }

    public function export(Request $request)
    {
        $query = BlogPost::with(['author', 'category']);

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->get('category'));
        }

        if ($request->filled('author')) {
            $query->where('author_id', $request->get('author'));
        }

        if ($request->filled('status')) {
            $status = $request->get('status');
            if ($status === 'published') {
                $query->where('is_published', true);
            } elseif ($status === 'draft') {
                $query->where('is_published', false);
            }
        }

        $blogPosts = $query->get();

        $filename = 'blog_posts_' . now()->format('Y_m_d_H_i_s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($blogPosts) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'ID',
                'Title',
                'Slug',
                'Author',
                'Category',
                'Status',
                'Published At',
                'Created At',
                'Updated At'
            ]);

            // Add data rows
            foreach ($blogPosts as $post) {
                fputcsv($file, [
                    $post->id,
                    $post->title,
                    $post->slug,
                    $post->author->name,
                    $post->category->name,
                    $post->is_published ? 'Published' : 'Draft',
                    $post->published_at ? $post->published_at->format('Y-m-d H:i:s') : '',
                    $post->created_at->format('Y-m-d H:i:s'),
                    $post->updated_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}