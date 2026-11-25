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
        Schema::table('settings', function (Blueprint $table) {
            //
            $table->string('principal_name')->nullable()->after('slogan');
            $table->string('principal_position')->nullable()->after('principal_name');
            $table->string('principal_photo')->nullable()->after('principal_position'); 
            $table->text('principal_message')->nullable()->after('principal_photo');  
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            //
            $table->dropColumn('principal_name');
            $table->dropColumn('principal_position');
            $table->dropColumn('principal_photo');
            $table->dropColumn('principal_message');
        });
    }
};
