<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $downloads = $user->downloads()
            ->with(['ebook', 'order'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('customer.library', compact('downloads'));
    }
}
