<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * MySQL-only triggers. SQLite/MySQL lain di-skip agar test in-memory tetap jalan.
     */
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        // 1. activity_logs append-only (audit log tidak boleh diubah/dihapus lewat SQL)
        DB::unprepared("
            CREATE TRIGGER trg_activity_logs_append_only_update
            BEFORE UPDATE ON activity_logs FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'activity_logs is append-only';
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_activity_logs_append_only_delete
            BEFORE DELETE ON activity_logs FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'activity_logs is append-only';
            END
        ");

        // 2. returned_at otomatis terisi saat loan jadi selesai (kalau belum)
        DB::unprepared("
            CREATE TRIGGER trg_loans_set_returned_at
            BEFORE UPDATE ON loans FOR EACH ROW
            BEGIN
                IF NEW.status = 'selesai' AND NEW.returned_at IS NULL THEN
                    SET NEW.returned_at = NOW();
                END IF;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS trg_activity_logs_append_only_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_activity_logs_append_only_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_loans_set_returned_at');
    }
};
