<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create speakers table
        Schema::create('speakers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('bio')->nullable();
            $table->string('photo_path')->nullable();
            $table->json('social_media')->nullable();
            $table->timestamps();
        });

        // 2. Add speaker_id column to class_speakers table
        Schema::table('class_speakers', function (Blueprint $table) {
            $table->foreignId('speaker_id')->nullable()->constrained('speakers')->nullOnDelete();
        });

        // 3. Migrate existing class_speakers to speakers
        $classSpeakers = DB::table('class_speakers')->get();
        foreach ($classSpeakers as $cs) {
            // Check if we already migrated this name to avoid redundant entries
            $existingId = DB::table('speakers')->where('name', $cs->name)->value('id');
            if ($existingId) {
                DB::table('class_speakers')->where('id', $cs->id)->update([
                    'speaker_id' => $existingId
                ]);
            } else {
                $speakerId = DB::table('speakers')->insertGetId([
                    'name' => $cs->name,
                    'bio' => $cs->bio,
                    'photo_path' => $cs->photo_path,
                    'social_media' => $cs->social_media,
                    'created_at' => $cs->created_at ?: now(),
                    'updated_at' => $cs->updated_at ?: now(),
                ]);
                DB::table('class_speakers')->where('id', $cs->id)->update([
                    'speaker_id' => $speakerId
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('class_speakers', function (Blueprint $table) {
            $table->dropForeign(['speaker_id']);
            $table->dropColumn('speaker_id');
        });

        Schema::dropIfExists('speakers');
    }
};
