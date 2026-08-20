<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id(); $table->string('key')->unique(); $table->longText('value')->nullable(); $table->timestamps();
        });
        $now = now();
        DB::table('settings')->insert([
            ['key' => 'site_name', 'value' => 'বাংলা নিউজ', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'default_seo_title', 'value' => 'বাংলা নিউজ | সর্বশেষ সংবাদ', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'default_seo_description', 'value' => 'দেশ ও বিশ্বের সর্বশেষ বাংলা সংবাদ, বিশ্লেষণ ও তথ্য।', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'footer_text', 'value' => 'দেশ ও বিশ্বের নির্ভরযোগ্য সংবাদ জানাতে বাংলা নিউজ প্রতিদিন কাজ করে।', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'logo', 'value' => 'images/nbc-news24-logo.png', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'favicon', 'value' => 'images/nbc-news24-logo.png', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'default_placeholder_image', 'value' => 'images/nbc-news24-logo.png', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
    public function down(): void { Schema::dropIfExists('settings'); }
};
