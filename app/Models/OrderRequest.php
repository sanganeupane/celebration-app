<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class OrderRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'order_requests';

    protected $fillable = [
        'uuid',
        'unique_id',
        'name',
        'email',
        'phone',
        'celebration_id',
        'celebration_type',
        'celebration_date',
        'celebration_description',
        'payment_type',
        'amount',
        'qr_image',
        'payment_screenshot',
        'status',
    ];

    protected $casts = [
        'celebration_date' => 'date',
        'amount' => 'decimal:2',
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
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
            if (empty($model->unique_id)) {
                $model->unique_id = 'ORD-' . strtoupper(Str::random(12));
            }
        });
    }

    /**
     * Get the celebration type label
     */
    public function getCelebrationTypeLabel()
    {
        $labels = [
            'birthday' => '🎂 Birthday',
            'anniversary' => '💑 Anniversary',
            'wedding' => '💍 Wedding',
            'engagement' => '💎 Engagement',
            'graduation' => '🎓 Graduation',
            'promotion' => '🚀 Promotion',
            'baby_shower' => '👶 Baby Shower',
            'retirement' => '🏖️ Retirement',
            'other' => '✨ Other',
        ];
        return $labels[$this->celebration_type] ?? $this->celebration_type;
    }

    /**
     * Get the payment type label
     */
    public function getPaymentTypeLabel()
    {
        $labels = [
            'credit_card' => '💳 Credit Card',
            'debit_card' => '🏧 Debit Card',
            'upi' => '📱 UPI',
            'netbanking' => '🏦 Net Banking',
            'wallet' => '👜 Digital Wallet',
            'bank_transfer' => '💰 Bank Transfer',
        ];
        return $labels[$this->payment_type] ?? $this->payment_type;
    }

    /**
     * Get the status label with color
     */
    public function getStatusBadge()
    {
        $badges = [
            'pending' => '<span class="badge bg-warning">⏳ Pending</span>',
            'confirmed' => '<span class="badge bg-info">✓ Confirmed</span>',
            'completed' => '<span class="badge bg-success">✓✓ Completed</span>',
            'cancelled' => '<span class="badge bg-danger">✗ Cancelled</span>',
        ];
        return $badges[$this->status] ?? $this->status;
    }

    /**
     * Scope to get pending orders
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get confirmed orders
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope to get completed orders
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
