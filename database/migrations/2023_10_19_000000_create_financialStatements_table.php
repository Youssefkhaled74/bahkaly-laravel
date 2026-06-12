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
        Schema::create('financial_statements', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('user_name', 255)->nullable();
            $table->integer('amount')->nullable();
            $table->integer('transaction_type_id')->nullable();
            $table->string('notes', 1200)->nullable();
            $table->integer('added_by')->nullable();
            $table->integer('operation_type')->default(0)->comment('1 => in , 2 => out');
            $table->integer('cessation_id')->default(1);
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
        Schema::dropIfExists('financial_statements');
    }
};
