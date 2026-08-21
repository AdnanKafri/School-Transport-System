<?php

namespace App\Http\Requests\User_Rqeuests;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class Update_User_Request extends FormRequest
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
        $user_id = $this->route('user');

        return [
            'name' => 'sometimes|nullable|regex:/^[\p{L}\s]+$/u|min:2|max:50',
            'email' => ['sometimes','nullable', 'min:6','max:50','email', Rule::unique('users', 'email')->ignore($user_id)->whereNull('deleted_at')],
            'password' => 'sometimes|nullable|string|min:8|confirmed',
            'role' => ['sometimes', 'nullable', Rule::exists('roles', 'name')],
            'first_phone' => ['sometimes','nullable','min:10','max:15','regex:/^([0-9\s\-\+\(\)]*)$/',Rule::unique('users', 'first_phone')->ignore($user_id)->whereNull('deleted_at')],
            'secound_phone' => ['sometimes','nullable','min:10','max:15','regex:/^([0-9\s\-\+\(\)]*)$/',Rule::unique('users', 'secound_phone')->ignore($user_id)->whereNull('deleted_at')],
            'location' => 'sometimes|nullable|string|min:5',
        ];
    }
    //===========================================================================================================================
    protected function passedValidation()
    {
        //تسجيل وقت إضافي
        Log::info('تمت عملية التحقق بنجاح في ' . now());

    }
    //===========================================================================================================================
    public function attributes(): array
    {
        return [
            'name' => 'اسم المستخدم',
            'email' => 'ايميل المستخدم',
            'password' => 'كلمة المرور',
            'role' => 'دور المستخدم',
            'first_phone' => 'الرقم الأول',
            'secound_phone' => 'الرقم الثاني',
            'location' => 'الموقع',
        ];
    }
    //===========================================================================================================================

    public function messages(): array
    {
        return [
            'regex' => 'يجب أن يحوي  :attribute على أحرف فقط',
            'name.min' => 'الحد الأدنى لطول :attribute على الأقل هو 2 حرف',
            'max' => 'الحد الأقصى لطول  :attribute هو 50 حرف',
            'email.min' => 'الحد الأدنى لطول :attribute على الأقل هو 2 حرف',
            'email' => 'يجب أن يكون :attribute عبارة عن  إيميل يحوي علامة @',
            'unique' => ':attribute  موجود سابقاً , يجب أن يكون :attribute غير مكرر',
            'string' => 'يجب أن يكون :attribute عبارة عن سلسة نصية',
            'password.min' => 'الحد الأدنى لطول :attribute على الأقل هو 8 محرف',
            'password.confirmed' => 'يجب أن تتطابق كلمتا المرور',
            'first_phone.max' => 'الحد الأقصى لطول  :attribute هو 10 حرف',
            'first_phone.min' => 'الحد الأدنى لطول :attribute على الأقل هو 10 حرف',
            'secound_phone.max' => 'الحد الأقصى لطول  :attribute هو 10 حرف',
            'secound_phone.min' => 'الحد الأدنى لطول :attribute على الأقل هو 10 حرف',
            'location.min' => 'الحد الأدنى لطول :attribute على الأقل هو 5 حرف',
            'first_phone.regex' => 'يجب أن يحوي  :attribute على أرقام فقط',
            'secound_phone.regex' => 'يجب أن يحوي  :attribute على أرقام فقط',
        ];
    }
}
