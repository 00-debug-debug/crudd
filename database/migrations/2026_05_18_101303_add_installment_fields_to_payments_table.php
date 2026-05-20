<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rename 'Full' → 'Paid' in existing data before changing the enum
        DB::statement("UPDATE payments SET status = 'Paid' WHERE status = 'Full'");

        Schema::table('payments', function (Blueprint $table) {
            $table->integer('installment_number')->nullable()->after('loan_id');
            $table->date('due_date')->nullable()->after('installment_number');
            $table->decimal('amount_due', 12, 2)->default(0)->after('due_date');
            $table->decimal('penalty', 12, 2)->default(0)->after('remaining_balance');
        });

        DB::statement("ALTER TABLE payments MODIFY payment_date DATE NULL");
        DB::statement("ALTER TABLE payments MODIFY remaining_balance DECIMAL(12,2) NULL");
        DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('Pending','Partial','Paid','Overdue') NOT NULL DEFAULT 'Pending'");
    }

    public function down(): void
    {
        DB::statement("UPDATE payments SET status = 'Full' WHERE status = 'Paid'");
        DB::statement("ALTER TABLE payments MODIFY COLUMN status ENUM('Partial','Full') NOT NULL DEFAULT 'Partial'");

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['installment_number', 'due_date', 'amount_due', 'penalty']);
        });

        DB::statement("ALTER TABLE payments MODIFY payment_date DATE NOT NULL");
        DB::statement("ALTER TABLE payments MODIFY remaining_balance DECIMAL(12,2) NOT NULL");
    }
};
