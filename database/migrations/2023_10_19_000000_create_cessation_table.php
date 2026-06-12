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
        Schema::create('cessation', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('desc', 1200)->nullable();
            $table->string('about', 1200)->nullable();
            $table->string('about_system', 1200)->nullable();
            $table->string('message', 1200)->nullable();
            $table->string('vision', 1200)->nullable();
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
        Schema::dropIfExists('cessation');
    }
};
