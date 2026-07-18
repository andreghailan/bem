<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LpjReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin', 'kementerian', 'departemen']);
    }

    public function rules(): array
    {
        return [
            'judul' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:5000',
            'file_lpj' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:10240',
        ];
    }
}
