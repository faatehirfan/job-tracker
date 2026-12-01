<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->index(); // add nullable so existing companies yg takde user id still work and not crash.
            $table->dropUnique(['name']);
            $table->unique(['user_id', 'name']);
        });

        Schema::table('job_applications', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->index();
        });

        $ownerId = DB::table('users')->orderBy('id')->value('id');

        if ($ownerId !== null) {
            DB::table('companies')->whereNull('user_id')->update(['user_id' => $ownerId]);
            DB::table('job_applications')->whereNull('user_id')->update(['user_id' => $ownerId]);
        }

        $this->tightenToNonNullable();
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'name']);
            $table->unique('name');
            $table->dropIndex(['user_id']);
            $table->dropColumn('user_id');
        });
    }

    /**
     * Existing rows are backfilled to the oldest user. If rows remain without an
     * owner (no users exist yet), the column stays nullable so the migration does
     * not fail; the app never writes null and the ownership test asserts this.
     */
    private function tightenToNonNullable(): void
    {
        $hasOrphans = DB::table('companies')->whereNull('user_id')->exists()
            || DB::table('job_applications')->whereNull('user_id')->exists();

        if ($hasOrphans) {
            return;
        }

        Schema::table('companies', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });

        Schema::table('job_applications', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
};
