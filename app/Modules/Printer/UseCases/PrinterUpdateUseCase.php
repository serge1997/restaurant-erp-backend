<?php
namespace App\Modules\Printer\UseCases;

use App\Http\Requests\Printer\PrinterUpdateRequest;
use App\Modules\Printer\Exception\PrinterNotFoundException;
use App\Modules\Printer\Repository\PrinterRepository;

final class PrinterUpdateUseCase
{
    public function __construct(
        private readonly PrinterRepository $printerRepository
    ){}

    public function execute(PrinterUpdateRequest $request)
    {
        $payload = $request->validated();
        $printer = $this->printerRepository->find($request->id);
        if (!$printer) {
            throw new PrinterNotFoundException;
        }
        $this->printerRepository->update($printer, $payload);
    }
}
