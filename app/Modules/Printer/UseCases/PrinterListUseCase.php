<?php
namespace App\Modules\Printer\UseCases;

use App\Http\Requests\PaginateRequest;
use App\Http\Resources\Printer\PrinterResource;
use App\Models\Printer;
use App\Modules\Printer\Repository\PrinterRepository;

final class PrinterListUseCase
{
    public function __construct(
        private readonly PrinterRepository $printerRepository
    ){}

    public function execute(PaginateRequest $paginate)
    {
        return PrinterResource::collection(
            $this->printerRepository->findAll($paginate)
        );
    }

    public function listById(Printer $printer)
    {
        return new PrinterResource($printer);
    }
}
