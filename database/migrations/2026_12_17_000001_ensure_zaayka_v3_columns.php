<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admins') && !Schema::hasColumn('admins', 'last_login')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->dateTime('last_login')->nullable()->after('role');
            });
        }

        if (Schema::hasTable('orders') && !Schema::hasColumn('orders', 'order_notes')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('order_notes', 500)->nullable()->after('longitude');
            });
        }

        if (Schema::hasTable('menu_items') && !Schema::hasColumn('menu_items', 'spice_level')) {
            Schema::table('menu_items', function (Blueprint $table) {
                $table->unsignedTinyInteger('spice_level')->default(0)->after('image');
            });
        }

        if (Schema::hasTable('contact_messages') && !Schema::hasColumn('contact_messages', 'is_read')) {
            Schema::table('contact_messages', function (Blueprint $table) {
                $table->boolean('is_read')->default(false)->after('message');
            });
        }

        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->string('setting_key', 60)->primary();
                $table->string('setting_value', 500)->default('');
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            });

            DB::table('settings')->insertOrIgnore([
                ['setting_key' => 'phone', 'setting_value' => '0300-0000000'],
                ['setting_key' => 'whatsapp', 'setting_value' => '923000000000'],
                ['setting_key' => 'email', 'setting_value' => 'info@zaayka.pk'],
                ['setting_key' => 'address', 'setting_value' => 'Main Boulevard, Gulberg III, Lahore'],
                ['setting_key' => 'opening_hours', 'setting_value' => '12:00 PM – 11:00 PM, every day'],
                ['setting_key' => 'delivery_charge', 'setting_value' => '150'],
                ['setting_key' => 'free_delivery_min', 'setting_value' => '3000'],
                ['setting_key' => 'facebook', 'setting_value' => 'https://facebook.com/'],
                ['setting_key' => 'instagram', 'setting_value' => 'https://instagram.com/'],
                ['setting_key' => 'announcement', 'setting_value' => 'Free delivery on orders above PKR 3,000 • Fresh charcoal BBQ every evening'],
            ]);
        }
    }

    public function down(): void
    {
        // Non-destructive: keep existing restaurant data intact
    }
};
