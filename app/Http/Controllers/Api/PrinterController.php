<?php

namespace App\Http\Controllers\Api;

use App\Foundation\Base\BaseApiController;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\Printer\PrinterCreateRequest;
use App\Http\Requests\Printer\PrinterUpdateRequest;
use App\Models\Printer;
use App\Modules\Printer\UseCases\PrinterCreateUseCase;
use App\Modules\Printer\UseCases\PrinterDeleteUseCase;
use App\Modules\Printer\UseCases\PrinterListUseCase;
use App\Modules\Printer\UseCases\PrinterUpdateUseCase;

class PrinterController extends BaseApiController
{

    public function index(PaginateRequest $paginate)
    {
        /**  @var \App\Modules\Printer\UseCases\PrinterListUseCase $useCse  */
        $useCase = $this->container->get(PrinterListUseCase::class);
        $result = $useCase->execute($paginate);
        return $this->apiResponse("list of printers", $result);
    }

    public function show(Printer $printer)
    {
        /**  @var \App\Modules\Printer\UseCases\PrinterListUseCase $useCse  */
        $useCase = $this->container->get(PrinterListUseCase::class);
        $result = $useCase->listById($printer);
        return $this->apiResponse("showing a printer", $result);
    }

    public function store(PrinterCreateRequest $request)
    {
        /**  @var \App\Modules\Printer\UseCases\PrinterCreateUseCase $useCse  */
        $useCase = $this->container->get(PrinterCreateUseCase::class);
        $useCase->execute($request);
        return $this->apiResponse(message: "impressora criada com successo", status: 201);
    }

    public function update(PrinterUpdateRequest $request)
    {
        /**  @var \App\Modules\Printer\UseCases\PrinterUpdateUseCase $useCse  */
        $useCase = $this->container->get(PrinterUpdateUseCase::class);
        $useCase->execute($request);
        return $this->apiResponse(message: "impressora alterada com successo", status: 200);
    }

    public function delete(int $id)
    {
        /**  @var \App\Modules\Printer\UseCases\PrinterDeleteUseCase $useCse  */
        $useCase = $this->container->get(PrinterDeleteUseCase::class);
        $useCase->execute($id);
        return $this->apiResponse(message: "impressora removida com successo", status: 200);
    }

}
