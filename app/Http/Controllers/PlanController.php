<?php

namespace App\Http\Controllers;

use App\Mail\SendPlanApplicationMail;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\DataHistory;
use Illuminate\Contracts\Support\ValidatedData;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    public function index()
    {
        $plans  =   Plan::where('branch_id', env('DEFAULT_BRANCH'))->get();

        return view('plans.index', compact('plans'));
    }

    public function create()
    {
        return view('plans.create');
    }
    
    public function store(Request $request)
    {
        $branchId = env('DEFAULT_BRANCH');

        $this->validate($request, [
            'name' => [
                'required',
                Rule::unique('plans')->where(function ($query) use ($branchId) {
                    return $query->where('branch_id', $branchId);
                }),
            ],
            'description' => 'required|string|max:255',
            // Only accept numeric and dot
            'price' => ['required', 'regex:/^\d+(\.\d{1,2})?$/'],
        ]);

         try {
            DB::beginTransaction();

            $plan = new Plan;
            $plan->name = $request->name;
            $plan->description = $request->description;
            $plan->price = $request->price;
            $plan->added_by = auth()->id();
            $plan->branch_id = $branchId;
            $plan->save();

            $data = new DataHistory;
            $data->type = 'plan';
            $data->description = 'Added new plan ' . $plan->name;
            $data->new_data = json_encode($plan);
            $data->user_id = auth()->id();
            $data->branch_id = $branchId;
            $data->save();

            DB::commit();

            return redirect('plans')->withSuccess('New plan added successfully.');

        } catch (\Exception $e) {

            DB::rollBack();
            return back()->withErrors('Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $plan   =   Plan::find($id);

        return view('plans.edit', compact('plan'));
    }

    public function update(Request $request, $id)
    {
        $branchId = env('DEFAULT_BRANCH');

        $this->validate($request, [
            'name' => [
                'required',
                Rule::unique('plans')->where(function ($query) use ($branchId, $id) {
                    return $query->where('branch_id', $branchId)->where('id', '!=', $id);
                }),
            ],
            'description' => 'required',
            'price' => ['required', 'regex:/^\d+(\.\d{1,2})?$/'],
        ]);

        try {
            DB::beginTransaction();

            $plan = Plan::findOrFail($id);
            // For comparison logging
            $originalPlan = clone $plan; 

            $plan->name = $request->name;
            $plan->description = $request->description;
            $plan->price = $request->price;
            $plan->save();

            $data = new DataHistory;
            $data->type = 'plan';
            $data->description = 'Updated plan ' . $plan->name;
            $data->prev_data = json_encode($originalPlan);
            $data->new_data = json_encode($plan);
            $data->user_id = auth()->id();
            $data->branch_id = $branchId;
            $data->save();

            DB::commit();

            return redirect('plans')->withSuccess('Plan updated successfully.');
        } catch (\Exception $e) {

            DB::rollBack();
            return back()->withErrors('Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        $plan   =   Plan::find($id);
        $plan1  =   $plan;
        $plan->delete();

        $data               =   new DataHistory;
        $data->type         =   'plan';
        $data->description  =   'Deleted plan ' . $plan1->name;
        $data->prev_data    =   json_encode($plan1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return response()->json(['message' => 'deleted plan']);
    }

    public function activate($id)
    {
        DB::commit();
        try {
            $plan   =   Plan::find($id);
            $plan1  =   $plan;
            $plan->status = '1';
            $plan->save();

            $data               =   new DataHistory;
            $data->type         =   'plan';
            $data->description  =   'Activated plan ' . $plan1->name;
            $data->prev_data    =   json_encode($plan1);
            $data->user_id      =   \Auth::user()->id;
            $data->branch_id    =   env('DEFAULT_BRANCH');
            $data->save();

            return response()->json(['message' => 'Activated plan']);
        } catch (\Exception $exception) {
            DB::rollBack();

            throw new \Exception($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function deactivate($id)
    {
        DB::commit();
        try {
            $plan   =   Plan::find($id);
            $plan1  =   $plan;
            $plan->status = '0';
            $plan->save();

            $data               =   new DataHistory;
            $data->type         =   'plan';
            $data->description  =   'Deactivated plan ' . $plan1->name;
            $data->prev_data    =   json_encode($plan1);
            $data->user_id      =   \Auth::user()->id;
            $data->branch_id    =   env('DEFAULT_BRANCH');
            $data->save();

            return response()->json(['message' => 'Deactivated plan']);
        } catch (\Exception $exception) {
            DB::rollBack();

            throw new \Exception($exception->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    function submitPlanApplication(Request $request) 
    {
        info('applied');
        // Validate input
        $validatedData = $request->validate([
            'complete_name' => 'required|string|max:255',
            'email' => 'nullable|string|max:255',
            'purok' => 'nullable|string|max:255',
            'barangay' => 'nullable|string|max:255',
            'town' => 'nullable|string|max:255',
            'mobile_number' => 'required|string|max:15',
            'plan' => 'required|string',
            'terms' => 'required|accepted',
        ]);

        // Send email to specific address
        Mail::to('kazibufast@gmail.com')->send(new SendPlanApplicationMail($validatedData));

        info('success');
        // Return response
        return back()->with('success', 'Your plan application has been successfully submitted.Thank you for providing your details. We will review your application and get back to you shortly.');
    }
}
