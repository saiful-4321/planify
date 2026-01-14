<?php

namespace App\Modules\Settings\Models;

use App\Modules\Main\Utilities\ActivityLogTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    use HasFactory, ActivityLogTrait;

    protected $table = 'company_settings';

    protected $fillable = [
        'company_name',
        'short_name',
        'contact_person',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'email',
        'phone',
        'website_url',
        'meta_title',
        'meta_desc',
        'meta_tags',
        'logo_white',
        'logo_dark',
        'logo_white_small',
        'logo_dark_small',
        'favicon',
        'registration_active',
        'password_reset_active',
        'date_format',
        'time_format',
        'timezone',
        'currency_symbol',
        'currency_code',
        'social_facebook',
        'social_twitter',
        'social_linkedin',
        'social_instagram',
        'social_youtube',
    ];
}
