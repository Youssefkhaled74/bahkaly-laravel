<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {

            $table->date('birth_date')->nullable();
            $table->string('blood_type')->nullable();
            $table->string('birth_place_id')->nullable();
    
            $table->string('country_id')->nullable();
            $table->string('university')->nullable();
            $table->date('graduation_year')->nullable();
            $table->string('specialization')->nullable();
            $table->string('qualification_id')->nullable();
    
            $table->string('wife_name')->nullable();
            $table->string('wife_family')->nullable();
            $table->integer('sons_count')->nullable();
            $table->integer('daughters_count')->nullable();
            
            $table->string('organization_name')->nullable();  
            $table->string('job_title')->nullable();          
            $table->integer('years_of_experience')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
