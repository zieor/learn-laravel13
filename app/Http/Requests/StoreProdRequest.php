<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProdRequest extends FormRequest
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
            'name'=>'required|max:16|min:1|unique:prods,name',
            'description'=>'nullable|max:5000',
            'quantity'=>'required|integer|min:0',
            'price'=>'required|decimal:2|min:0.01',
            'email'=>'required|email|max:255',
            'category_id'=>'required|exists:categories,id'
        ];
    }

    public function messages(): array{
        return [
            'name.required'=>'Поле наименования обязательно для заполнения',
          '*.required'=>'Поле обязательно для заполнения',
          '*.decimal'=>'Поле должно быть с двумя числами после запятой',
            'price.min'=>"Цена не может быть нулевой"
        ];
    }



}
