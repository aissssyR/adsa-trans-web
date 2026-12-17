<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedBigInteger('price');
            $t->string('unit'); // orang | hari
            $t->unsignedSmallInteger('units')->nullable(); // jumlah unit armada (opsional)
            $t->string('photo')->nullable();
            $t->timestamps();
        });

        foreach (config('adsa.packages') as $p) {
            DB::table('packages')->insert(array_merge($p, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
