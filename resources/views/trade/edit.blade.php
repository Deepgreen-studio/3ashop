<div class="modal-dialog" role="document">
    <div class="modal-content">

        {!! Form::open([
            'url' => action([\App\Http\Controllers\TradeController::class, 'update'], [$trade->id]),
            'method' => 'PUT',
            'id' => 'trade_edit_form',
            'class' => 'form-horizontal',
        ]) !!}

        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">@lang('lang_v1.edit_trade')</h4>
        </div>

        <div class="modal-body">

            <div class="form-group">
              {!! Form::label('contact_id', __('contact.name') . ':*', ['class' => 'col-sm-3 control-label']) !!}
              <div class="col-sm-9">
                {!! Form::select('contact_id', $contacts, $trade->contact_id, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select'), 'required']) !!}
              </div>
            </div>

            <div class="form-group">
              {!! Form::label('type', __('lang_v1.type') . ':*', ['class' => 'col-sm-3 control-label']) !!}
              <div class="col-sm-9">
                {!! Form::select('type', ['will_get' => '(+)'.__( 'lang_v1.will_get'), 'will_give' => '(-)'.__( 'lang_v1.will_give' )], $trade->is_will_get ? 'will_get' : 'will_give', ['class' => 'form-control', 'placeholder' => __( 'lang_v1.type') ]) !!}
              </div>
            </div>
            
            <div class="form-group">
                {!! Form::label('amount', __('lang_v1.amount') . ':*', ['class' => 'col-sm-3 control-label']) !!}

                <div class="col-sm-9">
                    {!! Form::text('amount', $trade->amount, [
                        'class' => 'form-control',
                        'required',
                        'placeholder' => __('lang_v1.amount'),
                    ]) !!}
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">@lang('messages.update')</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
