<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bunnies', function (Blueprint $table) {
            if (!Schema::hasColumn('bunnies', 'name')) {
                $table->string('name')->nullable()->after('id');
            }

            if (!Schema::hasColumn('bunnies', 'color')) {
                $table->string('color')->nullable()->after('name');
            }

            if (!Schema::hasColumn('bunnies', 'age')) {
                $table->unsignedInteger('age')->nullable()->after('color');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bunnies', function (Blueprint $table) {
            $columns = array_filter(['name', 'color', 'age'], fn ($col) => Schema::hasColumn('bunnies', $col));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
