<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\DataHistory;
use Carbon\Carbon;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements  =   Announcement::orderBy('created_date', 'desc')->where('branch_id', env('DEFAULT_BRANCH'))->get();
        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'content'       =>  'required',
            'start_date'    =>  'required',
            'start_time'    =>  'required',
            'end_date'      =>  'required',
            'end_time'      =>  'required'
        ]); 

        if(Announcement::where('status', 'active')->where('branch_id', env('DEFAULT_BRANCH'))->count() > 0){
            return redirect('announcements/create')->withError('There is still an active announcement.');
        }

        $start_date =   Carbon::parse($request->start_date . ' ' . $request->start_time)->toDateTimeString();
        $end_date   =   Carbon::parse($request->end_date . ' ' . $request->end_time)->toDateTimeString();

        $announcement                   =   new Announcement;
        $announcement->type             =   'announcement';
        $announcement->content          =   $request->content;
        $announcement->status           =   'active';
        $announcement->user_id          =   \Auth::user()->id;
        $announcement->created_date     =   $start_date;
        $announcement->ended_date       =   $end_date;
        $announcement->branch_id        =   env('DEFAULT_BRANCH');
        $announcement->save();

        $data               =   new DataHistory;
        $data->type         =   'announcement';
        $data->description  =   'Added new announcement';
        $data->new_data     =   json_encode($announcement);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('announcements')->withSuccess('New announcement created succesfully.');
    }

    public function edit($id)
    {
        $announcement   =   Announcement::find($id);
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'content'       =>  'required',
            'start_date'    =>  'required',
            'start_time'    =>  'required',
            'end_date'      =>  'required',
            'end_time'      =>  'required'
        ]); 

        $start_date =   Carbon::parse($request->start_date . ' ' . $request->start_time)->toDateTimeString();
        $end_date   =   Carbon::parse($request->end_date . ' ' . $request->end_time)->toDateTimeString();

        $announcement                   =   Announcement::find($id);
        $announcement1                  =   $announcement;
        $announcement->content          =   $request->content;
        $announcement->created_date     =   $start_date;
        $announcement->ended_date       =   $end_date;
        $announcement->branch_id        =   env('DEFAULT_BRANCH');
        $announcement->save();

        $data               =   new DataHistory;
        $data->type         =   'announcement';
        $data->description  =   'Updated announcement';
        $data->new_data     =   json_encode($announcement);
        $data->prev_data    =   json_encode($announcement1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('announcements')->withSuccess('Announcement updated succesfully.');
    }

    public function destroy($id)
    {
        $announcement   =   Announcement::find($id);
        $announcement1  =   $announcement;
        $announcement->delete();

        $data               =   new DataHistory;
        $data->type         =   'announcement';
        $data->description  =   'Deleted announcement.';
        $data->prev_data    =   json_encode($announcement1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return response()->json(['message' => 'deleted announcement']);
    }

    public function endAnnouncement($id)
    {
        $announcement               =   Announcement::find($id);
        $announcement1              =   $announcement;
        $announcement->status       =   'ended';
        $announcement->ended_date   =   Carbon::now()->toDateTimeString();
        $announcement->save();

        $data               =   new DataHistory;
        $data->type         =   'announcement';
        $data->description  =   'Ended announcement.';
        $data->new_data     =   json_encode($announcement);
        $data->prev_data    =   json_encode($announcement1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return response()->json(['message' => 'ended announcement']);
    }

}
