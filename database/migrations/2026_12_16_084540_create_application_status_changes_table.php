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
        // One row per move through the pipeline. Rows are only ever added, never changed,
        // so there is a created_at and no updated_at.
        Schema::create('application_status_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_id')->index()->constrained()->cascadeOnDelete();
            $table->string('from_status')->nullable(); // null on the first row, when the application was added
            $table->string('to_status');
            $table->string('note', 255)->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_status_changes');
    }
};
