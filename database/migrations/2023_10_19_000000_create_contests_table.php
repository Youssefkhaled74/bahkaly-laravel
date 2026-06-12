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
        Schema::create('contests', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name', 255)->nullable();
            $table->text('desc', 5000)->nullable();
            $table->string('location', 1200)->nullable();
            $table->date('date')->nullable();
            $table->time('time')->nullable();
            $table->integer('slide_id')->nullable();
            $table->string('prize_type', 55)->nullable();
            $table->string('prize', 255)->nullable();
            $table->integer('prize_type_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->integer('contest_type_id')->nullable();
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
        Schema::dropIfExists('contests');
    }
};
