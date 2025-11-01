<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('repository_access', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repository_id')->constrained()->onDelete('cascade');
            $table->foreignId('developer_id')->constrained()->onDelete('cascade');
            $table->string('access_level')->default('read');
            $table->timestamps();

            $table->unique(['repository_id', 'developer_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('repository_access');
    }
};