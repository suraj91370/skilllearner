<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (! Schema::hasColumn('courses', 'thumbnail')) {
                $table->string('thumbnail', 500)->nullable()->after('instructor_avatar');
            }
            if (! Schema::hasColumn('courses', 'video_url')) {
                $table->string('video_url', 500)->nullable()->after('duration');
            }
            if (! Schema::hasColumn('courses', 'embed_url')) {
                $table->string('embed_url', 500)->nullable()->after('video_url');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('courses', 'thumbnail')) {
                $columns[] = 'thumbnail';
            }
            if (Schema::hasColumn('courses', 'video_url')) {
                $columns[] = 'video_url';
            }
            if (Schema::hasColumn('courses', 'embed_url')) {
                $columns[] = 'embed_url';
            }
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
