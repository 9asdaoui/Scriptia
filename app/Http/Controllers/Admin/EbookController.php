<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EbookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Ebook::with('category');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $ebooks = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = Category::all();

        return view('admin.ebooks.index', compact('ebooks', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.ebooks.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pdf_file' => 'required|file|mimes:pdf|max:50000', // 50MB max
            'preview_text' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('ebooks/covers', 'public');
        }

        // Handle PDF file upload
        $validated['file_path'] = $request->file('pdf_file')->store('ebooks/files', 'private');
        
        // Generate slug
        $validated['slug'] = Str::slug($validated['title']);
        
        // Ensure unique slug
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Ebook::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        Ebook::create($validated);

        return redirect()->route('admin.ebooks.index')
            ->with('success', 'E-book created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ebook $ebook)
    {
        $ebook->load('category');
        return view('admin.ebooks.show', compact('ebook'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ebook $ebook)
    {
        $categories = Category::all();
        return view('admin.ebooks.edit', compact('ebook', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ebook $ebook)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pdf_file' => 'nullable|file|mimes:pdf|max:50000', // 50MB max
            'preview_text' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old cover image if exists
            if ($ebook->cover_image && Storage::disk('public')->exists($ebook->cover_image)) {
                Storage::disk('public')->delete($ebook->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('ebooks/covers', 'public');
        }

        // Handle PDF file upload
        if ($request->hasFile('pdf_file')) {
            // Delete old PDF file if exists
            if ($ebook->file_path && Storage::disk('private')->exists($ebook->file_path)) {
                Storage::disk('private')->delete($ebook->file_path);
            }
            $validated['file_path'] = $request->file('pdf_file')->store('ebooks/files', 'private');
        }

        // Update slug only if title changed
        if ($validated['title'] !== $ebook->title) {
            $validated['slug'] = Str::slug($validated['title']);
            
            // Ensure unique slug
            $originalSlug = $validated['slug'];
            $counter = 1;
            while (Ebook::where('slug', $validated['slug'])->where('id', '!=', $ebook->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $ebook->update($validated);

        return redirect()->route('admin.ebooks.index')
            ->with('success', 'E-book updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ebook $ebook)
    {
        // Check if ebook has any orders
        if ($ebook->orderItems()->exists()) {
            return redirect()->route('admin.ebooks.index')
                ->with('error', 'Cannot delete e-book that has been purchased by customers.');
        }

        // Delete associated files
        if ($ebook->cover_image && Storage::disk('public')->exists($ebook->cover_image)) {
            Storage::disk('public')->delete($ebook->cover_image);
        }

        if ($ebook->file_path && Storage::disk('private')->exists($ebook->file_path)) {
            Storage::disk('private')->delete($ebook->file_path);
        }

        $ebook->delete();

        return redirect()->route('admin.ebooks.index')
            ->with('success', 'E-book deleted successfully.');
    }
}
