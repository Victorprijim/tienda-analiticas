<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Throwable;

class ExceptionLog extends Model
{
    protected $table = 'exceptions';

    protected $fillable = ['message', 'class', 'file', 'line', 'url', 'user_id', 'trace'];

    private static bool $recording = false;

    public static function record(Throwable $e): void
    {
        if (self::$recording) {
            return;
        }

        self::$recording = true;

        try {
            $request = app()->bound('request') ? request() : null;

            self::create([
                'message' => $e->getMessage() !== '' ? $e->getMessage() : $e::class,
                'class' => $e::class,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'url' => $request?->fullUrl(),
                'user_id' => self::currentUserId(),
                'trace' => $e->getTraceAsString(),
            ]);
        } catch (Throwable) {
        } finally {
            self::$recording = false;
        }
    }

    private static function currentUserId(): ?int
    {
        try {
            return auth()->id();
        } catch (Throwable) {
            return null;
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
