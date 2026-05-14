<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('severity', ['low','medium','high','critical']);
            $table->text('description');
            $table->string('source_ip')->nullable();
            $table->boolean('resolved')->default(false);
            $table->timestamp('occurred_at');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('alerts');
    }
};