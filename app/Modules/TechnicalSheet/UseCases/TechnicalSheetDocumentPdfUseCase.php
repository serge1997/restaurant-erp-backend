<?php
namespace App\Modules\TechnicalSheet\UseCases;

use App\Models\MenuItem;
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Facades\Pdf;

final class TechnicalSheetDocumentPdfUseCase
{
    public function execute(MenuItem $menuItem)
    {
        $menuItem->authorizeRestaurantOwnership();
        $menuItem->load(['technicalSheet.product.category', 'category', 'restaurant']);

        $items = $menuItem->technicalSheet->map(function ($sheet) {
            return [
                'sheet'   => $sheet,
                'cost'    => $sheet->computeCost(),
            ];
        });
        $totalCost = $items->sum('cost');
        $marge = $menuItem->price > 0 ? round((1 - $totalCost / $menuItem->price) * 100) : 0;

        return Pdf::view("pdf.technicalSheet.technical-sheet", [
            'menuItem'      => $menuItem,
            'restaurant'    => $menuItem->restaurant,
            'items'         => $items,
            'totalCost'     => $totalCost,
            'marge'         => $marge,
        ])->withBrowsershot(function (Browsershot $browsershot){
            $browsershot->setChromePath("/usr/bin/chromium")
                ->noSandbox()
                ->addChromiumArguments([
                    'disable-dev-shm-usage',
                    'disable-gpu',
                    'no-zygote',
                ]);

        })
            ->name("ficha-tecnica-{$menuItem->code}.pdf")
                ->download();
    }
}
