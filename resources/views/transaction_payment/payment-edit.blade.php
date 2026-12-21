<div class="modal-dialog" role="document">
    <div class="modal-content">

        {!! Form::open([
            'url' => action([\App\Http\Controllers\TransactionPaymentController::class, 'update'], [$payment->id]).'?payment=1',
            'method' => 'PUT',
            'id' => 'payment_edit_form',
        ]) !!}

        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">@lang('purchase.edit_payment')</h4>
        </div>

        <div class="modal-body">
            <div class="form-group">
                {!! Form::label('amount', __('sale.amount') . ':*') !!}
                {!! Form::text('amount', @num_format($payment->amount), [
                    'class' => 'form-control',
                    'required',
                    'placeholder' => __('sale.amount'),
                ]) !!}
            </div>

            <div class="form-group">
              {!! Form::label('note', __('lang_v1.payment_note') . ':') !!}
              {!! Form::textarea('note', $payment->note, ['class' => 'form-control', 'rows' => 3]) !!}
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">@lang('messages.update')</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
