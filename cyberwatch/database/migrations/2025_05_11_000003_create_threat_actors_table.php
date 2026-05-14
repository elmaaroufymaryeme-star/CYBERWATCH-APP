<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('threat_actors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country')->nullable();
            $table->text('description')->nullable();
            $table->json('malware_used')->nullable();
            $table->json('techniques')->nullable(); // MITRE IDs
            $table->json('targets')->nullable();
            $table->string('status')->default('active'); // active, inactive
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('threat_actors'); }
};