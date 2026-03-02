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
    Schema::create('jobs', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('company_name');
        $table->string('location');
        $table->string('category');
        $table->enum('job_type', ['Full-time', 'Part-time', 'Contract', 'Remote']);
        $table->string('salary_range')->nullable();
        $table->longText('description');
        $table->text('requirements');
        $table->string('contact_email');
        $table->boolean('is_active')->default(true);
        $table->timestamps(); // Created_at and Updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
