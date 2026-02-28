<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE borrowings MODIFY COLUMN status ENUM('pending','borrowed','returned','overdue') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("UPDATE borrowings SET status = 'borrowed' WHERE status = 'pending'");
        DB::statement("ALTER TABLE borrowings MODIFY COLUMN status ENUM('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed'");
    }
};

