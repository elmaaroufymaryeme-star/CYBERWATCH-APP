<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('useful_sites', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('url');
            $table->text('description')->nullable();
            $table->string('category'); // malware analysis, OSINT, etc.
            $table->json('tags')->nullable();
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('useful_sites'); }
};