<?php
namespace App\Modules\Printer\UseCases;

use App\Http\Requests\Printer\PrinterCreateRequest;
use App\Modules\Printer\Repository\PrinterRepository;

final class PrinterCreateUseCase
{
    public function __construct(
        private readonly PrinterRepository $printerRepository
    ){}

    public function execute(PrinterCreateRequest $request)
    {
        $this->printerRepository->save($request->validated());
    }
}
