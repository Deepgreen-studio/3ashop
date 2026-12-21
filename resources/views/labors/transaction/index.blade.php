@extends('layouts.app')
@section('title', __('sale.transactions'))

@section('content')

<style>
    .dataTables_scrollHeadInner,
    .dataTable {
        width: 100% !important;
    }
</style>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>@lang('sale.transactions')</h1>
</section>

<!-- Main content -->
<section class="content">
    @component('components.filters', ['title' => __('report.filters')]) 

        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('labor_id', __('lang_v1.labor') . ':') !!}
                {!! Form::select('labor_id', $labors, null, [
                    'class' => 'form-control select2',
                    'style' => 'width:100%',
                    'id' => 'labor_id',
                    'placeholder' => __('lang_v1.all'),
                ]) !!}
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                {!! Form::label('labor_filter_date_range', __('report.date_range') . ':') !!}
                {!! Form::text('labor_filter_date_range', null, ['placeholder' => __('lang_v1.select_a_date_range'), 'class' => 'form-control', 'readonly']); !!}
            </div>
        </div>
    @endcomponent

    <div class="box">
        <div class="box-header">
            <h3 class="box-title">@lang( 'sale.all_transactions' )</h3>
        </div>
        <div class="box-body">
            <table class="table table-bordered table-striped" id="labor_transaction_table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('contact.name')</th>
                        <th>@lang('purchase.amount')</th>
                        <th>@lang('messages.date')</th>
                        {{-- <th>@lang('contact.status')</th> --}}
                        {{-- <th>@lang('messages.action')</th> --}}
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade labor_transaction_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
<!-- /.content -->

@endsection


@section('javascript')
<script type="text/javascript">
$(document).ready( function(){
    //Date range as a button
    $('#labor_filter_date_range').daterangepicker(
        dateRangeSettings,
        function (start, end) {
            $('#labor_filter_date_range').val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
            labor_transaction_table.ajax.reload();
        }
    );
    $('#labor_filter_date_range').on('cancel.daterangepicker', function(ev, picker) {
        $('#labor_filter_date_range').val('');
        labor_transaction_table.ajax.reload();
    });

    labor_transaction_table = $('#labor_transaction_table').DataTable({
        processing: true,
        serverSide: true,
        aaSorting: [[0, 'desc']],
        "ajax": {
            "url": "/labor-transactions",
            "data": function ( d ) {
                if($('#labor_filter_date_range').val()) {
                    var start = $('#labor_filter_date_range').data('daterangepicker').startDate.format('YYYY-MM-DD');
                    var end = $('#labor_filter_date_range').data('daterangepicker').endDate.format('YYYY-MM-DD');
                    d.start_date = start;
                    d.end_date = end;
                }
                d.labor_id = $('#labor_id').val();
                d = __datatable_ajax_callback(d);
            }
        },
        scrollY:        "75vh",
        scrollX:        true,
        scrollCollapse: true,
        columns: [
            { data: 'DT_Row_Index', name: 'id'},
            { data: 'labor.name', name: 'labor.name'},
            { data: 'amount', name: 'amount'},
            { data: 'created_at', name: 'created_at'},
            // { data: 'status', name: 'status', render: function(data) {
            //     return data ? 'Received' : 'Pending';
            // }},
            // { data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        "footerCallback": function ( row, data, start, end, display ) {
            let hand_cash = 0;
            hand_cash = data.length ? data[0].current_hand_cash : 0;
            $('.payment_total_amount').empty().text(hand_cash);
        },
    });

    $(document).on('change', '#labor_id, #location_id, #created_by, #sell_list_filter_payment_status, #created_by, #sales_cmsn_agnt, #service_staffs, #shipping_status, #sell_list_filter_source',  function() {
        labor_transaction_table.ajax.reload();
    });

    $('#only_subscriptions').on('ifChanged', function(event){
        labor_transaction_table.ajax.reload();
    });
});
</script>
@endsection