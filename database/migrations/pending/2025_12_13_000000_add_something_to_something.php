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
        // Schema::table('landing_infos', function (Blueprint $table) {
            // $table->integer('day_of_the_week')->nullable(); //1-monday,2-tuesday,3-wednesday,4-thursday,5-friday,6-saturday,7-sunday
            // $table->string('catch_location')->nullable();
            // $table->string('location_name')->nullable();
            // $table->uuid('state_id')->nullable();
			// $table->foreign('state_id')->references('id')->on('code_masters');
            // $table->uuid('district_id')->nullable();
			// $table->foreign('district_id')->references('id')->on('code_masters');
            // $table->string('main_equipment')->nullable();
            // $table->string('additional_equipment')->nullable();
        //     $table->string('species_name')->nullable();
        //     $table->float('kg')->nullable(); // weight
        //     $table->float('price_per_kg')->nullable();
        // });
        // Schema::table('landing_declarations', function (Blueprint $table) {
        //     // $table->boolean('used_in_monthly')->nullable();
        //     // $table->datetime('submitted_at')->nullable(); // date applicant send the application
        //     // $table->uuid('entity_id')->nullable();
        //     // $table->foreign('entity_id')->references('id')->on('entities');
        //     $table->uuid('landing_declare_monthly_id')->nullable();
		// 	$table->foreign('landing_declare_monthly_id')->references('id')->on('landing_declaration_monthlies');
        // });
        // Schema::table('landing_declaration_monthlies', function (Blueprint $table) {
            // $table->uuid('entity_id')->nullable();
            // $table->foreign('entity_id')->references('id')->on('entities');
            // $table->boolean('has_payed')->default(false);
            // $table->datetime('submitted_at')->nullable(); // date applicant send the application
        // });
        // Schema::table('subsistence_application', function (Blueprint $table) {
            // $table->boolean('is_approved_jkk')->nullable();
            // $table->uuid('entity_id')->nullable();
            // $table->foreign('entity_id')->references('id')->on('entities');
			// $table->uuid('user_id');// applicant
			// $table->foreign('user_id')->references('id')->on('users');
            // $table->datetime('submitted_at')->nullable(); // date applicant send the application
            // $table->uuid('fisherman_type_id')->nullable();
            // $table->foreign('fisherman_type_id')->references('id')->on('code_masters');
            // $table->unsignedTinyInteger('working_days_fishing_per_month')->nullable();
            // $table->integer('year_become_fisherman')->nullable();
            // $table->integer('becoming_fisherman_duration')->nullable();

            // $table->string('address1')->nullable();
            // $table->string('address2')->nullable();
            // $table->string('address3')->nullable();
			// $table->string('postcode', 5)->nullable();
			// $table->string('city')->nullable();
			// $table->uuid('district_id')->nullable();
            // $table->foreign('district_id')->references('id')->on('code_masters');//update
			// $table->uuid('state_id')->nullable();
            // $table->foreign('state_id')->references('id')->on('code_masters');//update
            
            // $table->string('contact_number')->nullable();
        // });
        // Schema::table('landing_declaration_monthlies', function (Blueprint $table) {
        //     $table->boolean('used_in_payment')->nullable();
        // });
        // Schema::table('subsistence_payments', function (Blueprint $table) {
            // $table->enum('status', ['Dijana', 'Dicetak', 'Dihantar','Disokong Daerah'])->nullable()->change();
            // $table->integer('year')->nullable();
            // $table->integer('month')->nullable();
            // $table->uuid('subsistence_payment_states_id')->nullable();
            // $table->foreign('subsistence_payment_states_id')->references('id')->on('subsistence_payment_states');
        // });
        // Schema::table('subsistence_payment_states', function (Blueprint $table) {
        //     // $table->enum('status', ['Dijana', 'Dicetak', 'Dihantar','Dilulus Negeri'])->nullable()->change();
        // });
        // Schema::table('subsistence_payment_payees', function (Blueprint $table) {
        //     // $table->enum('decision_district', ['Sokong', 'Tidak Sokong'])->nullable();
        //     // $table->boolean('has_landing')->default(false); // does the user have landing for the month
        //     $table->uuid('landing_monthly_id')->nullable(); //which landing it is referenced if any
        //     $table->foreign('landing_monthly_id')->references('id')->on('landing_declaration_monthlies');
        //     // $table->boolean('in_process')->default(false); // does the landing in in used for other payment application?
        //     // $table->boolean('have_paid')->default(false); // does the landing have been payed?
        // });
        // Schema::table('confiscation', function (Blueprint $table) {
        //     $table->uuid('confiscation_reason_id')->nullable();
		// 	$table->foreign('confiscation_reason_id')->references('id')->on('code_masters');
        // });
        // Schema::table('serial_numbers', function (Blueprint $table) {
        //     $table->string('application_type')->nullable()->change();
        // });
        // Schema::table('species', function (Blueprint $table) {
        //     // $table->string('application_type')->nullable()->change();
        //     $table->string('family_name')->nullable();
        //     $table->string('order_name')->nullable();
        // });
        // Schema::table('subsistence_list', function (Blueprint $table) {
        //     $table->enum('status', ['Dijana','Dicetak','Dihantar','Selesai'])->nullable()->change();
        // });
        // Schema::table('mppi_vessel_application', function (Blueprint $table) {
        //     $table->boolean('is_complete')->default(true);
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
