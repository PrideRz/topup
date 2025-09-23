<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('nominals', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->unsignedBigInteger('amount');
            $table->unsignedBigInteger('price');
            $table->string('badge')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('nominals');
    }
};
