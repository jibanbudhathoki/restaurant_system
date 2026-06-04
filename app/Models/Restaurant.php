<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Restaurant extends Model
{
    protected $fillable = [
        'name', 
        'subdomain', 
        'custom_domain', 
        'owner_id', 
        'is_active',
        'public_key',
        'secret_key',
        'plan_id',
        'trial_ends_at',
        'subscription_ends_at',
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'subdomain';
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    protected static function booted()
    {
        static::creating(function ($restaurant) {
            $restaurant->public_key = 'nep_pk_' . \Illuminate\Support\Str::random(32);
            $restaurant->secret_key = 'nep_sk_' . \Illuminate\Support\Str::random(32);
        });
    }

    public function settings(): HasOne
    {
        return $this->hasOne(Setting::class);
    }

    /**
     * Get settings, creating default ones if they don't exist.
     */
    public function getSettingsAttribute()
    {
        // Force finding the setting belonging to THIS restaurant
        $settings = Setting::where('restaurant_id', $this->id)->first();
        
        if (!$settings) {
            $settings = Setting::create([
                'restaurant_id' => $this->id,
                'site_name' => $this->name,
            ]);
        }
        
        return $settings;
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Check if the restaurant has access to a specific feature based on their plan.
     */
    public function hasFeature(string $feature): bool
    {
        if (!$this->plan) return false;
        
        $planSlug = $this->plan->slug;
        
        $featureMap = [
            'starter' => ['qr_menu', 'order_management'],
            'professional' => ['qr_menu', 'order_management', 'inventory', 'analytics', 'whatsapp', 'custom_subdomain'],
            'enterprise' => ['qr_menu', 'order_management', 'inventory', 'analytics', 'whatsapp', 'custom_subdomain', 'kds', 'api', 'multi_outlet', 'white_label'],
        ];
        
        return in_array($feature, $featureMap[$planSlug] ?? []);
    }

    /**
     * Get the maximum number of menu items allowed for the current plan.
     */
    public function getMenuItemLimit(): int
    {
        if (!$this->plan) return 0;
        
        return $this->plan->slug === 'starter' ? 50 : 999999;
    }

    /**
     * Check if the restaurant can add more menu items.
     */
    public function canAddMenuItem(): bool
    {
        return $this->menuItems()->count() < $this->getMenuItemLimit();
    }
}
