<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('type')->default('vaccination'); // vaccination, test
            $table->text('notes')->nullable();
            $table->foreignId('vaccine_type_id')->nullable()->constrained('vaccine_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['vaccine_type_id']);
            $table->dropColumn(['type', 'notes', 'vaccine_type_id']);
        });
    }
};
