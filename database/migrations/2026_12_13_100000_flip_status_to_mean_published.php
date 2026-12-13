<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * "status" used to mean "hidden" (1 = hidden, 0 = visible).
 * From now on it means "published" (1 = visible, 0 = hidden),
 * so existing values are flipped to keep every row as it was.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['categories', 'posts'] as $table) {
            DB::table($table)->update(['status' => DB::raw('1 - status')]);
            Schema::table($table, function (Blueprint $t) {
                $t->tinyInteger('status')->default(1)->change();
            });
        }
    }

    public function down(): void
    {
        foreach (['categories', 'posts'] as $table) {
            DB::table($table)->update(['status' => DB::raw('1 - status')]);
            Schema::table($table, function (Blueprint $t) {
                $t->tinyInteger('status')->default(0)->change();
            });
        }
    }
};
