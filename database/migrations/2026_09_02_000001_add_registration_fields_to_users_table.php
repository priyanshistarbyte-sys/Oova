<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'entity_type')) {
                $table->string('entity_type')->default('individual')->after('account_type');
            }

            if (! Schema::hasColumn('users', 'company_name')) {
                $table->string('company_name')->nullable()->after('entity_type');
            }

            if (! Schema::hasColumn('users', 'campaign_targets')) {
                $table->json('campaign_targets')->nullable()->after('business_model');
            }

            if (! Schema::hasColumn('users', 'referral_source')) {
                $table->text('referral_source')->nullable()->after('verticals');
            }

            if (! Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id')->nullable()->unique()->after('password');
            }

            if (! Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('google_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            foreach (['avatar', 'google_id', 'referral_source', 'campaign_targets', 'company_name', 'entity_type'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
