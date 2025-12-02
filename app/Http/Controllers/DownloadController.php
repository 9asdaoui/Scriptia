<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DownloadController extends Controller
{
    public function download(Download $download)
    {
        // Verify the download belongs to the authenticated user
        if ($download->user_id !== Auth::id()) {
            ActivityLog::logActivity(
                'download',
                'Unauthorized download attempt blocked',
                Auth::id(),
                [
                    'download_id' => $download->id,
                    'ebook_title' => $download->ebook->title,
                    'actual_owner' => $download->user_id
                ],
                'error'
            );
            
            Log::warning('Unauthorized download attempt', [
                'user_id' => Auth::id(),
                'download_id' => $download->id,
                'ebook_id' => $download->ebook_id,
                'ip' => request()->ip()
            ]);
            
            abort(403, 'Access denied.');
        }
        
        // Check if download is still valid
        if (!$download->canDownload()) {
            ActivityLog::logActivity(
                'download',
                'Download attempt failed - limit exceeded or expired',
                Auth::id(),
                [
                    'download_id' => $download->id,
                    'ebook_title' => $download->ebook->title,
                    'downloads_count' => $download->downloads_count,
                    'max_downloads' => $download->max_downloads,
                    'expires_at' => $download->expires_at
                ],
                'warning'
            );
            
            return redirect()->route('library.index')
                ->with('error', 'Download limit exceeded or link expired.');
        }
        
        // Check if file exists
        if (!Storage::exists($download->ebook->file_path)) {
            ActivityLog::logActivity(
                'download',
                'Download failed - file not found',
                Auth::id(),
                [
                    'download_id' => $download->id,
                    'ebook_title' => $download->ebook->title,
                    'file_path' => $download->ebook->file_path
                ],
                'error'
            );
            
            Log::error('Download file not found', [
                'download_id' => $download->id,
                'ebook_id' => $download->ebook_id,
                'file_path' => $download->ebook->file_path,
                'user_id' => Auth::id()
            ]);
            
            return redirect()->route('library.index')
                ->with('error', 'File not found. Please contact support.');
        }
        
        // Increment download count
        $download->increment('downloads_count');
        $download->update(['last_downloaded_at' => now()]);
        
        // Log successful download
        ActivityLog::logActivity(
            'download',
            'File downloaded successfully',
            Auth::id(),
            [
                'download_id' => $download->id,
                'ebook_title' => $download->ebook->title,
                'ebook_id' => $download->ebook_id,
                'downloads_count' => $download->downloads_count + 1,
                'file_size' => $download->ebook->file_size
            ]
        );
        
        Log::info('File download successful', [
            'user_id' => Auth::id(),
            'download_id' => $download->id,
            'ebook_id' => $download->ebook_id,
            'ebook_title' => $download->ebook->title,
            'downloads_remaining' => $download->max_downloads - ($download->downloads_count + 1),
            'ip' => request()->ip()
        ]);
        
        // Return the file for download
        return Storage::download(
            $download->ebook->file_path,
            $download->ebook->title . '.pdf'
        );
    }
}
