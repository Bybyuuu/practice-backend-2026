<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement(
                \"ALTER TABLE bookings ALTER COLUMN status TYPE smallint USING (\"
                . \"CASE \"
                . \"WHEN status IN ('0','1','2','3') THEN status::smallint \"
                . \"WHEN status = 'pending' THEN 0 \"
                . \"WHEN status = 'confirmed' THEN 1 \"
                . \"WHEN status = 'cancelled' THEN 2 \"
                . \"WHEN status = 'completed' THEN 3 \"
                . \"WHEN status = 'booked' THEN 1 \"
                . \"ELSE 0 END)\"
            );
            DB::statement('ALTER TABLE bookings ALTER COLUMN status SET DEFAULT 0');
            return;
        }

        if ($driver === 'mysql') {
            DB::statement(
                \"UPDATE bookings SET status = CASE \"
                . \"WHEN status IN ('0','1','2','3') THEN status \"
                . \"WHEN status = 'pending' THEN 0 \"
                . \"WHEN status = 'confirmed' THEN 1 \"
                . \"WHEN status = 'cancelled' THEN 2 \"
                . \"WHEN status = 'completed' THEN 3 \"
                . \"WHEN status = 'booked' THEN 1 \"
                . \"ELSE 0 END\"
            );
            DB::statement('ALTER TABLE bookings MODIFY status TINYINT UNSIGNED NOT NULL DEFAULT 0');
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement(
                \"ALTER TABLE bookings ALTER COLUMN status TYPE varchar USING (\"
                . \"CASE \"
                . \"WHEN status = 0 THEN 'pending' \"
                . \"WHEN status = 1 THEN 'confirmed' \"
                . \"WHEN status = 2 THEN 'cancelled' \"
                . \"WHEN status = 3 THEN 'completed' \"
                . \"ELSE 'pending' END)\"
            );
            DB::statement(\"ALTER TABLE bookings ALTER COLUMN status SET DEFAULT 'pending'\");
            return;
        }

        if ($driver === 'mysql') {
            DB::statement(
                \"ALTER TABLE bookings MODIFY status VARCHAR(20) NOT NULL DEFAULT 'pending'\"
            );
        }
    }
};
