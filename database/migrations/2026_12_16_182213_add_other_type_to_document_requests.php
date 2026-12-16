<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_requests', function (Blueprint $t) {
            $t->string('other_type', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('document_requests', function (Blueprint $t) {
            $t->dropColumn('other_type');
        });
    }
};
