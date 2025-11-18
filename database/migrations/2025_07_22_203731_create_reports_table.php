<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportsTable extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('location_id');

            $table->date('posting_date')->nullable();
            $table->string('payout_id')->nullable();    
            $table->string('customer_id')->nullable();    
            $table->string('invoice_number')->nullable();
            $table->decimal('net_fee', 10, 2)->nullable();
            $table->string('sales_report')->nullable();
            $table->string('payout_report')->nullable();
            $table->string('refund_report')->nullable();
            $table->string('pivot_group_report')->nullable();
            $table->string('sage_invoice_report')->nullable();
            $table->enum('status', ['Processed', 'Failed', 'Pending'])->default('Pending');         
            $table->timestamps();

            // Optional: Add foreign key if a locations table exists
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
}
