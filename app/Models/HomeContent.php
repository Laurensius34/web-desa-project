<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeContent extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'about_text',
        'about_image',
        'logo_image',
        'email',
        'contact',
        'address',
        'instagram_link',
        'facebook_link',
        'twitter_link',
        'tiktok_link',
        'google_maps_iframe',
        'luas_wilayah',
    ];
}
