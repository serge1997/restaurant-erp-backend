<?php
namespace App\Modules\Printer\Exception;

use Throwable;

class PrinterException extends \Exception
{
    public function __construct(string $message = "", int $code = 0, Throwable|null $previous = null)
    {
        return parent::__construct($message, $code, $previous);
    }
}