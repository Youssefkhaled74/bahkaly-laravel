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

            $table->string('father_name', 255)->nullable();
            $table->string('grandfather_name', 255)->nullable();
            $table->string('father_grandfather_name', 255)->nullable();
            $table->string('mother_name', 255)->nullable();
            $table->string('mobile_code', 20)->nullable();
            $table->string('mobile_number', 255)->nullable();
            $table->string('identifier', 255)->nullable();
            $table->string('user_type', 255)->default(1)->comment('1 => normal user , 2 => accredited user');
            $table->string('other', 1200)->nullable();
            $table->string('gender', 255)->nullable();
            $table->string('img')->nullable();
            $table->string('img_type')->nullable();
            $table->integer('city_id')->nullable();
            $table->integer('accredited_user_id')->nullable();
            $table->integer('code')->nullable();
            $table->string('fcm_token', 1200)->nullable();
            $table->timestamp('mobile_verified_at')->nullable();
            $table->integer('report_id')->nullable()->default(1);

            $table->dateTime('deleted_at')->nullable();
            $table->tinyInteger('is_activate')->default(1);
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
