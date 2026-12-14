@extends('layouts.app')

@section('content')
<link href="{{ asset('public/backend/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet">

<div class="row">
	<div class="col-12">
		<div class="card">
			<span class="d-none panel-title">{{ _lang('Update Quotation') }}</span>

			<div class="card-body">
				<form method="post" class="validate" autocomplete="off" action="{{ action('QuotationController@update', $id) }}" enctype="multipart/form-data">
					{{ csrf_field()}}
					<input name="_method" type="hidden" value="PATCH">				
					
					<div class="row">
						<div class="col-md-3">
							<div class="form-group">
								<label class="control-label">{{ _lang('Quotation Number') }}</label>						
								<input type="text" class="form-control" name="quotation_number" value="{{ $quotation->quotation_number }}" required>
							</div>
						</div>

						<div class="col-md-3">
							<div class="form-group">
								<label class="control-label">{{ _lang('Quotation Date') }}</label>						
								<input type="text" class="form-control datepicker" name="quotation_date" value="{{ $quotation->quotation_date }}" required>
							</div>
						</div>

						<select class="form-control d-none" name="template">
							@foreach(get_quotation_templates() as $key => $value)
								<option value="{{ $key }}" {{ $quotation->template == $key ? 'selected' : '' }}>{{ $value }}</option>
							@endforeach
						</select>
							
							
							<div class="col-lg-3 mb-2">
								<label>{{ _lang('Vendedores') }}</label>
								<select class="form-control select2 select-filter" name="vendedor">
									<option value="">{{ _lang('Vendedores') }}</option>
									{{ create_option('users','id',['name','email'],$quotation->user_id,array('role_id=' => $rol)) }}
								</select>
							</div>
						
						<div class="col-md-6 d-none">
						  <div class="form-group">
							<label class="control-label">{{ _lang('Related To') }}</label>						
							<select class="form-control select2" name="related_to" id="related_to">
			                    <option value="contacts" {{ $quotation->related_to == 'contacts' ? 'selected' : '' }}>{{ _lang('Customer') }}</option>
			                    <option value="leads" {{ $quotation->related_to == 'leads' ? 'selected' : '' }}>{{ _lang('Lead') }}</option>
							</select>
						  </div>
						</div>
				
						<div class="col-md-3 {{ $quotation->related_to == 'contacts' ? '' : 'd-none' }}" id="contacts">
							<div class="form-group">
								<a href="{{ route('contacts.create') }}" data-reload="false" data-title="{{ _lang('Add Client') }}" class="ajax-modal select2-add"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>
								<label class="control-label">{{ _lang('Select Client') }}</label>						
								<select class="form-control select2-ajax" data-value="id" data-display="contact_name" data-display2="dni_cuit" data-table="contacts" data-where=""  data-table="contacts"  name="client_id" id="client_id">
									<option value="">{{ _lang('Select One') }}</option>
									{{-- create_option("contacts","id","contact_name", $quotation->related_id, array("company_id="=>company_id())) --}}
									{{ create_option("contacts","id","contact_name",$quotation->related_id) }}
								</select>
							</div>
						</div>

						<div class="col-md-6 {{ $quotation->related_to == 'leads' ? '' : 'd-none' }}" id="leads">
						  <div class="form-group">
						  	<a href="{{ route('leads.create') }}" data-reload="false" data-title="{{ _lang('Add New lead') }}" class="ajax-modal select2-add"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>
							<label class="control-label">{{ _lang('Select Lead') }}</label>						
							<select class="form-control select2-ajax" data-value="id" data-display="id" data-display2="name" data-table="leads" data-where="1" name="lead_id" id="lead_id">
							   <option value="">{{ _lang('Select One') }}</option>
							   {{ create_option("leads","id",array("id","name"), $quotation->related_id, array("company_id="=>company_id())) }}
							</select>
						  </div>
						</div>

						{{-- @if(!$idCar || !$idProduct)

							<div class="col-md-6">
								<div class="form-group select-product-container">

									<label class="control-label">{{ _lang('Productos en stock') }}</label>
									<select class="form-control select2-ajax" data-value="items.id"
											data-display="item_name"
											data-table="items" data-where="9"  name="service" id="service">
										<option value="">{{ _lang('Select Product') }}</option>
										<option value="{{$item->product->id}}">{{ $item->item_name}}</option>

									</select>
								</div>
							</div>


						@endif --}}

					<div class="col-md-6">
					<div class="form-group select-product-container">
						<a id="productLink" href="{{ route('products.create') }}?idCar={{$idCar}}" data-reload="false"
						   data-title="{{
								_lang
								('Add Product') }}" class="ajax-modal select2-add"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>
						<label class="control-label">{{ _lang('Producto en vehiculo') }}</label>

						<select class="form-control" data-value="items.id" data-display="items.item_name" 
								data-table="items" data-where="100" data-option = '' name="product" id="product">
							<option value="">{{ _lang('Select Product') }}</option>
						</select>
					</div>
				</div>
						{{-- @if($idCar || !$idProduct)
							<div class="col-md-6">
								<div class="form-group select-product-container">
									<a id="productLink" href="{{ route('products.create') }}?idCar={{$idCar}}"
									   data-reload="false"
									   data-title="{{
								_lang
								('Add Product') }}" class="ajax-modal select2-add"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>
									<label class="control-label">{{ _lang('Producto en vehiculo') }}</label>

									<select class="form-control" data-value="products.id" data-display="item_name"
											data-table="items" data-where="9" data-option = "{{isset($idCar) ? "products
										.car_id = $idCar": ''}}" name="product" id="product">
										<option value="">{{ _lang('Select Product') }}</option>

									</select>
								</div>
							</div>
						@else
							<div class="col-md-6">
								<div class="form-group select-product-container">

									<label class="control-label">{{ _lang('Producto') }}</label>
									<select class="form-control" data-value="items.id" data-display="item_name"
											data-table="items" data-where="2"  name="product" id="product">
										<option value="">{{ _lang('Select Product') }}</option>
										<option value="{{$item->product->id}}">{{ $item->item_name}}</option>

									</select>
								</div>
							</div>
						@endif --}}

						@if($idCar || !$idProduct)
							<div class="col-md-6">
								<div class="form-group">
									{{--<a href="{{ route('vehiculo.create') }}" data-reload="false" data-title="{{ _lang('Add Supplier') --}}
									{{--}}" --}}
									{{--class="ajax-modal-2 select2-add"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>--}}
									@php
										$in = '';
										if ($vehiculo->company_id == 1) {
											$in = 'PM-';
										} else if ($vehiculo->company_id == 2) {
											$in = 'PC-';
										}
									@endphp
									<label class="control-label">{{ _lang('Vehiculo') }}</label>
									<select class="form-control select2" data-value="cars.id" data-display="IF(cars.company_id = 1, CONCAT('PM-',cars.id), CONCAT('PC-',cars.id))" 
									data-display2="marcas.marca" data-display3="modelos.modelo"
											data-table="cars"
											data-where="10" name="car_id" id="car_id">
										<option value="">{{ _lang('- Select Car -') }}</option>
										<option {{old('car_id',$quotation->car_id ?? '') == $vehiculo->id? 'selected' :''}} value="{{
											$vehiculo->id}}">{{ $in.$vehiculo->id.' '.
										($vehiculo->marca_modelo->marca->marca ??
										 '').' '.
										($vehiculo->marca_modelo->modelo->modelo ?? '') .' '. $vehiculo->siniestro}}</option>
										{{-- @forelse($vehiculos as $v)
											<option {{old('car_id',$quotation->car_id ?? '') == $v->id? 'selected' :''}} value="{{
										$v->id}}">{{
										($v->marca_modelo->marca->marca ??
										 '').' '.
										($v->marca_modelo->modelo->modelo ?? '') .' '. $v->siniestro}}</option>
										@empty
										@endforelse --}}
									</select>
								</div>
							</div>
						@endif

						<div class="col-md-6 d-none">
							<div class="form-group">
								<label class="control-label">{{ _lang('¿Desarmar?') }}</label>
								<select class="form-control "  name="desarmar" id="desarmar">
									<option {{$quotation->desarmar == 0 ? 'selected' : ''}} value="0">{{ _lang('No')
									}}</option>
									<option {{$quotation->desarmar == 1 ? 'selected' : ''}} value="1">{{ _lang('Si')
									}}</option>
								</select>
							</div>
						</div>

						{{-- <div class="col-md-6">
							<div class="form-group">
								<label class="control-label">{{ _lang('Fecha de entrega') }}</label>
								<input type="date" class="form-control" name="fecha_entrega" value="{{$quotation->fecha_entrega}}">
							</div>
						</div>

						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label">{{ _lang('Retiro') }}</label>
								<select class="form-control select2"  name="retiro" id="retiro">
									<option value="0">Seleccionar</option>
									<option {{$quotation->retiro == 1 ? 'selected' : ''}} value="1">{{ _lang
									('Retirado') }}</option>
									<option {{$quotation->retiro == 2 ? 'selected' : ''}} value="2">{{ _lang
									('Enviado') }}</option>
								</select>
							</div>
						</div>

						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label">{{ _lang('Entregado a') }}</label>
								<input type="text" name="entregado_a" class="form-control" value="{{
								$quotation->entregado_a  }}">
							</div>
						</div>

						<div class="col-md-6">
							<div class="form-group">
								<label class="control-label">{{ _lang('Entregado por') }}</label>
								<select class="form-control select2 "  name="entregado_por"
										id="entregado_por">
									<option value="">{{ _lang('Seleccionar') }}</option>
									@foreach($users as $u)
										<option {{$u->id == $quotation->entregado_por ? 'selected' : ''}}
												value="{{$u->id}}">{{
										$u->
										name}}</option>
									@endforeach
								</select>
							</div>
						</div> --}}
						
						<!--Order table -->
						@php $currency = currency(); @endphp
						
						@php $taxes = App\Tax::where("company_id",company_id())->get(); @endphp
						
						<div class="col-md-12">
							<div class="table-responsive">
								<table id="order-table" class="table table-bordered">
									<thead>
										<tr>
											<th>{{ _lang('Name') }}</th>
											<th>{{ _lang('Description') }}</th>
											<th class="text-center wp-100">{{ _lang('Quantity') }}</th>
											<th class="text-right">{{ _lang('Unit Cost').' '.$currency }}</th>
											<th class="text-right wp-100">{{ _lang('Discount').' '.$currency }}</th>
											<th>{{ _lang('Tax') }}</th>
											<th class="text-right">{{ _lang('Sub Total').' '.$currency }}</th>
											<th class="text-right">Id Vehiculo</th>
											<th class="text-center">{{ _lang('Action') }}</th>
										</tr>
									</thead>
									<tbody>
										@foreach($quotation->quotation_items as $item)
											<tr id="product-{{ $item->item_id }}">
												<td>
													<b>{{ $item->item->item_name }}</b><br>
												</td>
												<td class="description"><input type="text" name="product_description[]" class="form-control input-description" value="{{ $item->description }}"></td>
												<td class="text-center quantity"><input type="number" name="quantity[]" min="1" class="form-control input-quantity text-center" value="{{ $item->quantity }}"></td>
												<td class="text-right unit-cost"><input type="text" name="unit_cost[]" class="form-control input-unit-cost text-right" value="{{ $item->unit_cost }}"></td>
												<td class="text-right discount"><input type="text" name="discount[]" class="form-control input-discount text-right" value="{{ $item->discount }}"></td>
												<td class="text-right tax">
													<select class="form-control auto-multiple-select selectpicker input-tax" name="tax[{{ $item->item_id }}][]" title="{{ _lang('Select TAX') }}" data-selected="{{ $item->taxes->pluck('tax_id') }}" multiple="true">
														@foreach($taxes as $tax)
															<option value="{{ $tax->id }}" data-tax-type="{{ $tax->type }}" data-tax-rate="{{ $tax->rate }}">{{ $tax->tax_name }} - {{ $tax->type =='percent' ? $tax->rate.' %' : $tax->rate }}</option>
														@endforeach
													</select>
												</td>
												<td class="text-right sub-total"><input type="text" name="sub_total[]" class="form-control input-sub-total text-right" value="{{ $item->sub_total }}" readonly></td>
												<td>
													{{ $item->idCar }}
													<input type="hidden" name="autos[]" value="{{$item->idCar}}">
												</td>
												<td class="text-center">
													<button type="button" class="btn btn-danger btn-xs remove-product"><i class='fa fa-trash'></i></button>
												</td>
												<input type="hidden" name="product_id[]" value="{{ $item->item_id }}">
												<input type="hidden" name="product_tax[]" class="input-product-tax" value="{{ $item->tax_amount }}">
											</tr>
										@endforeach
									</tbody>
									<tfoot class="tfoot active">
										<tr>
											<th>{{ _lang('Total') }}</th>
											<th class="text-center" id="total-qty">0</th>
											<th></th>
											<th class="text-right" id="total-discount">0.00</th>
											<th></th>
											<th class="text-right" id="total-tax">0.00</th>
											<th class="text-right" id="total">0.00</th>
											<th class="text-center"></th>
											<input type="hidden" name="product_total" id="product_total" value="0">
											<input type="hidden" name="tax_total" id="tax_total" value="0">
										</tr>
									</tfoot>
								</table>
								
								<table class="table table-striped">
								   <thead class="thead-light">
									  <tr>
										 <th>
											{{ _lang('Converted Amount') }} ({{ _lang('Client Currency') }} - <span class="client_currency">{{ base_currency() }}</span>)
											&emsp;<span id="converted_amount">{{ $currency }} 0.00</span>
										 </th>
									  </tr>
								   </thead>
								</table>
								
							</div>
						</div>
				
						<!--End Order table -->
				
						<div class="col-md-12">
							<div class="form-group">
								<label class="control-label">{{ _lang('Note') }}</label>						
								<textarea class="form-control" rows="4" name="note">{{ $quotation->note }}</textarea>
							</div>
						</div>
{{-- {{ dd($showStatus) }} --}}
						{{-- @isset($showStatus)
							<div>
								<div class="form-group">
									<label for="status" class="control-label"> Estado </label>
									<select class="form-control" name="status" id="status">
										<option value="">Elige un estado</option>
										@foreach($status as $key=>$s)
											<option {{$key == $quotation->status ? 'selected' :''}}
													value="{{$key}}">{{$s}}</option>
										@endforeach

									</select>
								</div>
							</div>
						@endisset --}}
						<div class="col-md-12">
							<div class="form-group">
								<button type="submit" class="btn btn-primary">{{ _lang('Update') }}</button>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<select class="form-control d-none" id="tax-selector">
	@foreach($taxes as $tax)
		<option value="{{ $tax->id }}" data-tax-type="{{ $tax->type }}" data-tax-rate="{{ $tax->rate }}">{{ $tax->tax_name }} - {{ $tax->type =='percent' ? $tax->rate.' %' : $tax->rate }}</option>
	@endforeach
</select>

@endsection
			
@section('js-script')

<script>
var client_id = "{{ $quotation->client_id }}";
var client_currency = "{{ $quotation->client->currency }}";
</script>

<script src="{{ asset('public/backend/plugins/bootstrap-select/js/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('public/backend/assets/js/quotation/edit.js?v=1.2') }}"></script>
<script>

const car = $('#car_id');
const product = $('#product');
const createProductUrl = "{{ route('products.create') }}";

product.select2({
			placeholder: 'Seleccione o busque un ítem...',
			minimumInputLength: 0,
			ajax: {
				url: '{{ url("ajax/post_table_data") }}',
				type: 'POST',
				dataType: 'json',
				delay: 500,
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				data: function (params) {
					return {
						tipo: 'items_productos',
						q: params.term || '',
						menu: 'todos',
						nro_interno:  car.val()
					};
				},
				processResults: function (data) {
					return { results: data.results };
				}
			}
		});

/*product.select2({
    ajax: {
        url: `${_url}/ajax/get_table_data`,
        dataType: 'json',
        delay: 250,
        data: function (params) {
            const carId = car.val();
            const queryData = {
                q: params.term || '',
                table: product.data('table'),
                value: product.data('value'),
                display: product.data('display'),
                where: product.data('where'),
                option: carId ? `products.car_id = ${carId}` : ''
            };

            if (product.data('display2') !== undefined) {
                queryData.display2 = product.data('display2');
            }
            if (product.data('display3') !== undefined) {
                queryData.display3 = product.data('display3');
            }

            return queryData;
        },
        processResults: function (data) {
            return { results: data };
        }
    }
});*/


function syncCarContext(carId) {
    const id = carId || '';
    product.data('option', id ? `products.car_id = ${id}` : '');
    product.attr('data-idCar', id);
	$('#product').prop('data-idCar',car.val());
	
    $('#productLink').attr('href', `${createProductUrl}?idCar=${id}`);
}


syncCarContext(car.val());

car.on('change', function () {
    syncCarContext($(this).val());
    product.val(null).trigger('change');
});


    /* let car = $('#car_id');
    let product = $('#product');

    if(car.val()){


        product.data('option','products.car_id = '+car.val());
        var display2 = "";
        if( typeof  product.data('display2') !== "undefined" ){
            display2 = "&display2=" +  product.data('display2');
        }

        var display3 = "";
        if( typeof  product.data('display3') !== "undefined" ){
            display3 = "&display3=" +  product.data('display3');
        }

        //console.log(product.data('option'));
        product.select2({
            ajax: {
                url: _url + '/ajax/get_table_data?table=' + product.data('table') + '&value=' + product.data('value') +
                '&display=' + product.data('display') + display2 + display3 + '&where=' +product.data('where')+
                '&option=' +product.data('option'),
                processResults: function (data) {

                    return {
                        results: data
                    };
                }
            }
        });
    }
    car.change(function() {

        product.data('option','products.car_id = '+car.val());
        //product.select2({});

        var display2 = "";
        if( typeof  product.data('display2') !== "undefined" ){
            display2 = "&display2=" +  product.data('display2');
        }

        var display3 = "";
        if( typeof  product.data('display3') !== "undefined" ){
            display3 = "&display3=" +  product.data('display3');
        }

        $('#productLink').prop('href',"{{route('products.create')}}?idCar="+car.val());
        $('#product').prop('data-idCar',car.val());

        //console.log(product.data('option'));
        product.select2({
            ajax: {
                url: _url + '/ajax/get_table_data?table=' + product.data('table') + '&value=' + product.data('value') +
                '&display=' + product.data('display') + display2 + display3 + '&where=' +product.data('where')+
                '&option=' +product.data('option'),
                processResults: function (data) {

                    return {
                        results: data
                    };
                }
            }
        });



    }) */
</script>
@endsection
				  
				  
				  
				  