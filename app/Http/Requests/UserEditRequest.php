<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserEditRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|min:3|max:10|alpha',
            'apellido'=> 'required|alpha',
            'numero_identificacion'=> ['required', 'digits:10', 'numeric','unique:users,numero_identificacion,'. request()->route('user')->id],
            'tipo_identificacion'=> 'required',
            'direccion'=> 'required',
            'telefono'=> 'required|numeric|digits:10',        
            'email' => [
                'required', 'unique:users,email,' . request()->route('user')->id
            ],
            'password' => 'sometimes'
        ];
    }
}
