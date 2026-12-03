<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Throwable;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'message', 'type', 'icon', 'is_read', 'link', 'user_id'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Add an entry to the activity feed. A failure here never breaks the action
     * that triggered it.
     */
    public static function log(string $title, string $message, string $type = 'info', ?string $link = null): void
    {
        try {
            static::create([
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'is_read' => false,
                'link' => $link,
                'user_id' => auth()->id(),
            ]);
        } catch (Throwable $e) {
            Log::warning('Notification could not be saved', ['title' => $title, 'error' => $e->getMessage()]);
        }
    }
}
