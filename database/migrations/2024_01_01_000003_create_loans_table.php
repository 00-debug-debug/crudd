<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrower_id')->constrained('borrowers')->onDelete('restrict');
            $table->foreignId('loan_type_id')->constrained('loan_types')->onDelete('restrict');
            $table->decimal('amount', 12, 2);
            $table->decimal('interest_rate', 5, 2);
            $table->integer('term');
            $table->enum('term_unit', ['days', 'months'])->default('months');
            $table->date('date_released');
            $table->date('due_date');
            $table->decimal('total_payable', 12, 2);
            $table->enum('status', ['Pending', 'Approved', 'Paid', 'Overdue'])->default('Pending');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
