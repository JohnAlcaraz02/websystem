<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('address');
            $table->string('phone');
            $table->string('email');
            $table->text('objective');
            $table->json('skills');
            $table->string('university');
            $table->string('degree');
            $table->string('graduation');
            $table->string('projects')->nullable();
            $table->string('workshops')->nullable();
            $table->jstring('organizations')->nullable();
            $table->string('profile_picture')->nullable()->after('user_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $table->dropColumn('profile_picture');
        });
    }
};