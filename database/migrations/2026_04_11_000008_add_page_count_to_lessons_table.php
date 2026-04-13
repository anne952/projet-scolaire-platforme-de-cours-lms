<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('lessons', 'page_count')) {
            Schema::table('lessons', function (Blueprint $table) {
                $table->unsignedInteger('page_count')->default(1)->after('file_size');
            });
        }

        $lessons = DB::table('lessons')->get();

        foreach ($lessons as $lesson) {
            $pageCount = 1;

            if (! empty($lesson->file_path)) {
                $absolutePath = Storage::disk('public')->path($lesson->file_path);

                if (is_file($absolutePath)) {
                    $contents = @file_get_contents($absolutePath);

                    if ($contents !== false && (($lesson->file_mime ?? null) === 'application/pdf' || str_ends_with(strtolower((string) $lesson->file_path), '.pdf'))) {
                        preg_match_all('/\/Type\s*\/Page\b/', $contents, $matches);
                        $pageCount = max(1, count($matches[0]));
                    }
                }
            }

            DB::table('lessons')
                ->where('id', $lesson->id)
                ->update(['page_count' => $pageCount]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('lessons', 'page_count')) {
            Schema::table('lessons', function (Blueprint $table) {
                $table->dropColumn('page_count');
            });
        }
    }
};
