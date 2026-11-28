<?php

namespace App\Models;

use App\Foundation\Base\BaseModel;
use App\Modules\Printer\Enums\PrinterConnectionTypeEnum;
use App\Modules\Printer\Enums\PrinterSectorEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Printer extends BaseModel
{

    protected $fillable = [
        "name",
        "sector",
        "connection_type",
        "ip_address",
        "port",
        "os_printer_name",
        "restaurant_id",
        "is_active"
    ];

    protected $casts = [
        "sector"            => PrinterSectorEnum::class,
        "connection_type"   => PrinterConnectionTypeEnum::class,
        "is_active"         => "boolean"
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
}
