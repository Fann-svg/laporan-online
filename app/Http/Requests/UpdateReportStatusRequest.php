<?php

namespace App\Http\Requests;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                Report::STATUS_MENUNGGU,
                Report::STATUS_DIPROSES,
                Report::STATUS_SELESAI,
            ])],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
