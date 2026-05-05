<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CelebrationMessage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'celebration_id',
        'message_type',
        'message_text',
        'emoji',
        'order',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function celebration()
    {
        return $this->belongsTo(Celebration::class);
    }
}
