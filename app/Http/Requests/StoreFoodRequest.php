<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFoodRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool{return true;}
//    public function rules(): array{
//        return ['foodName'=>'required|string|max:5','price'=>'required|string|max:10','Quantity'=>['nullable',Rule::in(['unavailable','available'])]];
//    }



    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ['foodName'=>['required','string','max:50'],
            'price'=>['required','numeric','min:1'],
            'description'=>['required','string'],
        ];

    }
}
