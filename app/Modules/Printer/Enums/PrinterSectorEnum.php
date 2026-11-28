<?php
namespace App\Modules\Printer\Enums;

use App\Modules\Printer\Exception\InvalidPrinterSectorException;

enum PrinterSectorEnum: string
{
    case KITCHEN = 'kitchen';
    case BAR = 'bar';
    case CASHIER = 'cashier';

    public function getLabel(): string
    {
        return match($this) {
            self::KITCHEN => "Cozinha",
            self::BAR => "Bar",
            self::CASHIER => "Caixa",
            default => throw new InvalidPrinterSectorException("Setor da impressora invalido")
        };
    }
}
