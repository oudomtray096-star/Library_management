
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the books table.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {

            $table->id();
        $table->string('isbn')->unique();
        $table->string('title');
        $table->string('author');
        $table->string('category');
        $table->unsignedSmallInteger('year');
        $table->unsignedInteger('copies')->default(0);
        $table->string('shelf')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * Deletes the books table.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
