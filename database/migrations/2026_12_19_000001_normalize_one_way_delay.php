<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('qos_measurements')
            ->whereNull('ping')
            ->whereNotNull('delay')
            ->update([
                'ping' => DB::raw('delay'),
                'delay' => DB::raw('ROUND(delay / 2, 2)'),
            ]);

        DB::table('qos_measurements')
            ->whereNotNull('ping')
            ->update([
                'delay' => DB::raw('ROUND(ping / 2, 2)'),
            ]);
    }

    public function down(): void
    {
    }
};
