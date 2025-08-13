<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('payments', function (Blueprint $table) {
        $table->foreignId('collector_id')->nullable()->change();
        $table->foreignId('admin_id')->nullable()->change();
    });

    // If your DB supports check constraints (like MySQL 8+):
    DB::statement("
        ALTER TABLE payments
        ADD CONSTRAINT chk_collector_or_admin
        CHECK (
            (collector_id IS NOT NULL AND admin_id IS NULL)
            OR (collector_id IS NULL AND admin_id IS NOT NULL)
        )
    ");
}

public function down()
{
    Schema::table('payments', function (Blueprint $table) {
        $table->foreignId('collector_id')->nullable(false)->change();
        $table->foreignId('admin_id')->nullable(false)->change();
    });

    DB::statement("ALTER TABLE payments DROP CONSTRAINT chk_collector_or_admin");
}
};
