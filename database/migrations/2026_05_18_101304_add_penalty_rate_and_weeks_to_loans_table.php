<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->decimal('penalty_rate', 5, 2)->default(0)->after('interest_rate');
        });

        // Add 'weeks' option to term_unit enum
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE loans MODIFY COLUMN term_unit ENUM('days','weeks','months') NOT NULL DEFAULT 'months'");
    }

    public function down(): void
    {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE loans MODIFY COLUMN term_unit ENUM('days','months') NOT NULL DEFAULT 'months'");

        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('penalty_rate');
        });
    }
};
