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
    Schema::create('savings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('group_id')->constrained('groups')->onDelete('cascade');
        $table->string('name'); // Nama impian (misal: Beli HP Baru)
        $table->decimal('target_amount', 15, 2); // Target uang (misal: 4.200.000)
        $table->decimal('current_amount', 15, 2)->default(0); // Uang yang sudah terkumpul
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('savings');
    }
};
