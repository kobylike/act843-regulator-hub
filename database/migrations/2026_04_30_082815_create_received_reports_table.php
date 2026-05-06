<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('received_reports', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->date('report_date');
            $table->integer('total_failed_logins');
            $table->integer('high_risk_ips');
            $table->float('avg_risk_score');
            $table->boolean('weak_password_policy');
            $table->integer('retention_violations');
            $table->json('extra_metrics')->nullable();
            $table->timestamps();

            $table->index('report_date');
            $table->index('company_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('received_reports');
    }
};
