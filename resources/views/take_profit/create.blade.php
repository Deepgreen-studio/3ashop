<div class="modal-dialog" role="document">
    <div class="modal-content">
  
      {!! Form::open(['url' => action([\App\Http\Controllers\TakeProfitController::class, 'store']), 'method' => 'post', 'id' => 'take_profit_add_form', 'class' => 'form-horizontal' ]) !!}
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">@lang('lang_v1.add_take_profit')</h4>
      </div>
  
      <div class="modal-body">
        <div class="form-group">
          {!! Form::label('amount',__('lang_v1.amount') . ':*', ['class' => 'col-sm-3 control-label']) !!}
  
          <div class="col-sm-9">
            {!! Form::text('amount', null, ['class' => 'form-control', 'required', 'placeholder' => __('lang_v1.amount')]); !!}
          </div>
        </div>
        <div class="form-group">
          {!! Form::label('note',__('lang_v1.note') . ':', ['class' => 'col-sm-3 control-label']) !!}
  
          <div class="col-sm-9">
            {!! Form::textarea('note', null, ['class' => 'form-control', 'placeholder' => __('lang_v1.note')]); !!}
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