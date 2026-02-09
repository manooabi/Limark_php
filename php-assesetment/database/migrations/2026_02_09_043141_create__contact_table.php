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
        Schema::create('_contact', function (Blueprint $table) {
             $table->id(); // id:int
        $table->foreignId('company_id')
                  ->constrained('_company')
                  ->onDelete('cascade'); // Company_id:int

            $table->string('first_name'); // First_name:varchar
            $table->string('last_name');  // last_name:varchar
            $table->string('email');      // email:varchar
            $table->string('title');      // Title:varchar

            $table->timestamp('created_at')->useCurrent(); // create_at
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_contact');
    }
};
