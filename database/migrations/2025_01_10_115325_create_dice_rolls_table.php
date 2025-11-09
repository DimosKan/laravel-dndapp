<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiceRollsTable extends Migration
{
    public function up()
    {
        Schema::create('dice_rolls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campaignId');
            $table->unsignedBigInteger('userId');
            $table->string('username', 50);
            $table->string('dicetype', 4);
            $table->integer('dicenum');
            $table->integer('result');
            $table->timestamps();

            $table->foreign('campaignId')->references('id')->on('campaigns')->onDelete('cascade');
            $table->foreign('userId')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('dice_rolls');
    }
}

