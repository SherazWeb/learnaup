<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_profiles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tech_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('field_of_interest');
            $table->integer('semester');
            $table->string('skills', 255)->nullable(); 
            $table->text('experience')->nullable();  
            $table->string('links')->nullable(); 
            $table->timestamps();  
        });
    }

    public function down()
    {
        Schema::dropIfExists('profiles');
    }
};