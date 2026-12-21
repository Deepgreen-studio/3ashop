<?php

namespace App\Http\Controllers;

use App\Labor;
use App\Utils\TransactionUtil;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LaborController extends Controller
{
    /**
     * Constructor
     *
     * @param  TransactionUtil  $transactionUtil
     * @return void
     */
    public function __construct(public TransactionUtil $transactionUtil)
    {

    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            return DataTables::eloquent(Labor::query()->withSum('transactions', 'amount'))
                ->addIndexColumn()
                ->editColumn('created_at', fn ($labor) => $this->transactionUtil->format_date($labor->created_at, true))
                ->editColumn('total_amount', '<span class="final-total" data-orig-value="{{ $total_amount }}">@format_currency($total_amount)</span>')
                ->editColumn('paid_amount', '<span class="final-total" data-orig-value="{{ $paid_amount }}">@format_currency($paid_amount)</span>')
                ->editColumn('due_amount', '<span class="final-total" data-orig-value="{{ $due_amount }}">@format_currency($due_amount)</span>')
                ->addColumn(
                    'action',
                    '
                        <button data-href="{{action(\'App\Http\Controllers\LaborController@edit\', [$id])}}" class="btn btn-xs btn-primary edit_labor_button"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        <button data-href="{{action(\'App\Http\Controllers\LaborController@destroy\', [$id])}}" class="btn btn-xs btn-primary delete_labor_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                    '
                )
                ->rawColumns(['action', 'due_amount', 'paid_amount', 'total_amount'])
                ->toJson();
        }

        return view('labors.labor.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('labors.labor.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:255',
            'status' => 'required|in:1,0',
        ]);

        Labor::create($validated);

        return response()->json([
            'success' => true,
            'msg' => __('contact.added_success'),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Labor  $labor
     * @return \Illuminate\Http\Response
     */
    public function show(Labor $labor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Labor  $labor
     */
    public function edit(Labor $labor)
    {
        return view('labors.labor.form', compact('labor'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Labor  $labor
     */
    public function update(Request $request, Labor $labor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:255',
            'status' => 'required|in:1,0',
            'payment_paid' => 'nullable|numeric',
        ]);

        if($request->payment_paid > 0 && $labor->due_amount > 0) {
            $validated['paid_amount'] = $labor->paid_amount + $request->payment_paid;
            $validated['due_amount'] = $labor->due_amount - $request->payment_paid;

            $this->transactionUtil->transactionPayment(
                contact_id: null, 
                transaction_id: null, 
                type: 'Labor Charge', 
                payment_type: 'debit', 
                amount: $request->payment_paid,
            );
            // Store cash payment end
        }

        $labor->update($validated);

        return response()->json([
            'success' => true,
            'msg' => __('contact.updated_success'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Labor  $labor
     */
    public function destroy(Labor $labor)
    {
        $labor->delete();
        return response()->json([
            'success' => true,
            'msg' => __('contact.deleted_success'),
        ]);
    }
}
