<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS reviews_booking_id_unique ON reviews (booking_id)');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS reviews_booking_id_unique');
    }
};