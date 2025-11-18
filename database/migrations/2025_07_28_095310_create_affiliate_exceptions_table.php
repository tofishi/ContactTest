<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAffiliateExceptionsTable extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_exceptions', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->string('value');
            $table->string('glcode')->nullable();
            $table->string('department')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
            $table->string('location')->nullable();
            $table->tinyInteger('status')->default(1); // 1 = active, 0 = inactive
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_exceptions');
    }
}