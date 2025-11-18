<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports_log', function (Blueprint $table) {
            $table->id(); // auto-increment primary key
            $table->string('sales_file_name')->nullable();
            $table->string('payout_file_name')->nullable();
            $table->string('refund_files_name')->nullable();
            $table->string('output_file_name')->nullable();
            $table->timestamps(); // includes created_at and updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports_log');
    }
};
