<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('pertanyaan', function (Blueprint $table) {
        $table->renameColumn('teks_pertanyaan', 'pertanyaan');
    });
}

public function down(): void
{
    Schema::table('pertanyaan', function (Blueprint $table) {
        $table->renameColumn('pertanyaan', 'teks_pertanyaan');
    });
}
};
