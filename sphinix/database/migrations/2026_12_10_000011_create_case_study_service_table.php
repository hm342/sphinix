<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_study_service', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('case_study_id')->constrained('case_studies')->cascadeOnDelete();
            $table->string('service_slug', 60)->index();
            $table->unique(['case_study_id', 'service_slug']);
        });

        // Backfill default service mappings for seeded case studies if present
        $defaults = [
            'aabo' => ['social-media', 'branding', 'video', 'dev'],
            'weconnect-care' => ['social-media', 'google-ads', 'video', 'email'],
            'saurashtra-group' => ['seo', 'branding', 'dev', 'email'],
            'veer-jewellers' => ['social-media', 'video', 'ecommerce', 'google-ads'],
            'kothari-agencies' => ['seo', 'google-ads', 'ecommerce', 'branding'],
            'riyom-jewels' => ['social-media', 'branding', 'ecommerce', 'seo'],
        ];

        $idsBySlug = DB::table('case_studies')->pluck('id', 'slug');
        $rows = [];
        foreach ($defaults as $slug => $serviceSlugs) {
            if (! isset($idsBySlug[$slug])) {
                continue;
            }
            foreach ($serviceSlugs as $serviceSlug) {
                $rows[] = [
                    'case_study_id' => $idsBySlug[$slug],
                    'service_slug' => $serviceSlug,
                ];
            }
        }

        if ($rows !== []) {
            DB::table('case_study_service')->insertOrIgnore($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('case_study_service');
    }
};
