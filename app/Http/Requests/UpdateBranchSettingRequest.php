<?php

namespace App\Http\Requests;

use App\Models\Branch;
use App\Models\BranchSettings;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBranchSettingRequest extends FormRequest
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
        // Get the ID from the route
        $id = $this->route('id'); 
        
        return [
            'branch_id' => ['required', Rule::in(array_merge(['all'], Branch::pluck('id')->toArray()))],
            'key' => [
                'required',
                Rule::unique('branch_settings')->where(function ($query) use ($id) {
                    return $query->where('branch_id', $this->branch_id)
                                ->where('key', $this->key)
                                // Exclude current record
                                ->where('id', '!=', $id); 
                }),
            ],
            'value' => ['required', 'string', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ];
    }
}
