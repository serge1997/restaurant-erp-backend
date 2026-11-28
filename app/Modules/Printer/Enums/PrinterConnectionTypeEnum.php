<?php
namespace App\Modules\Printer\Enums;

use App\Modules\Printer\Exception\InvalidPrinterConnectionTypeException;

enum PrinterConnectionTypeEnum: string
{
    case USB = 'usb';
    case NETWORK = 'network';

    public function isUsb(): bool
    {
        return $this == self::USB;
    }

    public function isNetwork(): bool
    {
        return $this == self::NETWORK;
    }

    public function getLabel(): string
    {
        return match($this) {
            self::USB => "Usb",
            self::NETWORK => "Rede",
            default => throw new InvalidPrinterConnectionTypeException("Tipo de conexao da impressao invalida")
        };
    }
}