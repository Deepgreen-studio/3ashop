<style>
    .sell_lines {
        position: absolute;
        top: 33px;
        left: 0;
        width: 145%;
        height: 100%;
    }
</style>
@php($returnable = request()->boolean('returnable'))
<div class="sell_lines shadow">
    <ul class="list-group">
        @foreach ($sellLines as $item)
            <li class="list-group-item">
                <a href="{{ $returnable ? action([\App\Http\Controllers\SellReturnController::class, 'add'], [$item->transaction?->id]) : route('pos.edit', $item->transaction?->id) }}" class="d-block">{{ $item->transaction?->invoice_no }}(@format_currency($item->transaction?->final_total)) Unit Price: @format_currency($item->unit_price_inc_tax)</a>
            </li>
        @endforeach
    </ul>
</div>