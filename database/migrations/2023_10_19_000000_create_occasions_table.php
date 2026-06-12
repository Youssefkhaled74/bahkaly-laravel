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
        Schema::create('occasions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name', 255)->nullable();
            $table->string('desc', 1200)->nullable();
            $table->integer('occasion_type_id')->nullable();
            $table->string('location', 500)->nullable();
            $table->integer('city_id')->nullable();
            $table->date('date')->nullable();
            $table->time('time')->nullable();
            $table->integer('added_by')->nullable();
            $table->integer('by_admin_id')->nullable();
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
        Schema::dropIfExists('occasions');
    }
};
