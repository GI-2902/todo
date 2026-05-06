<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TodoRequest extends FormRequest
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
            'todo' => ['required', 'string', 'max:20']
        ];
    }

    public function messages()
    {
        return [
            'todo.required' => 'Todoを入力して下さい',
            'todo.string' => 'Todoを文字列で入力して下さい',
            'todo.max' => '20文字以下で入力して下さい',
        ];
    }
}
