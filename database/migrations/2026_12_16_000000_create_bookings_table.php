<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('name');
            $t->string('phone');
            $t->string('package');
            $t->string('unit');
            $t->date('travel_date');
            $t->unsignedInteger('qty');
            $t->unsignedBigInteger('price');
            $t->unsignedBigInteger('paid')->default(0);
            $t->string('status')->default('baru');
            $t->text('notes')->nullable();
            $t->boolean('synced')->default(false);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('bookings'); }
};
