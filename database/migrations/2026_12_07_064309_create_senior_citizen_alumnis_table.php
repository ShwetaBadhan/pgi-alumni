<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('senior_citizen_alumni', function (Blueprint $table) {
        $table->id();
        
        // ✅ Lengths ko realistic size mein kam kiya gaya hai aur alag se index lagaya gaya hai
        $table->string('old_member_id', 50)->nullable()->index(); 
        $table->string('title', 20)->nullable();
        $table->string('first_name', 100);
        $table->string('middle_name', 100)->nullable();
        $table->string('last_name', 100);
        $table->string('email', 150)->nullable()->index(); // Email par alag index
        $table->string('phone', 30)->nullable();
        $table->string('whatsapp', 30)->nullable();
        $table->date('dob')->nullable();
        $table->string('degree_completed', 100)->nullable();
        $table->string('department', 150)->nullable();
        $table->year('year_of_passing')->nullable();
        $table->year('year_of_joining')->nullable();
        $table->string('residence_country', 100)->nullable();
        $table->string('current_specialty', 150)->nullable();
        $table->timestamps();
        
        // ❌ Purana bada composite index hata diya gaya hai
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('senior_citizen_alumnis');
    }
};
