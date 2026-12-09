<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MuridStoreRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
             'nis'=>'required',
             'nama'=>'required',
             'rombel_id'=>'required|exists:rombels,id',
             'rayon_id'=>'required|exists:rayons,id',
             'alamat'=>'required',
             'no_telp'=>'required|numeric',
             'jk'=>'required',
        ];
    }
}
