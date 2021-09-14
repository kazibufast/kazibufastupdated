<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SystemSetting;
use App\Models\DataHistory;

class SystemSettingController extends Controller
{
    public function index()
    {
        $setting    =   SystemSetting::find(1);
        return view('system_setting.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'due_date_notification' => 'required'
        ]);

        $setting                        =   SystemSetting::find(1);
        $setting1                       =   $setting;
        $setting->due_date_notification =   $request->due_date_notification;
        $setting->save();

        $data               =   new DataHistory;
        $data->type         =   'system-setting';
        $data->description  =   'Update system setting.';
        $data->new_data     =   json_encode($setting);
        $data->prev_data    =   json_encode($setting1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();
        
        return redirect('system-settings')->withSuccess('System settings update successfully.');
    }
}
