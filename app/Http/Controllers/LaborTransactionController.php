<?php

namespace App\Http\Controllers;

use App\Labor;
use App\LaborTransaction;
use App\Utils\TransactionUtil;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LaborTransactionController extends Controller
{
    public function __construct(public TransactionUtil $transactionUtil){}

    /**
     * Display a listing of the resource.
     * 
     */
    public function index()
    {
        if (request()->ajax()) {
            return DataTables::eloquent(LaborTransaction::query()->with('labor:id,name'))
                ->addIndexColumn()
                ->filter(function($q) {
                    if(!empty(request()->get('labor_id'))) {
                        $q->where('labor_id', request()->get('labor_id'));
                    }
                    if (! empty(request()->start_date) && ! empty(request()->end_date)) {
                        $start = request()->start_date;
                        $end = request()->end_date;
                        $q->whereDate('created_at', '>=', $start)->whereDate('created_at', '<=', $end);
                    }
                }, true)
                ->editColumn('created_at', fn ($transaction) => $this->transactionUtil->format_date($transaction->created_at, true))
                ->editColumn('amount', '<span class="final-total" data-orig-value="{{ $amount }}">@format_currency($amount)</span>')
                // ->addColumn(
                //     'action',
                //     '
                //         <button data-href="{{action(\'App\Http\Controllers\LaborTransactionController@edit\', [$id])}}" class="btn btn-xs btn-primary edit_labor_transaction_button"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                //     '
                // )
                ->rawColumns(['amount'])
                ->toJson();
        }

        $labors = Labor::query()->pluck('name', 'id')->toArray();

        return view('labors.transaction.index', compact('labors'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\LaborTransaction  $laborTransaction
     * @return \Illuminate\Http\Response
     */
    public function show(LaborTransaction $laborTransaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\LaborTransaction  $laborTransaction
     */
    public function edit(LaborTransaction $laborTransaction)
    {
        return view('labors.transaction.form', compact('laborTransaction'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\LaborTransaction  $laborTransaction
     */
    public function update(Request $request, LaborTransaction $laborTransaction)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric',
            'status' => 'required|in:1,0',
        ]);

        $laborTransaction->update($validated);

        return response()->json([
            'success' => true,
            'msg' => __('lang_v1.transaction_updated'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\LaborTransaction  $laborTransaction
     * @return \Illuminate\Http\Response
     */
    public function destroy(LaborTransaction $laborTransaction)
    {
        //
    }
}
