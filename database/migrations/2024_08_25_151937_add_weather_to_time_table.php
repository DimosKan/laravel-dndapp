<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('times', function (Blueprint $table) {
            $table->string('weather')->nullable(); // Add the weather column
        });
    }
    
    public function down()
    {
        Schema::table('times', function (Blueprint $table) {
            $table->dropColumn('weather');
        });
    }
};
