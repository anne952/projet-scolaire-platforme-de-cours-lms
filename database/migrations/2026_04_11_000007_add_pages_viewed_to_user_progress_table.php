<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('user_progress', 'pages_viewed')) {
            Schema::table('user_progress', function (Blueprint $table) {
                $table->unsignedInteger('pages_viewed')->default(0)->after('progress');
            });
        }
    }

    public function down(): void
    {
        Schema::table('user_progress', function (Blueprint $table) {
            $table->dropColumn('pages_viewed');
        });
    }
};
