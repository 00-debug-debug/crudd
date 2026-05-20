<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('borrowers', function (Blueprint $table) {
            $table->string('contact_person_name')->nullable()->after('notes');
            $table->string('contact_person_phone', 20)->nullable()->after('contact_person_name');
            $table->string('contact_person_relationship')->nullable()->after('contact_person_phone');
        });
    }

    public function down(): void
    {
        Schema::table('borrowers', function (Blueprint $table) {
            $table->dropColumn(['contact_person_name', 'contact_person_phone', 'contact_person_relationship']);
        });
    }
};
