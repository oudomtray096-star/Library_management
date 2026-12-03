
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create borrowings table.
     */
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $table) {

        $table->id();
        $table->foreignId('book_id')->constrained()->onDelete('cascade');
        $table->foreignId('member_id')->constrained()->onDelete('cascade');
        $table->date('borrowed_at');
        $table->date('due_date');
        $table->date('returned_at')->nullable();
        $table->timestamps();

        });
    }

    /**
     * Delete borrowings table.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
