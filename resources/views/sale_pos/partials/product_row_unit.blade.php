@if(count($sub_units) > 0)
	@if(!empty($is_direct_sell))<br>@endif
	<select name="products[{{$row_count}}][sub_unit_id]" class="form-control input-sm sub_unit" aria-label="@lang('lang_v1.unit')">
		@foreach($sub_units as $key => $value)
			<option value="{{$key}}" data-multiplier="{{$value['multiplier']}}" data-unit_name="{{$value['name']}}" data-allow_decimal="{{$value['allow_decimal']}}" @if(!empty($product->sub_unit_id) && $product->sub_unit_id == $key) selected @endif>
				{{$value['name']}}
			</option>
		@endforeach
	</select>
@else
	<span class="pos-item-unit">{{$product->unit}}</span>
@endif
