<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformSetting extends Model
{
    protected $fillable = [
        'site_name',
        'contact_email',
        'contact_phone',
        'address',
        'logo',
        'allow_new_registrations',
        'facebook_url',
        'instagram_url',
        'twitter_url',
        'hero_title',
        'hero_subtitle',
        'hero_cta_text',
        'hero_badge',
        'favicon',
        'site_title_suffix',
    ];

    public static function get(): self
    {
        return static::firstOrCreate([], [
            'site_name' => 'NepCafe',
            'hero_title' => 'Best Restaurant Management Software in Nepal',
            'hero_subtitle' => 'With NepCafe, manage all your restaurant operations, orders, menu, inventory, finance and more, all from one system.',
            'hero_cta_text' => 'Start a 14-day Free Trial',
            'hero_badge' => "Nepal's Trusted Restaurant POS 🇳🇵",
            'site_title_suffix' => 'Best Restaurant Management Software in Nepal',
        ]);
    }
}
