<?php
namespace App\Modules\Printer\Exception;

use Throwable;

class PrinterNotFoundException extends PrinterException
{
    public function __construct(string $message = "Impressora nao encontrada", int $code = 404, ?Throwable $previous = null)
    {
        return parent::__construct($message, $code, $previous);
    }
}
