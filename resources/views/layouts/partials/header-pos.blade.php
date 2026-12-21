<!-- default value -->
@php
    $go_back_url = action([\App\Http\Controllers\SellPosController::class, 'index']);
    $transaction_sub_type = '';
    $view_suspended_sell_url = action([\App\Http\Controllers\SellController::class, 'index']) . '?suspended=1';
    $pos_redirect_url = action([\App\Http\Controllers\SellPosController::class, 'create']);
    $exchange_option = (new \App\Utils\Util)->isModuleEnabled('exchange_option');
@endphp

@if (!empty($pos_module_data))
    @foreach ($pos_module_data as $key => $value)
        @php
            if (!empty($value['go_back_url'])) {
                $go_back_url = $value['go_back_url'];
            }

            if (!empty($value['transaction_sub_type'])) {
                $transaction_sub_type = $value['transaction_sub_type'];
                $view_suspended_sell_url .= '&transaction_sub_type=' . $transaction_sub_type;
                $pos_redirect_url .= '?sub_type=' . $transaction_sub_type;
            }
        @endphp
    @endforeach
@endif
<input type="hidden" name="transaction_sub_type" id="transaction_sub_type" value="{{ $transaction_sub_type }}">
@inject('request', 'Illuminate\Http\Request')
<div class="no-print pos-header pos-topbar">
    <input type="hidden" id="pos_redirect_url" value="{{ $pos_redirect_url }}">
    <div class="pos-topbar__info">
        <span class="pos-topbar__brand"><span class="pos-topbar__dot"></span>{{ Session::get('business.name') }}</span>
        <span class="pos-topbar__meta">
            @if (empty($transaction->location_id))
                @if (count($business_locations) > 1)
                    <span class="pos-topbar__location">
                        {!! Form::select(
                            'select_location_id',
                            $business_locations,
                            $default_location->id ?? null,
                            ['class' => 'form-control input-sm', 'id' => 'select_location_id', 'required', 'autofocus'],
                            $bl_attributes,
                        ) !!}
                    </span>
                @else
                    {{ $default_location->name }}
                @endif
            @else
                {{ $transaction->location->name }}
            @endif
            <span class="curr_datetime">{{ @format_datetime('now') }}</span>
            <i class="fa fa-keyboard hover-q" aria-hidden="true" data-container="body"
                data-toggle="popover" data-placement="bottom" data-content="@include('sale_pos.partials.keyboard_shortcuts_details')"
                data-html="true" data-trigger="hover" data-original-title="" title=""></i>
        </span>
    </div>

    <div class="pos-topbar__actions">
        @can('expense.add')
            <button type="button" title="{{ __('expense.add_expense') }}" data-placement="bottom"
                class="btn pos-top-btn btn-modal" id="add_expense">
                <i class="fa fas fa-minus-circle"></i> @lang('expense.add_expense')
            </button>
        @endcan

        <a href="{{ route('pos.create') }}" data-placement="bottom" class="btn pos-top-btn" target="_blank">
            <i class="fa fas fa-plus-circle"></i> @lang('lang_v1.new_screen')
        </a>

        @if (in_array('pos_sale', $enabled_modules) && !empty($transaction_sub_type))
            @can('sell.create')
                <a href="{{ action([\App\Http\Controllers\SellPosController::class, 'create']) }}"
                    title="@lang('sale.pos_sale')" class="btn pos-top-btn">
                    <i class="fa fa-th-large"></i> @lang('sale.pos_sale')
                </a>
            @endcan
        @endif

        @if (Module::has('Repair') && $transaction_sub_type != 'repair')
            @include('repair::layouts.partials.pos_header')
        @endif

        @if (empty($pos_settings['hide_product_suggestion']) && isMobile())
            <button type="button" title="{{ __('lang_v1.view_products') }}" data-placement="bottom"
                class="btn pos-top-btn btn-modal" data-toggle="modal"
                data-target="#mobile_product_suggestion_modal">
                <i class="fa fa-cubes"></i>
            </button>
        @endif

        <button type="button" id="view_suspended_sales" title="{{ __('lang_v1.view_suspended_sales') }}"
            class="btn pos-top-btn btn-modal" data-container=".view_modal"
            data-href="{{ $view_suspended_sell_url }}">
            <i class="fa fa-pause-circle"></i>
        </button>

        <button type="button" title="{{ __('lang_v1.full_screen') }}"
            class="btn pos-top-btn hidden-xs" id="full_screen">
            <i class="fa fa-window-maximize"></i>
        </button>

        <button
            type="button"
            class="btn pos-top-btn popover-default"
            id="return_sale"
            title="@lang('lang_v1.sell_return')"
            data-toggle="popover"
            data-trigger="click"
            data-content='<div class="m-8" style="position: relative;"><input type="text" class="form-control" placeholder="@lang('sale.invoice_no')" id="send_for_sell_return_invoice_no"><div id="sell_lines"></div></div></div>@if($exchange_option)<div style="padding: 6px 12px;"><input type="checkbox" id="returnable"><label for="returnable" style="margin-left: 4px">Returnable</label></div>@endif</div><div class="w-100 text-center"><button type="button" data-exchange="{{ $exchange_option }}" class="btn btn-danger" id="send_for_sell_return">@lang('lang_v1.send')</button></div>'
            data-html="true"
            data-placement="bottom"
        >
            <i class="fas fa-undo"></i>
        </button>

        <button title="@lang('lang_v1.calculator')" id="btnCalculator" type="button"
            class="btn pos-top-btn popover-default" data-toggle="popover"
            data-trigger="click" data-content='@include('layouts.partials.calculator')' data-html="true"
            data-placement="bottom">
            <i class="fa fa-calculator" aria-hidden="true"></i> <span class="hidden-xs">@lang('lang_v1.calculator')</span>
        </button>

        @can('view_cash_register')
            <button type="button" id="register_details" title="{{ __('cash_register.register_details') }}"
                class="btn pos-top-btn btn-modal"
                data-container=".register_details_modal"
                data-href="{{ action([\App\Http\Controllers\CashRegisterController::class, 'getRegisterDetails']) }}">
                <i class="fa fa-briefcase" aria-hidden="true"></i>
            </button>
        @endcan

        @can('close_cash_register')
            <button type="button" id="close_register" title="{{ __('cash_register.close_register') }}"
                class="btn pos-top-btn btn-modal"
                data-container=".close_register_modal"
                data-href="{{ action([\App\Http\Controllers\CashRegisterController::class, 'getCloseRegister']) }}">
                <i class="fa fa-window-close"></i> <span class="hidden-xs">@lang('cash_register.close_register')</span>
            </button>
        @endcan

        @if (!empty($pos_settings['inline_service_staff']))
            <button type="button" id="show_service_staff_availability"
                title="{{ __('lang_v1.service_staff_availability') }}"
                class="btn pos-top-btn" data-container=".view_modal"
                data-href="{{ action([\App\Http\Controllers\SellPosController::class, 'showServiceStaffAvailibility']) }}">
                <i class="fa fa-users"></i>
            </button>
        @endif

        <a href="{{ $go_back_url }}" title="{{ __('lang_v1.go_back') }}" class="btn pos-top-btn">
            <i class="fa fa-backward"></i>
        </a>
    </div>
</div>
