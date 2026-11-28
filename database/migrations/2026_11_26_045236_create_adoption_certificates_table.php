
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adoption_application_id')->unique()
                ->constrained()->cascadeOnDelete();
            $table->string('certificate_code')->unique();
            $table->date('issued_at');
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_certificates');
    }
};
