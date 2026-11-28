<?php

namespace App\Http\Requests\Printer;

use App\Modules\Printer\Enums\PrinterConnectionTypeEnum;
use App\Modules\Printer\Enums\PrinterSectorEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PrinterCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name"              => "required|string|max:60",
            "sector"            => ["required", Rule::in(array_column(PrinterSectorEnum::cases(), 'value'))],
            "connection_type"   => ["required", Rule::in(array_column(PrinterConnectionTypeEnum::cases(), 'value'))],
            "ip_address"        => "nullable|ip|required_if:connection_type," . PrinterConnectionTypeEnum::NETWORK->value,
            "port"              => "nullable|integer|required_if:connection_type," . PrinterConnectionTypeEnum::NETWORK->value,
            "os_printer_name"   => "nullable|string|max:100|required_if:connection_type," . PrinterConnectionTypeEnum::USB->value,
            "is_active"         => "required|boolean"
        ];
    }
}
