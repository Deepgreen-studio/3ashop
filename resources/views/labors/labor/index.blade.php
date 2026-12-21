@extends('layouts.app')
@section('title', __('lang_v1.labor'))

@section('content')

<style>
    .dataTables_scrollHeadInner,
    .dataTable {
        width: 100% !important;
    }
</style>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>{{ __('lang_v1.labor') }}</h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content">
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">@lang( 'lang_v1.labor' )</h3>
            <div class="box-tools">
                <button type="button" class="btn btn-block btn-primary btn-modal" data-href="{{ action([\App\Http\Controllers\LaborController::class, 'create']) }}" data-container=".labor_modal">
                    <i class="fa fa-plus"></i> 
                    @lang('messages.add')
                </button>
            </div>
        </div>
        <div class="box-body">
            <table class="table table-bordered table-striped" id="labor_table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('contact.name')</th>
                        <th>@lang('contact.mobile')</th>
                        <th>@lang('purchase.amount')</th>
                        <th>@lang('lang_v1.paid')</th>
                        <th>@lang('lang_v1.rest_of_due')</th>
                        <th>@lang('messages.date')</th>
                        <th>@lang('business.is_active')</th>
                        <th>@lang('messages.action')</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade labor_modal" tabindex="-1" role="dialog" 
    	aria-labelledby="gridSystemModalLabel">
    </div>
</section>
<!-- /.content -->

@endsection


@section('javascript')
<script type="text/javascript">
$(document).ready( function(){
    labor_table = $('#labor_table').DataTable({
        processing: true,
        serverSide: true,
        aaSorting: [[0, 'desc']],
        ajax: {
            "url": "/labors",
        },
        scrollY:        "75vh",
        scrollX:        true,
        scrollCollapse: true,
        columns: [
            { data: 'DT_Row_Index', name: 'id'},
            { data: 'name', name: 'name'},
            { data: 'contact_number', name: 'contact_number'},
            { data: 'total_amount', name: 'total_amount'},
            { data: 'paid_amount', name: 'paid_amount'},
            { data: 'due_amount', name: 'due_amount'},
            { data: 'created_at', name: 'created_at'},
            { data: 'is_active', name: 'is_active', orderable: false, searchable: false, render: function(data) {
                return data ? '<span class="label label-success">@lang("business.is_active")</span>' : '<span class="label label-danger">@lang("lang_v1.inactive")</span>';
            }},
            { data: 'action', name: 'action', orderable: false, searchable: false},
        ],
    });
});
</script>
@endsection