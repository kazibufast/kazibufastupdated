<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBranchSettingRequest;
use App\Http\Requests\UpdateBranchSettingRequest;
use App\Models\Branch;
use App\Models\BranchSettings;
use Illuminate\Http\Request;

class BranchSettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $selectedBranch = $request->branch ?? 'all';

        $branchSettings = BranchSettings::when($selectedBranch !== 'all', function ($query) use ($selectedBranch) {
                $query->where('branch_id', $selectedBranch);
            })
            ->orderBy('branch_id', 'desc')
            ->get();

        //Get all branches for filtering
        $branches = Branch::latest()->get();
        
        return view('branch_settings.index', [
            'branchSettings' => $branchSettings,
            'selectedBranch' => $selectedBranch,
            'branches' => $branches,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $branches = Branch::orderBy('name', 'asc')->get();

        return view('branch_settings.create', [
            'branches' => $branches,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBranchSettingRequest $request)
    {
        $data = $request->validated();

        if ($data['branch_id'] === 'all') {
            $branches = Branch::all(); 
            
            foreach ($branches as $branch) {
                BranchSettings::updateOrCreate(
                    ['branch_id' => $branch->id, 'key' => $data['key']],
                    ['value' => $data['value']]
                );
            }
            
        } else {
            BranchSettings::updateOrCreate(
                ['branch_id' => $data['branch_id'], 'key' => $data['key']],
                ['value' => $data['value']]
            );
        }

        return redirect()->back()->with('success', 'Branch setting saved successfully.');
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BranchSettings  $branchSettings
     * @return \Illuminate\Http\Response
     */
    public function show(BranchSettings $branchSettings)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BranchSettings  $branchSettings
     * @return \Illuminate\Http\Response
     */
    public function edit(BranchSettings $id)
    {
        if ($id) {
            $branches = Branch::orderBy('name', 'asc')->get();
    
            return view('branch_settings.edit', [
                'branches' => $branches,
                'branchSetting' => $id, 
            ]);
        }

        abort(404, 'Branch setting not found!');
    }
    

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BranchSettings  $branchSettings
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBranchSettingRequest $request, $id)
    {
        $data = $request->validated();

        // Find the branch setting record by ID
        $branchSetting = BranchSettings::findOrFail($id);

        if ($data['branch_id'] === 'all') {
            // If 'all' is selected, update all existing records with the same 'key'
            $branches = Branch::pluck('id'); // Get all branch IDs

            foreach ($branches as $branchId) {
                // Update the existing record for each branch
                BranchSettings::where('branch_id', $branchId)
                    ->where('key', $data['key']) // Ensure we're updating the correct key
                    ->update([
                        'key' => $data['key'],
                        'value' => $data['value'],
                        'remarks' => $data['remarks'], // If you also want to update the remarks
                    ]);
            }

        } else {
            // Otherwise, update the specific branch setting
            $branchSetting->update([
                'branch_id' => $data['branch_id'],
                'key' => $data['key'],
                'value' => $data['value'],
                'remarks' => $data['remarks'],
            ]);
        }

        return redirect()->back()->with('success', 'Branch setting updated successfully.');
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BranchSettings  $branchSettings
     * @return \Illuminate\Http\Response
     */
    public function destroy(BranchSettings $branchSettings)
    {
        //
    }
}
