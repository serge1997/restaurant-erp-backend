<?php
namespace App\Modules\Printer\UseCases;

use App\Modules\Printer\Exception\PrinterNotFoundException;
use App\Modules\Printer\Repository\PrinterRepository;

final class PrinterDeleteUseCase
{
    public function __construct(
        private readonly PrinterRepository $printerRepository
    ){}

    public function execute(int $id)
    {
        $printer = $this->printerRepository->find($id);
        if (!$printer) {
            throw new PrinterNotFoundException;
        }
        $this->printerRepository->delete($printer);
    }
}
