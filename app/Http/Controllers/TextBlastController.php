<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TextBlast;
use App\Models\TextBlastMessage;
use App\Models\User;
use App\Services\SmsService;
use App\Jobs\SendSmsJob;

class TextBlastController extends Controller
{
    public function index()
    {
        $textBlasts = TextBlast::latest()->get();
        return view('text_blasts.index', compact('textBlasts'));
    }

    public function create()
    {
        return view('text_blasts.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' =>  'required',
            'message' =>  'required',
        ]);

        $textBlast = new TextBlast;
        $textBlast->title = $request->title;
        $textBlast->message = $request->message;
        $textBlast->branch_id = env('DEFAULT_BRANCH');
        $textBlast->added_by = auth()->user()->id;
        $textBlast->save();

        if (env('SMS_TEST')) {
            $users = User::whereIn('id', [1])->get();
        } else {
            $users = User::whereHas('subscriptions', function ($query) {
                return $query->where('status', 'active');
            })->where('branch_id', env('DEFAULT_BRANCH'))->get();
        }


        foreach ($users as $user) {
            $sms = new TextBlastMessage;
            $sms->user_id = $user->id;
            $sms->text_blast_id = $textBlast->id;
            $sms->branch_id = $textBlast->branch_id;
            $sms->status = 'sent';
            $sms->save();

            SendSmsJob::dispatch($user->mobile_number, $textBlast->message);
        }

        return redirect('text-blasts')->withSuccess('Message will be processed in the background.');
    }

    public function destroy($id)
    {
        $sms   =   TextBlast::find($id);
        $sms->delete();

        return response()->json(['message' => 'deleted sms']);
    }

    public function resend($id)
    {
        $textBlast   =   TextBlast::find($id);

        if (env('SMS_TEST')) {
            $users = User::whereIn('id', [1])->get();
        } else {
            $users = User::whereHas('subscriptions', function ($query) {
                return $query->where('status', 'active');
            })->where('branch_id', env('DEFAULT_BRANCH'))->get();
        }
        foreach ($users as $user) {
            $sms = new TextBlastMessage;
            $sms->user_id = $user->id;
            $sms->text_blast_id = $textBlast->id;
            $sms->branch_id = $textBlast->branch_id;
            $sms->status = 'sent';
            $sms->save();

            SendSmsJob::dispatch($user->mobile_number, $textBlast->message);
        }


        return response()->json(['message' => 'deleted sms']);
    }
}
