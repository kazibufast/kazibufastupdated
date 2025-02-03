<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\CashFlow;
use App\Models\DataHistory;

class CashFlowController extends Controller
{
    public function index(Request $request)
    {
        $from = Carbon::now()->startOfMonth()->toDateString();
        $to = Carbon::now()->endOfMonth()->toDateString();
        $transactionDate = Carbon::now()->toDateString();

        if ($request->has('from') && $request->has('to')) {
            $from = Carbon::parse($request->from)->startOfDay();
            $to = Carbon::parse($request->to)->endOfDay();
        }

        if ($request->has('transaction_date')) {
            $transactionDate = Carbon::parse($request->transaction_date)->toDateString();
        }

        $beginning_balance = 0;
        $ending_balance = 0;

        if (auth()->user()->user_type == 'cashier') {
            if (CashFlow::where('created_at', '<', $transactionDate)->count() > 0) {
                $beginning_balance = CashFlow::where('created_at', '<', $transactionDate)
                    ->where('branch_id', env('DEFAULT_BRANCH'))
                    ->sum('debit_amount') - CashFlow::where('created_at', '<', $transactionDate)
                    ->where('branch_id', env('DEFAULT_BRANCH'))
                    ->sum('credit_amount');
                
                $ending_balance = $beginning_balance + (
                    CashFlow::whereDate('created_at', $transactionDate)
                        ->where('branch_id', env('DEFAULT_BRANCH'))
                        ->sum('debit_amount') - CashFlow::whereDate('created_at', $transactionDate)
                        ->where('branch_id', env('DEFAULT_BRANCH'))
                        ->sum('credit_amount')
                );
            } elseif (CashFlow::where('created_at', '>=', $transactionDate)->count() > 0) {
                $ending_balance = CashFlow::whereDate('created_at', $transactionDate)
                    ->where('branch_id', env('DEFAULT_BRANCH'))
                    ->sum('debit_amount') - CashFlow::whereDate('created_at', $transactionDate)
                    ->where('branch_id', env('DEFAULT_BRANCH'))
                    ->sum('credit_amount');
            }

            $cashflows = CashFlow::whereDate('created_at', $transactionDate)
            ->orderBy('created_at', 'asc')
            ->where('branch_id', env('DEFAULT_BRANCH'))
            ->get();
            
        } else {

            if (CashFlow::where('created_at', '<', $from)->count() > 0) {
                $beginning_balance = CashFlow::where('created_at', '<', $from)
                    ->where('branch_id', env('DEFAULT_BRANCH'))
                    ->sum('debit_amount') - CashFlow::where('created_at', '<', $from)
                    ->where('branch_id', env('DEFAULT_BRANCH'))
                    ->sum('credit_amount');
                
                $ending_balance = $beginning_balance + (
                    CashFlow::whereBetween('created_at', [$from, $to])
                        ->where('branch_id', env('DEFAULT_BRANCH'))
                        ->sum('debit_amount') - CashFlow::whereBetween('created_at', [$from, $to])
                        ->where('branch_id', env('DEFAULT_BRANCH'))
                        ->sum('credit_amount')
                );
            } elseif (CashFlow::where('created_at', '>=', $from)->count() > 0) {
                $ending_balance = CashFlow::whereBetween('created_at', [$from, $to])
                    ->where('branch_id', env('DEFAULT_BRANCH'))
                    ->sum('debit_amount') - CashFlow::whereBetween('created_at', [$from, $to])
                    ->where('branch_id', env('DEFAULT_BRANCH'))
                    ->sum('credit_amount');
            }

            $cashflows = CashFlow::whereBetween('created_at', [$from, $to])
            ->orderBy('created_at', 'asc')
            ->where('branch_id', env('DEFAULT_BRANCH'))
            ->get();
        }

        $from = Carbon::parse($request->from)->startOfDay()->format('Y-m-d');
        $to = Carbon::parse($request->to)->endOfDay()->format('Y-m-d');
            
        return view('cashflow.index', compact('from', 'to', 'cashflows', 'beginning_balance', 'ending_balance', 'transactionDate'));
    }

    public function create()
    {
        $ref_no =   strtoupper(Str::random(10));

        return view('cashflow.create', compact('ref_no'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'reference_number'  =>  'required',
            'details'           =>  'required',
            'date'              =>  'required',
            'type'              =>  'required',
            'amount'            =>  'required|min:.01',
            'payment_mode'      =>  'required'
        ]);

        $cashflow                   =   new CashFlow;
        $cashflow->transacted_by    =   \Auth::user()->id;
        $cashflow->details          =   $request->details;
        $cashflow->type             =   $request->type;
        $cashflow->reference_number =   $request->reference_number;
        $cashflow->date             =   $request->date;
        $cashflow->payment_mode     =   $request->payment_mode;
        $cashflow->branch_id        =   env('DEFAULT_BRANCH');

        if($request->type == 'in'){
            $cashflow->debit_amount =   $request->amount;
        }

        if($request->type == 'out'){
            $cashflow->credit_amount =   $request->amount;
        }

        $cashflow->save();

        $data               =   new DataHistory;
        $data->type         =   'cashflow';
        $data->description  =   'Added new transaction';
        $data->new_data     =   json_encode($cashflow);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('cashflow')->withSuccess('New transaction added successfully.');
    }

    public function edit($id)
    {
        $cashflow   =   CashFlow::find($id);
        $amount     =   0;

        if($cashflow->type == 'in'){
            $amount =   $cashflow->debit_amount;
        }

        if($cashflow->type == 'out'){
            $amount =   $cashflow->credit_amount;
        }

        return view('cashflow.edit', compact('cashflow', 'amount'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'reference_number'  =>  'required',
            'details'           =>  'required',
            'date'              =>  'required',
            'type'              =>  'required',
            'amount'            =>  'required|min:.01', 
            'payment_mode'      =>  'required'
        ]);

        $cashflow                   =   CashFlow::find($id);
        $cashflow1                  =   $cashflow;
        $cashflow->details          =   $request->details;
        $cashflow->type             =   $request->type;
        $cashflow->reference_number =   $request->reference_number;
        $cashflow->date             =   $request->date;
        $cashflow->payment_mode     =   $request->payment_mode;
        $cashflow->branch_id        =   env('DEFAULT_BRANCH');

        if($request->type == 'in'){
            $cashflow->debit_amount =   $request->amount;
        }

        if($request->type == 'out'){
            $cashflow->credit_amount =   $request->amount;
        }

        $cashflow->save();

        $data               =   new DataHistory;
        $data->type         =   'cashflow';
        $data->description  =   'Updated transaction';
        $data->new_data     =   json_encode($cashflow);
        $data->prev_data    =   json_encode($cashflow1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return redirect('cashflow')->withSuccess('Transaction updated successfully.');
    }

    public function destroy($id)
    {
        $cashflow   =   CashFlow::find($id);
        $cashflow1  =   $cashflow;
        $cashflow->delete();

        $data               =   new DataHistory;
        $data->type         =   'cashflow';
        $data->description  =   'Deleted cashflow ' . $cashflow1->reference_number;
        $data->prev_data    =   json_encode($cashflow1);
        $data->user_id      =   \Auth::user()->id;
        $data->branch_id    =   env('DEFAULT_BRANCH');
        $data->save();

        return response()->json(['message' => 'deleted cashflow']);
    }

    public function view($id)
    {
        $cashflow   =   CashFlow::find($id);
        return view('cashflow.view', compact('cashflow'));
    }
}
