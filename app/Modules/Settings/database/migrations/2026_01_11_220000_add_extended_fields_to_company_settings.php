<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('company_settings', function (Blueprint $table) {
            // Address Details
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');
            $table->string('zip_code')->nullable()->after('state');
            $table->string('country')->nullable()->after('zip_code');

            // Contact
            $table->string('contact_person')->nullable()->after('company_name');
            $table->string('website_url')->nullable()->after('email');

            // Formatting
            $table->string('date_format')->default('Y-m-d')->after('registration_active');
            $table->string('time_format')->default('H:i:s')->after('date_format');
            $table->string('timezone')->default('UTC')->after('time_format');
            $table->string('currency_symbol')->default('$')->after('timezone');
            $table->string('currency_code')->default('USD')->after('currency_symbol');

            // Social Media
            $table->string('social_facebook')->nullable()->after('currency_code');
            $table->string('social_twitter')->nullable()->after('social_facebook');
            $table->string('social_linkedin')->nullable()->after('social_twitter');
            $table->string('social_instagram')->nullable()->after('social_linkedin');
            $table->string('social_youtube')->nullable()->after('social_instagram');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_settings', function (Blueprint $table) {
            $table->dropColumn([
                'city',
                'state',
                'zip_code',
                'country',
                'contact_person',
                'website_url',
                'date_format',
                'time_format',
                'timezone',
                'currency_symbol',
                'currency_code',
                'social_facebook',
                'social_twitter',
                'social_linkedin',
                'social_instagram',
                'social_youtube'
            ]);
        });
    }
};
