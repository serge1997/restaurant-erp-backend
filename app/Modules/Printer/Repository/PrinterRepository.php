<?php
namespace App\Modules\Printer\Repository;

use App\Foundation\Base\BaseRepository;
use App\Models\Printer;

class PrinterRepository extends BaseRepository
{
    protected array $searchableFields = ["name"];

    public function __construct(
        private readonly Printer $printer
    )
    {
        return parent::__construct();
    }

    public function eloquent(): Printer
    {
       return app(Printer::class);
    }
}
