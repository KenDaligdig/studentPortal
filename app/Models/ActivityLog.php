<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'email', 'ip'];

    public static function record(string $action, ?string $email = null): void
    {
        static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'email' => $email ?? auth()->user()?->email,
            'ip' => request()->ip(),
        ]);
    }
}