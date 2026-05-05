<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Celebration extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'unique_id',
        'title',
        'subtitle',
        'lock_message',
        'slug',
        'celebration_type',
        'love_message',
        'yes_message',
        'no_message',
        'icon',
        'primary_color',
        'secondary_color',
        'recipient_name',
        'sender_name',
        'special_date',
        'personal_message',
        'is_password_protected',
        'password',
        'love_zone_title',
        'love_zone_message',
        'love_zone_quote',
        'music_title',
        'music_list',
        'gallery_title',
        'main_message',
        'button_text',
        'love_statement',
        'closing_message',
        'footer_message',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function photos()
    {
        return $this->hasMany(CelebrationPhoto::class)->orderBy('order');
    }

    public function messages()
    {
        return $this->hasMany(CelebrationMessage::class)->orderBy('order');
    }

    public function orders()
    {
        return $this->hasMany(OrderRequest::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title).'UN-' . strtoupper(Str::random(6));
            }
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
            if (empty($model->unique_id)) {
                $model->unique_id = 'CEL-' . strtoupper(Str::random(12));
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('title') && !$model->isDirty('slug')) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    /**
     * Get celebration type label
     */
    public function getCelebrationTypeLabel()
    {
        $labels = [
            'birthday' => '🎂 Birthday',
            'anniversary' => '💑 Anniversary',
            'valentine' => '💕 Valentine\'s Day',
            'wedding' => '💍 Wedding',
            'engagement' => '💎 Engagement',
            'graduation' => '🎓 Graduation',
            'promotion' => '🚀 Promotion',
            'baby_shower' => '👶 Baby Shower',
            'retirement' => '🏖️ Retirement',
            'mother_day' => '👩 Mother\'s Day',
            'father_day' => '👨 Father\'s Day',
            'christmas' => '🎄 Christmas',
            'new_year' => '🎆 New Year',
            'other' => '✨ Other',
        ];
        return $labels[$this->celebration_type] ?? $this->celebration_type;
    }

    /**
     * Get celebration type labels (static method)
     */
    public static function getCelebrationTypeLabels()
    {
        return [
            'birthday' => '🎂 Birthday',
            'anniversary' => '💑 Anniversary',
            'valentine' => '💕 Valentine\'s Day',
            'wedding' => '💍 Wedding',
            'engagement' => '💎 Engagement',
            'graduation' => '🎓 Graduation',
            'promotion' => '🚀 Promotion',
            'baby_shower' => '👶 Baby Shower',
            'retirement' => '🏖️ Retirement',
            'mother_day' => '👩 Mother\'s Day',
            'father_day' => '👨 Father\'s Day',
            'christmas' => '🎄 Christmas',
            'new_year' => '🎆 New Year',
            'other' => '✨ Other',
        ];
    }

    /**
     * Get available icons (static method)
     */
    public static function getAvailableIcons()
    {
        return [
            'bi bi-heart-fill',
            'bi bi-balloon-heart-fill',
            'bi bi-suit-heart-fill',
            'bi bi-hearts',
            'bi bi-mortarboard-fill',
            'bi bi-rocket-takeoff-fill',
            'bi bi-star-fill',
            'bi bi-flower1',
            'bi bi-emoji-smile-fill',
            'bi bi-gift-fill',
            'bi bi-party-popper',
            'bi bi-trophy-fill',
            'bi bi-award-fill',
            'bi bi-cup-straw',
            'bi bi-camera-fill',
        ];
    }

    /**
     * Scope queries
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('celebration_type', $type);
    }

    /**
     * Get default values for a celebration type
     */
    public static function getDefaults($celebration_type)
    {
        $defaults = [
            'birthday' => [
                'title' => '🎂 Happy Birthday!',
                
                'love_message' => 'Happy Birthday! 🎉 Wishing you the most amazing day filled with joy, laughter, and wonderful memories!',
                'yes_message' => 'Yes! Let\'s celebrate!',
                'no_message' => 'I\'ll make it up to you with extra love next time!',
                'icon' => 'bi bi-balloon-heart-fill',
                'primary_color' => '#ff6b9d',
                'secondary_color' => '#ffd700',
            ],
            'anniversary' => [
                'title' => '💑 Happy Anniversary!',
                'love_message' => 'Happy Anniversary! 💕 Thank you for all the beautiful moments we\'ve shared together. Here\'s to many more years of love and happiness!',
                'yes_message' => 'Yes! Let\'s celebrate our special day!',
                'no_message' => 'I\'ll show my love in my own special way!',
                'icon' => 'bi bi-heart-fill',
                'primary_color' => '#ff1493',
                'secondary_color' => '#ff69b4',
            ],
            'valentine' => [
                'title' => '💕 Happy Valentine\'s Day!',
                'love_message' => 'Happy Valentine\'s Day! 💕 You make every moment special. I love you more each day!',
                'yes_message' => 'Yes! Let\'s spend this beautiful day together!',
                'no_message' => 'I\'ll still love you forever!',
                'icon' => 'bi bi-suit-heart-fill',
                'primary_color' => '#ff1493',
                'secondary_color' => '#ff69b4',
            ],
            'wedding' => [
                'title' => '💍 Happy Wedding Day!',
                'love_message' => 'Happy Wedding Day! 💕 Today marks the beginning of your forever story. Wishing you a lifetime of love and happiness!',
                'yes_message' => 'Yes! This is the most magical day!',
                'no_message' => 'All my love and blessings to you!',
                'icon' => 'bi bi-hearts',
                'primary_color' => '#ffffff',
                'secondary_color' => '#c9184a',
            ],
            'engagement' => [
                'title' => '💎 Congratulations on Your Engagement!',
                'love_message' => 'Congratulations on your Engagement! 💎 What a beautiful moment! Wishing you endless love and joy on this wonderful journey!',
                'yes_message' => 'Yes! This is the beginning of forever!',
                'no_message' => 'Sending all my love and best wishes!',
                'icon' => 'bi bi-hearts',
                'primary_color' => '#e91e63',
                'secondary_color' => '#ffd700',
            ],
            'graduation' => [
                'title' => '🎓 Congratulations, Graduate!',
                'love_message' => 'Congratulations, Graduate! 🎓 You did it! So proud of your achievements. Here\'s to your bright future!',
                'yes_message' => 'Yes! Let\'s celebrate this incredible milestone!',
                'no_message' => 'I\'m still so proud of you!',
                'icon' => 'bi bi-mortarboard-fill',
                'primary_color' => '#4169e1',
                'secondary_color' => '#ffd700',
            ],
            'promotion' => [
                'title' => '🚀 Congratulations on Your Promotion!',
                'love_message' => 'Congratulations on your Promotion! 🚀 You deserve this! So incredibly proud of your success and hard work!',
                'yes_message' => 'Yes! Let\'s celebrate your amazing achievement!',
                'no_message' => 'You\'re still a superstar to me!',
                'icon' => 'bi bi-rocket-takeoff-fill',
                'primary_color' => '#ff6b9d',
                'secondary_color' => '#4169e1',
            ],
            'baby_shower' => [
                'title' => '👶 Exciting Times Ahead!',
                'love_message' => 'Exciting times ahead! 👶 Congratulations on the new arrival! Wishing you love, joy, and wonderful memories with your little one!',
                'yes_message' => 'Yes! Let\'s celebrate this beautiful new chapter!',
                'no_message' => 'Sending all my love and support!',
                'icon' => 'bi bi-suit-heart-fill',
                'primary_color' => '#87ceeb',
                'secondary_color' => '#ffc0cb',
            ],
            'retirement' => [
                'title' => '🏖️ Happy Retirement!',
                'love_message' => 'Happy Retirement! 🏖️ You\'ve earned this well-deserved rest. Here\'s to new adventures, relaxation, and endless joy!',
                'yes_message' => 'Yes! Let\'s celebrate this new chapter!',
                'no_message' => 'Wishing you the happiest retirement!',
                'icon' => 'bi bi-palmtree',
                'primary_color' => '#ff6b9d',
                'secondary_color' => '#20b2aa',
            ],
            'mother_day' => [
                'title' => '👩 Happy Mother\'s Day!',
                'love_message' => 'Happy Mother\'s Day! 👩 Thank you for everything you do. You\'re the heart of our family and we love you so much!',
                'yes_message' => 'Yes! Let\'s celebrate you today!',
                'no_message' => 'I\'m so grateful for all that you are!',
                'icon' => 'bi bi-flower1',
                'primary_color' => '#ff69b4',
                'secondary_color' => '#ffd700',
            ],
            'father_day' => [
                'title' => '👨 Happy Father\'s Day!',
                'love_message' => 'Happy Father\'s Day! 👨 Thank you for being an amazing dad. Your love and support mean everything to us!',
                'yes_message' => 'Yes! Let\'s celebrate you today!',
                'no_message' => 'You\'re the best dad ever!',
                'icon' => 'bi bi-suit-heart-fill',
                'primary_color' => '#4169e1',
                'secondary_color' => '#ffd700',
            ],
            'christmas' => [
                'title' => '🎄 Merry Christmas!',
                'love_message' => 'Merry Christmas! 🎄 Wishing you a magical holiday season filled with warmth, love, and cherished moments with those you hold dear!',
                'yes_message' => 'Yes! Let\'s make this Christmas unforgettable!',
                'no_message' => 'Wishing you all the joy and wonder of the season!',
                'icon' => 'bi bi-heart-fill',
                'primary_color' => '#c41e3a',
                'secondary_color' => '#00a651',
            ],
            'new_year' => [
                'title' => '🎆 Happy New Year!',
                'love_message' => 'Happy New Year! 🎆 Here\'s to a fresh start, new dreams, and amazing adventures in the year ahead!',
                'yes_message' => 'Yes! Let\'s ring in this new year together!',
                'no_message' => 'Wishing you a year full of joy and success!',
                'icon' => 'bi bi-party-popper',
                'primary_color' => '#ffd700',
                'secondary_color' => '#ff6b9d',
            ],
            'other' => [
                'title' => '✨ Special Celebration',
                'love_message' => 'Today is special! 💕 Sending you all my love and best wishes!',
                'yes_message' => 'Yes! Let\'s make this moment unforgettable!',
                'no_message' => 'My love and support are always with you!',
                'icon' => 'bi bi-heart-fill',
                'primary_color' => '#ff6b9d',
                'secondary_color' => '#c44569',
            ],
        ];

        return $defaults[$celebration_type] ?? $defaults['other'];
    }
}
