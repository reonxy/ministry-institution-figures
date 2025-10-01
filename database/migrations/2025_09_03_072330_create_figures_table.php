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
        Schema::create('figures', function (Blueprint $table) {
            $table->string('figure_code', 50)->primary();
            $table->string('name');
            $table->string('minis_inst_code', 50);
            $table->foreign('minis_inst_code')->references('minis_inst_code')->on('ministry_institutions')->onUpdate('cascade')->onDelete('cascade');
            $table->string('position', 200);
            $table->string('affiliation_name',200)->nullable();
            $table->enum('path', ['Partai Politik', 'Independen', 'Polri', 'TNI', 'Organisasi Masyarakat'])->nullable();
            $table->foreignId('faction_id')->nullable()->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();

            $table->unique([
                'name',
                'minis_inst_code',
                'position',
                'path',
                'affiliation_name',
                'faction_id',
                'category_id'
            ], 'unique_figure_combination');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('figures');
    }
};
