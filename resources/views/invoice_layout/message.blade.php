@extends('layouts.app')
@section('title', __('invoice.edit_invoice_layout'))

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>@lang('invoice.edit_invoice_layout')</h1>
    </section>

    <!-- Main content -->
    <section class="content">
        {!! Form::open([
            'url' => action([\App\Http\Controllers\InvoiceLayoutController::class, 'invoiceMessage'], [$invoice_layout->id]),
            'method' => 'put',
            'id' => 'add_invoice_layout_form',
            'files' => true,
        ]) !!}

<div class="box box-solid">
    <div class="box-body">
        <div class="row">
            <div class="col-sm-12">

                <div class="clearfix"></div>
                <div class="col-md-12 hide">
                    <hr />
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        {!! Form::label('footer_text', __('invoice.footer_message') . ':') !!}
                        {!! Form::textarea('footer_text', $invoice_layout->footer_message, [
                            'class' => 'form-control',
                            'placeholder' => __('invoice.footer_message'),
                            'rows' => 3,
                        ]) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        

        <div class="row">
            <div class="col-sm-12 text-center">
                <button type="submit" class="btn btn-primary btn-big">@lang('messages.update')</button>
            </div>
        </div>

        {!! Form::close() !!}
    </section>
    <!-- /.content -->
@stop

@section('javascript')
    <script type="text/javascript">
        __page_leave_confirmation('#add_invoice_layout_form');
        $(document).on('ifChanged', '#show_letter_head', function() {
            letter_head_changed();
        });

        function letter_head_changed() {
            if ($('#show_letter_head').is(":checked")) {
                $('.hide-for-letterhead').addClass('hide');
                $('.letter_head_input').removeClass('hide');
            } else {
                $('.hide-for-letterhead').removeClass('hide');
                $('.letter_head_input').addClass('hide');
            }
        }

        $(document).ready(function() {
            letter_head_changed();
        })
    </script>
@endsection
