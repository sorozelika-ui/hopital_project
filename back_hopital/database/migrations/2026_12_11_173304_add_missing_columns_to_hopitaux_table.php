
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hopitaux', function (Blueprint $table) {
            $table->string('code', 10)->unique();
            $table->string('nom', 150);
            $table->text('adresse');
            $table->string('telephone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('ville', 100);
            $table->string('commune', 100)->nullable();
            $table->string('pays', 100)->default("Côte d'Ivoire");
            $table->boolean('actif')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('hopitaux', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn([
                'code',
                'nom',
                'adresse',
                'telephone',
                'email',
                'ville',
                'commune',
                'pays',
                'actif'
            ]);
        });
    }
};
