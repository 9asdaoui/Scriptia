<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Download extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'ebook_id',
        'order_id',
        'download_token',
        'downloads_count',
        'max_downloads',
        'expires_at',
        'last_downloaded_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'last_downloaded_at' => 'datetime',
        'downloads_count' => 'integer',
        'max_downloads' => 'integer'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ebook(): BelongsTo
    {
        return $this->belongsTo(Ebook::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function canDownload(): bool
    {
        return $this->downloads_count < $this->max_downloads && 
               $this->expires_at > now();
    }
}
