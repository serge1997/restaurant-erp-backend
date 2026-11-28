<?php
namespace App\Modules\Printer\Exception;

use Throwable;

class InvalidPrinterConnectionTypeException extends PrinterException
{
    public function __construct(string $message = "", int $code = 0, ?Throwable $previous = null)
    {
        return parent::__construct($message, $code, $previous);
    }
}