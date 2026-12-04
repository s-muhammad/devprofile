<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();
            $table->text('summary')->nullable();
            $table->string('image')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('description')->nullable();
            $table->json('chips')->nullable();
            $table->json('features')->nullable();
            $table->json('deliverables')->nullable();
            $table->json('process')->nullable();
            $table->json('faqs')->nullable();
            $table->json('related')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Move the services that previously lived in config into the database
        // so they can be managed from the admin panel right away.
        $now = now();
        $rows = [];
        $position = 0;

        foreach (config('service-pages', []) as $slug => $service) {
            $rows[] = [
                'title' => $service['title'],
                'slug' => $slug,
                'tagline' => $service['tagline'] ?? null,
                'summary' => $service['summary'] ?? null,
                'image' => $service['image'] ?? null,
                'meta_title' => $service['meta_title'] ?? null,
                'meta_description' => $service['meta_description'] ?? null,
                'description' => implode("\n\n", $service['description'] ?? []),
                'chips' => json_encode($service['chips'] ?? [], JSON_UNESCAPED_UNICODE),
                'features' => json_encode($service['features'] ?? [], JSON_UNESCAPED_UNICODE),
                'deliverables' => json_encode($service['deliverables'] ?? [], JSON_UNESCAPED_UNICODE),
                'process' => json_encode($service['process'] ?? [], JSON_UNESCAPED_UNICODE),
                'faqs' => json_encode($service['faqs'] ?? [], JSON_UNESCAPED_UNICODE),
                'related' => json_encode($service['related'] ?? [], JSON_UNESCAPED_UNICODE),
                'sort_order' => $position++,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows) {
            DB::table('services')->insert($rows);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
