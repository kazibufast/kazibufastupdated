<?php

namespace App\Http\Requests;

use App\Models\Branch;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBranchSettingRequest extends FormRequest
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
            'branch_id' => [
                'required',
                 // Allow 'all' or existing branch IDs
                Rule::in(array_merge(['all'], Branch::pluck('id')->toArray())),
                function ($attribute, $value, $fail) {
                    // Check if branch_id is 'all' or if it's an actual existing branch ID
                    if ($value !== 'all' && !Branch::find($value)) {
                        $fail('The selected branch is invalid.');
                    }
                },
            ],
            'key' => [
                'required',
                Rule::unique('branch_settings')->where(function ($query) {
                    return $query->where('branch_id', request('branch_id'));
                }),
            ],
            'value' => ['required', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ];
        
    }
}
