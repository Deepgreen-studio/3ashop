<div class="modal-dialog modal-lg" role="document">
    @php
        if(isset($labor)) {
            $url = action([\App\Http\Controllers\LaborController::class, 'update'], [$labor->id]);
        } else {
            $url = action([\App\Http\Controllers\LaborController::class, 'store']);
        }
    @endphp
    
    <div class="modal-content">
        {!! Form::open(['url' => $url, 'method' => isset($labor) ? 'PUT' : 'POST', 'id' => 'labor_form']) !!}

        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">@lang(isset($labor) ? 'contact.edit_contact' : 'contact.add_contact')</h4>
        </div>

        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('name', __( 'contact.name' ) . ':*') !!}
                        {!! Form::text('name', $labor->name ?? '', ['class' => 'form-control', 'required', 'placeholder' => __( 'contact.name' ) ]); !!}
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('contact_number', __( 'contact.mobile' ) . ':*') !!}
                        {!! Form::tel('contact_number', $labor->contact_number ?? '', ['class' => 'form-control', 'required', 'placeholder' => __( 'contact.mobile' ) ]); !!}
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('status', __( 'sale.status' ) . ':*') !!}
                        {!! Form::select('status', [1 => __('business.is_active'), 0 => __('lang_v1.inactive')], $labor->status ?? 1 , ['class' => 'form-control', 'id' => 'crm_source','placeholder' => __('messages.please_select')]); !!}
                    </div>
                </div>

                @if(isset($labor) && $labor->due_amount > 0)
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('payment_paid', __( 'lang_v1.payment_paid' )) !!}  @show_tooltip(__('tooltip.labor_payment'))
                            {!! Form::text('payment_paid', '', ['class' => 'form-control', 'placeholder' => __( 'lang_v1.payment_paid' ) ]); !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">@lang('messages.save')</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
