<?php

use App\Models\Restaurant;
use App\Modules\Printer\Enums\PrinterConnectionTypeEnum;
use App\Modules\Printer\Enums\PrinterSectorEnum;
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
        Schema::create('printers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 60);
            $table->enum('sector', array_column(PrinterSectorEnum::cases(), 'value'));
            $table->enum('connection_type', array_column(PrinterConnectionTypeEnum::cases(), 'value'));
            $table->string('ip_address', 45)->nullable();
            $table->unsignedInteger('port')->nullable();
            $table->string('os_printer_name', 100)->nullable();
            $table->foreignIdFor(Restaurant::class, 'restaurant_id')->constrained();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('printers');
    }
};
