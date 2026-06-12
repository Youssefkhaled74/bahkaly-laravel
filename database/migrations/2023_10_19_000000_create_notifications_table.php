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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('title', 1255)->nullable();
            $table->string('content', 1255)->nullable();
            $table->integer('for_id')->nullable();
            $table->integer('target_id')->nullable();
            $table->integer('type')->default(0)->comment('1 => user activation');
            $table->tinyInteger('action_type')->default(0)->comment('0 => pending , 1 => accepted , 2 => rejected');
            $table->string('rejection_reasons', 1200)->nullable();
            $table->integer('read')->default(0);
            $table->tinyInteger('is_end')->default(0);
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
        Schema::dropIfExists('notifications');
    }
};
