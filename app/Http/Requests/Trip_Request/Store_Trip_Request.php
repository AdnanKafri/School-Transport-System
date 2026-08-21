<?php

namespace App\Http\Requests\Trip_Request;

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Models\Bus;

class Store_Trip_Request extends FormRequest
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
            'name' => 'required|string|in:delivery,school',
            'type' => 'required|string|in:go,back',
            'path_id' => 'required|integer|exists:paths,id',
            'bus_id' => 'required|integer|exists:buses,id',
            'start_date' => 'sometimes|nullable|date_format:H:i',
            'end_date' => 'sometimes|nullable|date_format:H:i',
            'level' => 'required|string|in:primary,mid,secoundary',
            'students' => 'required|array|min:1',
            'students.*' => 'required|integer|distinct|exists:students,id',
            'supervisors' => 'required|array|min:1',
            'supervisors.*' => 'required|integer|distinct|exists:users,id',
            'drivers' => 'required|array|min:1',
            'drivers.*' => 'required|integer|distinct|exists:drivers,id',
        ];
    }

    protected function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $start = $this->input('start_date');
            $end = $this->input('end_date');

            if ($start && $end && $end <= $start) {
                $validator->errors()->add('end_date', 'The trip end time must be after the start time.');
            }

            $bus = Bus::find($this->input('bus_id'));
            $students = array_unique(array_filter((array) $this->input('students')));
            if ($bus && count($students) > $bus->number_of_seats) {
                $validator->errors()->add('students', 'The selected students exceed the bus capacity.');
            }
        });
    }
    // //===========================================================================================================================
    protected function passedValidation()
    {
        //تسجيل وقت إضافي
        Log::info('تمت عملية التحقق بنجاح في ' . now());

    }
    //===========================================================================================================================
    public function attributes(): array
    {
        return [
            'name' => 'اسم الرحلة',
            'type' => 'نوع الرحلة',
            'path_id' => 'اسم المسار',
            'bus_id' => 'اسم الباص',
            'status'=> 'حالة الرحلة',
            'student' => 'اسم الطالب',
            'supervisor' => 'اسم المشرفة',
            'driver' => 'اسم السائق',
            'level' => 'اسم المرحلة',
        ];
    }
    //===========================================================================================================================

    public function messages(): array
    {
        return [
            'required' => ' :attribute مطلوب',
            'name.in' => 'يأخذ الحقل :attribute فقط القيم إما ( delivery أو school )',
            'type.in' => 'يأخذ الحقل :attribute فقط القيم إما ( go أو back )',
            'integer' => 'يجب أن يكون الحقل :attribute من نمط int',
            'path_id.exists' => ':attribute غير موجود , يجب أن يكون :attribute موجود ضمن المسارات المخزنة سابقا',
            'bus_id.exists' => ':attribute غير موجود , يجب أن يكون :attribute موجود ضمن الباصات المخزنة سابقا',
            'boolean' => ' يجب أن تكون :attribute  قيمتها إما 1 أو 0',
            'array' => 'يجب أن يكون :attribute من نمط مصفوفة',
            'trip.exists' => 'يجب أن يكون :attribute موجودا مسبقا',
            'buses.*.id.exists' => 'يجب أن يكون :attribute موجودا مسبقا',
            'students.*.id.exists' => 'يجب أن يكون :attribute موجودا مسبقا',
            'supervisors.*.id.exists' => 'يجب أن يكون :attribute موجودا مسبقا',
            'drivers.*.id.exists' => 'يجب أن يكون :attribute موجودا مسبقا',
            'level.in' => 'يأخذ الحقل :attribute فقط القيم إما ( primary أو mid أو secoundary)',
        ];
    }
}
