<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // add this

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('helpline')->nullable();
            $table->string('email')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('youtube')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('whatsapp')->nullable();
            $table->text('google_map')->nullable();
            $table->json('locations')->nullable();
            $table->string('default_image')->nullable();
            $table->string('footer_logo')->nullable();
            $table->string('language')->default('en');
            $table->integer('show_all_page')->default(1);
            $table->integer('accept_multiple')->default(1);
            $table->json('languages')->nullable();
            $table->json('options')->nullable();
            $table->string('tagline')->nullable();
            $table->string('default_participants')->nullable();
            $table->string('year_of_experience')->nullable();
            $table->string('achievement_title')->nullable();
            $table->string('opening_time')->nullable();
            $table->string('closing_time')->nullable();
            $table->string('login_image')->nullable();
            $table->json('features')->nullable();


            $table->string('support_1')->nullable();
            $table->string('support_2')->nullable();
            $table->timestamps();
        });

        // Insert default data
        DB::table('settings')->insert([
            'site_name' => 'Company Name',
            'logo' => 'default-logo.png',
            'favicon' => 'default-favicon.ico',
            'address' => 'Kathmandu, Nepal',
            'phone' => '+977-9812345678',
            'email' => 'info@example.com',
            'facebook' => 'https://facebook.com',
            'twitter' => 'https://twitter.com',
            'instagram' => 'https://instagram.com',
            'youtube' => 'https://youtube.com',
            'tiktok' => 'https://tiktok.com',
            'whatsapp' => '+977-9812345678',
            'google_map' => '<iframe src="https://maps.google.com/..."></iframe>',
            'default_image' => 'default-image.jpg',
            'show_all_page' => 1,
            'accept_multiple' => 1,
            'languages' => '["1"]',
            'tagline' => 'Tagline',
            'options' => '[]',
            'default_participants' => '1',
            'year_of_experience' => '3+',
            'achievement_title' => 'Achievement Title',
            'opening_time' => 'Monday - Friday: 9:00 AM - 5:00 PM',
            'closing_time' => 'Saturday - Sunday: Closed',
            'language' => 'en',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
