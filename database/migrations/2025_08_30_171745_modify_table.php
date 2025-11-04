<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('vessel_license_applications', 'vessel_company_name')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->dropColumn('vessel_company_name');
            });
        }
        if (Schema::hasColumn('vessel_license_applications', 'office_email')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->dropColumn('office_email');
            });
        }
        if (Schema::hasColumn('vessel_license_applications', 'is_address_same')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->dropColumn('is_address_same');
            });
        }
        if (Schema::hasColumn('vessel_license_applications', 'company_address')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->dropColumn('company_address');
            });
        }
        if (Schema::hasColumn('vessel_license_applications', 'company_postcode')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->dropColumn('company_postcode');
            });
        }
        if (Schema::hasColumn('vessel_license_applications', 'company_district')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->dropColumn('company_district');
            });
        }
        if (Schema::hasColumn('vessel_license_applications', 'company_city')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->dropColumn('company_city');
            });
        }
        if (Schema::hasColumn('vessel_license_applications', 'business_type')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->dropColumn('business_type');
            });
        }
        if (Schema::hasColumn('vessel_license_applications', 'paid_modal')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->dropColumn('paid_modal');
            });
        }
        if (Schema::hasColumn('vessel_license_applications', 'accepted_modal')) {
            Schema::table('vessel_license_applications', function (Blueprint $table) {
                $table->dropColumn('accepted_modal');
            });
        }

        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->string('vessel_company_name')->after('vessel_owner_name')->nullable();
            $table->string('office_email')->after('vessel_company_name')->nullable();
            $table->boolean('is_address_same')->after('current_address')->nullable();
            $table->string('company_address')->after('is_address_same')->nullable();
            $table->string('company_postcode')->after('postcode')->nullable();
            $table->string('company_district')->after('district')->nullable();
            $table->string('company_city')->after('city')->nullable();
            $table->string('business_type')->after('company_expiry_date')->nullable();
            $table->string('paid_modal')->after('business_type')->nullable();
            $table->string('accepted_modal')->after('paid_modal')->nullable();
            $table->string('ownership_category')->change()->nullable();
        });

        if (Schema::hasColumn('vessel_license_shareholders', 'is_citizen')) {
            Schema::table('vessel_license_shareholders', function (Blueprint $table) {
                $table->dropColumn('is_citizen');
            });
        }
        if (Schema::hasColumn('vessel_license_shareholders', 'share_value_rm')) {
            Schema::table('vessel_license_shareholders', function (Blueprint $table) {
                $table->dropColumn('share_value_rm');
            });
        }

        Schema::table('vessel_license_shareholders', function (Blueprint $table) {
            $table->boolean('is_citizen')->after('ic_no')->nullable();
            $table->string('share_value_rm')->after('is_citizen')->nullable();
        });

        if (Schema::hasTable('vessel_registered')) {
            Schema::dropIfExists('vessel_registered');
        }
        Schema::create('vessel_registered', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->string('vessel_reg_no')->nullable();
            $table->string('zone')->nullable();
            $table->foreign('vessel_license_app_id', 'vr_vessel_app_fk')->references('id')->on('vessel_license_applications');
            $table->timestamps();
        });

        if (Schema::hasColumn('vessel_license_banks', 'account_type')) {
            Schema::table('vessel_license_banks', function (Blueprint $table) {
                $table->dropColumn('account_type');
            });
        }

        Schema::table('vessel_license_banks', function (Blueprint $table) {
            $table->string('bank_name')->change();
            $table->string('account_type')->after('bank_name')->nullable();
        });

        if (Schema::hasTable('vessel_company_assets')) {
            Schema::dropIfExists('vessel_company_assets');
        }
        Schema::create('vessel_company_assets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->foreign('vessel_license_app_id', 'vca_vessel_app_fk')->references('id')->on('vessel_license_applications');
            $table->year('year');
            $table->string('asset_type')->nullable();
            $table->decimal('asset_amount', 15, 2);
            $table->timestamps();
        });

        if (Schema::hasTable('vessel_audited_financial_statements')) {
            Schema::dropIfExists('vessel_audited_financial_statements');
        }
        Schema::create('vessel_audited_financial_statements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('vessel_license_app_id');
            $table->foreign('vessel_license_app_id', 'vafs_vessel_app_fk')->references('id')->on('vessel_license_applications');
            $table->year('year');
            $table->decimal('profit_loss_amount', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('vessel_license_applications', function (Blueprint $table) {
            $table->dropColumn([
                'vessel_company_name',
                'office_email',
                'is_address_same',
                'company_address',
                'company_postcode',
                'company_district',
                'company_city',
                'business_type',
                'paid_modal',
                'accepted_modal',
            ]);
        });

        Schema::table('vessel_license_shareholders', function (Blueprint $table) {
            $table->dropColumn([
                'is_citizen',
                'share_value_rm',
            ]);
        });

        Schema::dropIfExists('vessel_registered');
        Schema::dropIfExists('vessel_company_assets');
        Schema::dropIfExists('vessel_audited_financial_statements');

        Schema::table('vessel_license_banks', function (Blueprint $table) {
            $table->dropColumn('account_type');
        });
    }
};
