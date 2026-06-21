<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserComment extends Model
{
    protected $fillable = [
        'user_id',
        'admin_id',
        'comment',
        'is_from_admin',
    ];

    protected function casts(): array
    {
        return [
            'is_from_admin' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
