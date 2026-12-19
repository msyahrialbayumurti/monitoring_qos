<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('qos_measurements', function (Blueprint $table) {
            $table->timestamp('history_deleted_at')
                ->nullable()
                ->after('measured_at')
                ->index();
        });

        Schema::create('notification_dismissals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('measurement_id')
                ->constrained('qos_measurements')
                ->cascadeOnDelete();
            $table->timestamp('dismissed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'measurement_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_dismissals');

        Schema::table('qos_measurements', function (Blueprint $table) {
            $table->dropColumn('history_deleted_at');
        });
    }
};
