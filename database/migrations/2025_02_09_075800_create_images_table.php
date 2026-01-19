<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('picture')->nullable();
            $table->string('link')->nullable();
            $table->text('description')->nullable();
            $table->text('result')->nullable()->default('Not Proccessed');
            $table->text('diagonosis')->nullable();
            $table->tinyInteger('rad_seen')->default('0');
            $table->tinyInteger('doctor_seen')->default('0');
            $table->tinyInteger('status')->default('0');
            $table->unsignedBigInteger ('patient_id')->nullable();
            $table->unsignedBigInteger ('rad_id')->nullable();
            $table->unsignedBigInteger ('doctor_id')->nullable();
            $table->timestamps();

            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('Cascade');
            $table->foreign('rad_id')->references('id')->on('radiologists')->onDelete('Cascade');
            $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('Cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('images');
    }
}
