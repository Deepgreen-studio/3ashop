<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        {!! Form::open(['url' => action([\App\Http\Controllers\LaborTransactionController::class, 'update'], [$laborTransaction->id]), 'method' => 'PUT', 'id' => 'labor_transaction_form']) !!}

        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">@lang('lang_v1.edit_transaction')</h4>
        </div>

        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('amount', __( 'purchase.amount' ) . ':*') !!}
                        {!! Form::text('amount', $laborTransaction->amount ?? '', ['class' => 'form-control', 'required', 'placeholder' => __( 'copurchasentact.amount' ) ]); !!}
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('status', __( 'sale.status' ) . ':*') !!}
                        {!! Form::select('status', [1 => __('lang_v1.received'), 0 => __('lang_v1.pending')], $laborTransaction->status ?? 0 , ['class' => 'form-control', 'id' => 'crm_source','placeholder' => __('messages.please_select')]); !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">@lang('messages.save')</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
