<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGroupRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Sesuaikan dengan kebutuhan Anda
    }

    public function rules()
    {
        return [
            'group_name' => 'required|string|max:255',
            'contacts' => 'array',
            'contacts.*' => 'exists:contacts,id',
        ];
    }
}