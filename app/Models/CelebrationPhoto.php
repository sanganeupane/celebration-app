<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CelebrationPhoto extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'celebration_id',
        'photo_path',
        'photo_url',
        'caption',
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

    /**
     * Get the photo URL
     */
    public function getPhotoUrl()
    {
        if ($this->photo_path) {
            return asset('storage/' . $this->photo_path);
        }
        return $this->photo_url;
    }
}
