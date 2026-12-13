<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fix the "mate_*" typo in the categories SEO columns.
 */
return new class extends Migration
{
    private array $columns = [
        'mate_title' => 'meta_title',
        'mate_description' => 'meta_description',
        'mate_keyword' => 'meta_keyword',
    ];

    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            foreach ($this->columns as $from => $to) {
                $table->renameColumn($from, $to);
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            foreach ($this->columns as $from => $to) {
                $table->renameColumn($to, $from);
            }
        });
    }
};
