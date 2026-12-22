@extends('layouts.app')

@section('content')
<style>
	.hide-col {
  overflow: hidden;
  width: 0 !important;
  max-width: 0 !important;
  padding: 0 !important;
  border-width: 0 !important;
  font-size: 0 !important; /* Optionally hide text completely */
}
</style>

@php
	$ve = '';
	if (auth()->user()->role->name == 'Vendedor') {
		$ve = 'd-none';
	}
@endphp

<link href="{{ asset('public/backend/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet">
<input type="hidden" id="idProd" value="{{ $idProduct ?? '' }}">
<div class="row">
	<div class="col-12">
	<div class="card">
	<span class="d-none panel-title">{{ _lang('Create Invoice') }}</span>

	<div class="card-body">
	  <form id="form_create" name="form_create" method="post" class="validate" autocomplete="off" action="{{ url('invoices') }}" enctype="multipart/form-data">
		{{ csrf_field() }}

		<div class="row">
			<div class="col-md-2">
			  <div class="form-group">
				<label class="control-label" style="font-size: 13px">{{ _lang('Invoice Number') }}</label>
				<input type="text" class="form-control" name="invoice_number" value="{{ old('invoice_number',get_company_option('invoice_prefix').get_company_option('invoice_starting',1001)) }}" required>
				<input type="hidden" name="invoice_starting_number" value="{{ get_company_option('invoice_starting') }}">
			  </div>
			</div>

			<div class="col-md-3">
			  <div class="form-group">
				<label class="control-label">{{ _lang('Invoice Date') }}</label>
				<input type="text" class="form-control datepicker" name="invoice_date" value="{{ old('invoice_date') }}" required>
			  </div>
			</div>

			<div class="col-md-3 d-none">
			  <div class="form-group">
				<label class="control-label">{{ _lang('Due Date') }}</label>
				<input type="text" class="form-control datepicker" name="due_date" value="{{ old('due_date') }}" required>
			  </div>
			</div>
			 <div class="col-md py-4">
				<div class="form-check">

					<input type="checkbox" id="facturar" name="facturar" class="form-check-input" checked value="1">
					<label class="form-check-label" for="facturar">Facturar</label>

				</div>
			</div> 

			<div class="col-md-4">
				<div class="form-group">
					<label class="control-label">{{ _lang('Acciones') }}</label>
					<select class="form-control select2" multiple name="acciones[]" id="acciones" data-placeholder="{{ _lang('Seleccionar acciones') }}">
						<option value=""></option> 
						
						<option value="Flete" {{ in_array('Flete', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Flete') }}</option>
						<option value="Despacho con guía" {{ in_array('Despacho con guía', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Despacho con guía') }}</option>
						
						<option value="Retira en Penta" {{ in_array('Retira en Penta', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Retira en Penta') }}</option>
						<option value="Retira en Octubre" {{ in_array('Retira en Octubre', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Retira en Octubre') }}</option>
						<option value="Retira en Tucson" {{ in_array('Retira en Tucson', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Retira en Tucson') }}</option>
						<option value="Retira en Constituyentes" {{ in_array('Retira en Constituyentes', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Retira en Constituyentes') }}</option>
						<option value="Retira Ventanita" {{ in_array('Retira Ventanita', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Retira Ventanita') }}</option>
						
						<option value="Enviar a Penta por Jumper" {{ in_array('Enviar a Penta por Jumper', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Enviar a Penta por Jumper') }}</option>
						<option value="Enviar a Rosario" {{ in_array('Enviar a Rosario', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Enviar a Rosario') }}</option>
						<option value="Mercado envío (c/Etiq) Jumper a correo" {{ in_array('Mercado envío (c/Etiq) Jumper a correo', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Mercado envío (c/Etiq) Jumper a correo') }}</option>
						<option value="ML vía cargo (Jumper)" {{ in_array('ML vía cargo (Jumper)', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('ML vía cargo (Jumper)') }}</option>
						<option value="Moto flex. ML" {{ in_array('Moto flex. ML', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Moto flex. ML') }}</option>
						<option value="Colecta ziping" {{ in_array('Colecta ziping', old('acciones', [])) ? 'selected' : '' }}>{{ _lang('Colecta ziping') }}</option>
					</select>

				</div>
			</div>

			@if($rol != auth()->user()->role_id)
			<div class="col-lg-3 mb-2">
				<label>{{ _lang('Vendedores') }}</label>
				<select class="form-control select2 select-filter" name="vendedor">
					<option value="">{{ _lang('Vendedores') }}</option>
					{{ create_option('users', 'id', ['name', 'email'], old('vendedor'), array('role_id=' => $rol), " company_id in (".implode(",", $companias_global).")") }}
				</select>
			</div>
			@endif


			<div class="form-group">
				<label for="comision">Tipo de venta</label>
				<select class="form-control" required name="comision" id="comision">
					<option value="" {{ old('comision') === null || old('comision') === '' ? 'selected' : '' }}>Seleccione</option>
					
					@foreach($comisiones as $nombre => $valores)
						<option value="{{ $nombre }}" {{ old('comision') == $nombre ? 'selected' : '' }}>
							{{ $nombre }} ({{ $valores['percentage'] }}% 
							@if($valores['fixed'] > 0) 
								+ ${{ number_format($valores['fixed'], 2) }}
							@endif)
						</option>
					@endforeach
				</select>
			</div>

			
			<!--<div class="col-lg-3 mb-2">
				<label>{{ _lang('Tipo de venta') }}</label>
				<select class="form-control  " required name="comision">
					<option selected value="">Seleccione</option>
					<option value="Camiones">{{ _lang('Camiones'

								 ) }}</option>
					<option value="Motos enteras">{{ _lang('
								 Motos enteras'
								) }}</option>
					<option value="Ruedas">{{ _lang('ruedas') }}</option>
					<option value="Motores">{{ _lang('Motores') }}</option>
					<option value="Mercado Libre">{{ _lang('Mercado Libre') }}</option>
					<option value="Reventa">{{ _lang('Reventa') }}</option>
					<option value="Lote">{{ _lang('Lote') }}</option>
					<option value="Venta normal">{{ _lang('Venta normal') }}</option>

				<option value="Venta menos a 30000">{{ _lang('Venta menos a 30000') }}</option>


				</select>
			</div>-->

			<div class="col-md-4 d-none">
			  <div class="form-group">
				<label class="control-label">{{ _lang('Related To') }}</label>
				<select class="form-control select2 " data-selected="{{ isset($_GET['related_to']) ? $_GET['related_to'] : 'contacts' }}" name="related_to" id="related_to">
				   <option selected value="contacts">{{ _lang('Customer') }}</option>
				   <option value="projects">{{ _lang('Project') }}</option>
				</select>
			  </div>
			</div>


			{{-- <div class="col-md-2 py-4">
				<div class="form-group">

					<div class="form-check">
						<input class="form-check-input" name="desarmar" type="checkbox" value="0" id="flexCheckDefault">
						<label class="form-check-label" for="flexCheckDefault">
						  No desarmar
						</label>
					  </div>
				</div>
			</div> --}}
			<div class="col-md-2 ">
				<div class="form-group">
					<label class="control-label">{{ _lang('Prioridad de desarme') }}</label>
					<select class="form-control" name="prioridad_desarmar" id="prioridad_desarmar">
						<option value="alta" {{ old('prioridad_desarmar') == 'alta' ? 'selected' : '' }}>{{ _lang('alta') }}</option>
						<option value="normal" {{ old('prioridad_desarmar') == 'normal' || old('prioridad_desarmar') === null ? 'selected' : '' }}>{{ _lang('normal') }}</option>
						<option value="baja" {{ old('prioridad_desarmar') == 'baja' ? 'selected' : '' }}>{{ _lang('baja') }}</option>
					</select>
				</div>
			</div>

				<div class="col-md">
				<div class="form-group">
					<label class="control-label">{{ _lang('Posible Fecha de entrega a cliente') }}</label>
					<input type="date" class="form-control" name="fecha_entrega_posible" value="{{ old('fecha_entrega_posible') }}" required>
				</div>
			</div>

			<div class="col-md ">
				<div class="form-group">
					<label class="control-label">{{ _lang('Fecha de entrega') }}</label>
					<input type="date" class="form-control" name="fecha_entrega" value="{{ old('fecha_entrega') }}">
				</div>
			</div>

			<div class="col-md-6 {{ $ve }}">
				<div class="form-group">
					<label class="control-label">{{ _lang('Retiro') }}</label>
					<select class="form-control select2" name="retiro" id="retiro">
						<option value="0" {{ old('retiro') == '0' || old('retiro') === null ? 'selected' : '' }}>Seleccionar</option>
					<option value="1" {{ old('retiro') == '1' ? 'selected' : '' }}>{{ _lang('Retirado') }}</option>
					<option value="2" {{ old('retiro') == '2' ? 'selected' : '' }}>{{ _lang('Enviado') }}</option>
					</select>
				</div>
			</div>

			<div class="col-md-4 {{ $ve }}">
				<div class="form-group">
					<label class="control-label">{{ _lang('Entregado a') }}</label>
					<input type="text" name="entregado_a" value="{{ old('entregado_a') }}" class="form-control">
				</div>
			</div>

			<div class="col-md-4 {{ $ve }}">
				<div class="form-group">
					<label class="control-label">{{ _lang('Entregado por') }}</label>
					<select class="form-control select2" name="entregado_por" id="entregado_por">
						<option value="" {{ old('entregado_por') === null || old('entregado_por') === '' ? 'selected' : '' }}>{{ _lang('Seleccionar') }}</option>
						@foreach($users as $u)
							<option value="{{ $u->id }}" {{ old('entregado_por') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
						@endforeach
					</select>
				</div>
			</div>
			<div class="col-md-4 {{ $ve }}">
				<div class="form-group">
					<label class="control-label">{{ _lang('Ubicación') }}</label>
					<input type="text" name="ubicacion" class="form-control" value="{{ old('ubicacion') }}">
				</div>
			</div>

			<div class="col-md-4 d-none" id="contacts">
			  <div class="form-group">
				<a href="{{ route('contacts.create') }}" data-select="client_id" data-reload="false" data-title="{{ _lang('Add Client') }}" class="ajax-modal select2-add"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>
				<label class="control-label">{{ _lang('Select Client') }}</label>
				<select data-placeholder="{{ _lang('Buscar por Dni o nombre...') }}" class="form-control select2-ajax" data-value="id" data-display="contact_name" data-display2="dni_cuit"
						data-table="contacts" data-where="101" name="client_id" id="client_id" required>
						{{--  <option value="">{{ _lang('Escriba el nombre o dni del cliente...') }}</option> --}}
				</select>
			  </div>
			</div>

		<div class="col-md-12">
					<div class="form-group">
<br>
						<label class="control-label" style="color: black;"><strong>Productos en vehiculo</strong></label> </div></div>

			<div class="col-12 " style="background-color: #ffa5a5">
				<div class="row">


			{{-- @if($idCar || !$idProduct) --}}
<div class="col-md-6">
					<div class="form-group">
						{{--<a href="{{ route('vehiculo.create') }}" data-reload="false" data-title="{{ _lang('Add Supplier') --}}
						{{--}}" --}}
						{{--class="ajax-modal-2 select2-add"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>--}}

						<label class="control-label">{{ _lang('Vehiculo') }}(Estados: BD / APTO / No Apto Autorizado / Compactado -> Debe colocar observacion)</label>
						<select class="form-control" name="car_id" id="car_id">
									</select>
							{{-- <select class="form-control select2-ajax" data-value="cars.id" data-display="IF(cars.company_id = 1, CONCAT('PM',COALESCE(tipo_vehiculo,''),'-',LPAD(cars.id, 10, '0')), CONCAT('PC',COALESCE(tipo_vehiculo,''),'-',LPAD(cars.id, 10, '0') ))"
								data-display2="IF(cars.idMarca_modelo > 0, marcas.marca , 'Sin marca')" data-display3="IF(cars.idMarca_modelo > 0,modelos.modelo, 'Sin modelo')"
								data-table="cars"
								data-where="11" name="car_id" id="car_id">
							<option value="">{{ _lang('- Select Car -') }}</option>
							--}}
							
							{{-- @forelse($vehiculos as $v)
							@if($v->idEstado !=1)
								<option {{old('car_id',$idCar ?? '') == $v->id? 'selected' :''}} value="{{
										$v->id}}">{{ $v->id.' '.
										($v->marca_modelo->marca->marca ??
										 '').' '.
										($v->marca_modelo->modelo->modelo ?? '') .' '. $v->siniestro}}</option>
							
							
							@endif
							@empty
							@endforelse --}}
							{{--</select> --}}
					</div>
				</div>
			{{-- @endif --}}

				{{--<div class="col-md-6">
				<div class="form-group select-product-container">
				@if (user_permission('item.create'))
    			<a id="productLink" class="btn btn-primary btn-xs ajax-modal select2-add" data-select="product" data-reload="false" data-title="{{ _lang('Add Product') }}" href="{{ route('item.create')
								}}"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>
				@endif				
				    	<input type="hidden" name="desamar_item" id="desamar_item" value="">
						<label class="control-label">{{ _lang('Producto en vehiculo (Listado Primario)') }}</label>
						<select class="form-control" data-value="id" data-display="item_name" 
								data-table="items" data-where="100" data-option = '' name="product" id="product">
							<option value="">{{ _lang('Select Product') }}</option>
						</select>
				 </div>
				</div> --}}
				
				<div class="col-md-6">
    <div class="form-group select-product-container mb-3 pb-2" style="border-bottom: 1px dashed #eee;">
        @if (user_permission('item.create'))
            <a id="productLink" class="btn btn-primary btn-xs ajax-modal select2-add" data-select="product" data-reload="false" data-title="{{ _lang('Add Product') }}" href="{{ route('item.create') }}"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>
        @endif				
        <input type="hidden" name="desamar_item" id="desamar_item" value="">
        <label class="control-label">{{ _lang('Producto en vehiculo (Listado Primario)') }}</label>
        <select class="form-control" data-value="id" data-display="item_name" 
                data-table="items" data-where="100" data-option = '' name="product" id="product">
            <option value="">{{ _lang('Select Product') }}</option>
        </select>
    </div>
    <div class="form-group select-product-container">
        <label class="control-label">{{ _lang('Producto en vehiculo (Listado Secundario)') }}</label>
        <select class="form-control" data-value="id" data-display="item_name" 
                data-table="items" data-where="100" data-option = '' name="product1" id="product1">
            <option value="">{{ _lang('Select Product') }}</option>
        </select>
    </div>
</div>
				
				
			</div>
		</div>
	@if(!$idCar || !$idProduct)
<div class="col-md-12">
					<div class="form-group">
<br>
						<label class="control-label" style="color: black;"><strong>Productos en stock</strong></label> </div></div>
				<div class="col-md-12" style="background-color: #faff7e;">
					<div class="form-group select-product-container">
						<a href="{{ route('products.create') }}?modalInStock=1" data-reload="false" data-title="{{
								_lang('Add Product') }}" class="ajax-modal select2-add"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>
						<label class="control-label">{{ _lang('Productos') }}</label>
						<select data-placeholder="{{ _lang('Buscar por IdProducto, Interno, Items name o marca-modelo...') }}" class="form-control select2-ajax" data-value="products.id"
								data-display="items.item_name"
								data-display2="IF(products.marca_modelo > 0, marcas.marca , 'Sin marca')" data-display3="IF(products.marca_modelo > 0,modelos.modelo, 'Sin modelo')"
								data-table="products" data-where="9"  name="service" id="service">
								{{--<option value="">{{ _lang('Select Product') }}</option>--}}
							{{--<option value="{{$item->product->id}}">{{ $item->item_name}}</option>--}}
							@if ($idProduct)
							<option selected value="{{$item->id}}">{{ $item->item->item_name}}</option>
							@endif
							

						</select>
					</div>
				</div>


			@endif
			

			<div class="col-md-3">
				<label class="" for="companySelect">Empresa</label>
				<select id="company_id_s" disabled class="form-control">

					{{ list_company_entrar() }}
                
				</select>
				<input type="hidden" name="company_id" id="company_id">
				
			</div>

			<div class="col-md-3 py-4">
				<div class="form-check">

					<input type="checkbox" id="is_usd" name="is_usd" class="form-check-input" value="1">
					<label class="form-check-label" for="is_usd">Monto en usd</label>

				</div>

				
			</div>

			<div class="col-md-3">
				<div class="form-group">
					<label for="tasa_usd">Tasa Usd</label>
					<input type="number" class="form-control" step="0.01" id="tasa_usd" name="tasa">
				</div>
				
			</div>

			{{--<div class="col-md-6">--}}
				{{--<div class="form-group select-product-container">--}}
					{{--<a href="{{ route('products.create') }}" data-reload="false" data-title="{{ _lang('Add Product') }}" class="ajax-modal select2-add"><i class="ti-plus"></i> {{ _lang('Add New') }}</a>--}}
					{{--<label class="control-label">{{ _lang('Select Product') }}</label>--}}
					{{--<select class="form-control select2-ajax" data-value="id" data-display="item_name" data-table="items" data-where="2" name="product" id="product">--}}
						{{--<option value="">{{ _lang('Select Product') }}</option>--}}
					{{--</select>--}}
				{{--</div>--}}
			{{--</div>--}}

			<!--Order table -->
			@php $currency = currency(); @endphp

			<div class="col-md-12">
				<div class="table-responsive">
					<table id="order-table" class="table table-bordered">
						<thead>
							<tr>
								<th>Id_Producto / Nro Oblea</th>
								<th>{{ _lang('Name') }}</th>
								<th>{{ _lang('Description') }}</th>
								<th class="text-center wp-100">{{ _lang('Quantity') }}</th>
								<th class="text-right">{{ _lang('Unit Cost').' $/usd' }}</th>
								
								<th class="text-right">{{ _lang('Sub Total').' $/usd' }}</th>
								<th class="text-right">{{ _lang('USD convertidos').' '.$currency }}</th>
								<th class="text-right">Nro interno</th>
								<th class="text-center">{{ _lang('Action') }}</th>
							</tr>
						</thead>
						<tbody>
						</tbody>
						<tfoot class="tfoot active">
							<tr>
								<th>{{ _lang('Total') }}</th>
								<th></th>
								<th></th>
								<th class="text-center" id="total-qty">0</th>
								<th></th>
								<th class="text-right" id="total">0.00</th>
								<th class="text-right"></th>
								<th class="text-center"></th>
								<th class="text-center"></th>
								<input type="hidden" name="product_total" id="product_total" value="0">
								<input type="hidden" name="tax_total" id="tax_total" value="0">
							</tr>
						</tfoot>
					</table>

					<table class="table table-striped d-none">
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
				<textarea class="form-control" rows="4" name="note">{{ old('note') }}</textarea>
			  </div>
			</div>

			<div class="col-lg-3 mb-2">
				<label>{{ _lang('Revendedores') }}</label>
				<select class="form-control select2 select-filter" name="revendedor">
					<option value="">{{ _lang('Revendedores') }}</option>
					{{ create_option('users','id',['name','email'],'',array('role_id=' => $rol_revendedor)) }}
				</select>
			</div>

			<div class="col-md-12" id="saldo-cc-container" style="display:none;">
				<div class="form-check">
					<!--<input type="checkbox" name="usar_saldo_cuenta_corriente" id="usar_saldo_cc" class="form-check-input" value="1">-->
					<label class="form-check-label" for="usar_saldo_cc">
						{{ _lang('Saldo de cuenta corriente') }}
						(Saldo disponible: <span id="saldo-cc-disponible">$0.00</span>)
					</label>
				</div>
			</div>

			<div class="col-md-12">
			  <div class="form-group">
				<button id="btn-submit" type="submit" class="btn btn-primary">{{ _lang('Save') }}</button>
				<input type="hidden" name="nro_interno_tmp" id="nro_interno_tmp" value="">
			  </div>
			</div>
		</div>
	  </form>
	</div>
  </div>
 </div>
</div>


<select class="form-control d-none" id="tax-selector">
	@foreach(App\Tax::where("company_id",company_id())->get() as $tax)
		<option value="{{ $tax->id }}" data-tax-type="{{ $tax->type }}" data-tax-rate="{{ $tax->rate }}">{{ $tax->tax_name }} - {{ $tax->type =='percent' ? $tax->rate.' %' : $tax->rate }}</option>
	@endforeach
</select>


 <div class="modal fade" id="itemCreateModal" tabindex="-1" aria-labelledby="itemCreateModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryCreateModalLabel">Crear Items</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
            </div>
            <form id="miFormulario" name="miFormulario" class="was-validated" action="{{ route('item.store') }}" method="post">
                @csrf
                <div class="modal-body">
				<div class="alert alert-danger print-error-msg" style="display:none">
					<ul></ul>
				</div>
				<div class="col-lg-12 mb-3">
						<label for="item_name" class="form-label">{{ _lang('Product Name') }}</label>
                        <input type="text" name="item_name" id="item_name" required class="form-control" value="{{old('item_name')}}">
                        @error('item_name')
                        <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
				</div>	
			  <input type="hidden" id="item_type" name="item_type" value="product" />
			  <input type="hidden" id="company_id" name="company_id" value="{{ company_id() }}" />
			  <input type="hidden" id="activo" name="activo" value="si" />
			</div>	
                <div class="modal-footer">
                    <button class="btn btn-primary"> Actualizar <i class="bi bi-check"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('js-script')
<script src="{{ asset('public/backend/plugins/bootstrap-select/js/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('public/backend/assets/js/invoice/create.js?v=1.4') }}"></script>

<script>
    let car = $('#car_id');
    let product = $('#product');
    let product1 = $('#product1');

	let is_usd = $('#is_usd');
	var importadoIds = ['11156', '11628'];

	$(document).ready(function() {
        $('#acciones').select2({
            allowClear: true,
            placeholder: $('#acciones').data('placeholder') 
        });
		
				
		let idCar = "{{ $idCar ?? '' }}";
		let nombreCar = "{{ ($vehiculos->id ?? '') .' '. ($vehiculos->marca_modelo->marca->marca ?? '').' '. ($vehiculos->marca_modelo->modelo->modelo ?? '') }}"; 
		let $selectCar = $('#car_id');
					
			if (idCar !== '' && idCar !== null) {
				//console.log(nombreCar);
				let nuevaOpcion = new Option(nombreCar, idCar, true, true);
				$selectCar.append(nuevaOpcion).trigger('change.select2');
				setTimeout(function() {
					$('#car_id').trigger('change');
				}, 2000); // Executes after 2 seconds
							
			} else {
				$selectCar.val(null).trigger('change.select2');
			}
    });

	is_usd.change(function () {
		if(is_usd.is(':checked')){
            $('#tasa_usd').prop('disabled',false);
        }else{
            $('#tasa_usd').prop('disabled',true);
        }
		checkSaldoAFavor();
	})
	function checkSaldoAFavor() {
		let clientId = $('#client_id').val();
		if (!clientId) {
			$('#saldo-cc-container').hide();
			$('#usar_saldo_cc').prop('checked', false);
			return;
		}
		let isUsd = $('#is_usd').is(':checked');
		$.ajax({
			url: '{{ url("cuenta_corriente") }}' + '/' + clientId + '/resumen',
			dataType: 'json',
			success: function(data) {
				let saldo = isUsd ? data.saldo_actual_usd : data.saldo_actual_peso;
				if (saldo < 0) {
					let disponible = Math.abs(saldo);
					let currency = isUsd ? 'USD' : 'ARS';
					$('#saldo-cc-disponible').text(currency + ' ' + disponible.toFixed(2));
					$('#saldo-cc-container').show();
				} else {
					$('#saldo-cc-container').hide();
					$('#usar_saldo_cc').prop('checked', false);
				}
			}
		});
	}

	$('#client_id').change(checkSaldoAFavor);

	let interval = setInterval(habilitarBtn, 300);
	function habilitarBtn(){
		let btn = $('#btn-submit');
		let company = $('#company_id').val();
		if(company > 0) {
			btn.prop('disabled', false);
			clearInterval(interval);
			console.log('b')
		}else{
			btn.prop('disabled', true);
			// console.log('c')
		}
	}
	
	
	if (car.val() != '') {
    var carId = car.val();
	var isImportado = importadoIds.includes(carId);

    $('#product').prop('data-idCar', carId);
    $('#product1').prop('data-idCar', carId);

    product.data('option', 'products.car_id = ' + carId);
    product1.data('option', 'products.car_id = ' + carId);

    var display2 = (typeof product.data('display2') !== "undefined") ? "&display2=" + product.data('display2') : "";
    var display3 = (typeof product.data('display3') !== "undefined") ? "&display3=" + product.data('display3') : "";

    var p1_display2 = (typeof product1.data('display2') !== "undefined") ? "&display2=" + product1.data('display2') : "";
    var p1_display3 = (typeof product1.data('display3') !== "undefined") ? "&display3=" + product1.data('display3') : "";

    var menuParam = isImportado ? 'importado' : 'primario';

    product.select2({
        placeholder: 'Buscar ...',
        allowClear: true,
        ajax: {
            url: _url + '/ajax/get_table_data?table=' + product.data('table') + 
                 '&value=' + product.data('value') +
                 '&display=' + product.data('display') + display2 + display3 + 
                 '&where=' + product.data('where') +
                 '&car_id=' + carId +
                 '&menu=' + menuParam +
                 '&option=products.car_id = ' + carId,
            delay: 250,
            dataType: 'json',
            processResults: function (data) {
                return { results: data };
            }
        }
    });

    if (isImportado) {
        product1.prop('disabled', true);
        product1.val(null).trigger('change');
    } else {
        product1.prop('disabled', false);
        product1.select2({
            placeholder: 'Buscar ...',
            allowClear: true,
            ajax: {
                url: _url + '/ajax/get_table_data?table=' + product1.data('table') + 
                     '&value=' + product1.data('value') +
                     '&display=' + product1.data('display') + p1_display2 + p1_display3 + 
                     '&where=' + product1.data('where') +
                     '&car_id=' + carId +
                     '&menu=secundario' +
                     '&option=products.car_id = ' + carId,
                delay: 250,
                dataType: 'json',
                processResults: function (data) {
                    return { results: data };
                }
            }
        });
    }
    
    $('#productLink').removeClass('d-none');
    setTimeout(function() {
        $('#car_id').trigger('change');
    }, 2000); // Se ejecuta después de 2 segundos
    
} else {
    $('#productLink').addClass('d-none');
}


car.change(function() {
    var carId = $(this).val();
	var isImportado = importadoIds.includes(carId);
    if (carId != '') {
        $('#productLink').removeClass('d-none');

        $('#product').prop('data-idCar', carId);
        $('#product1').prop('data-idCar', carId);

        product.prop('data-option', 'products.car_id = ' + carId);
        product1.prop('data-option', 'products.car_id = ' + carId);

        var display2 = (typeof product.data('display2') !== "undefined") ? "&display2=" + product.data('display2') : "";
        var display3 = (typeof product.data('display3') !== "undefined") ? "&display3=" + product.data('display3') : "";

        var p1_display2 = (typeof product1.data('display2') !== "undefined") ? "&display2=" + product1.data('display2') : "";
        var p1_display3 = (typeof product1.data('display3') !== "undefined") ? "&display3=" + product1.data('display3') : "";

        limpiarItems(carId);

        var menuParam = isImportado ? 'importado' : 'primario';

        product.select2({
            placeholder: 'Buscar...',
            allowClear: true,
            ajax: {
                url: _url + '/ajax/get_table_data?table=' + product.data('table') + 
                     '&value=' + product.data('value') +
                     '&display=' + product.data('display') + display2 + display3 + 
                     '&where=' + product.data('where') +
                     '&car_id=' + carId +
                     '&menu=' + menuParam + 
                     '&option= products.car_id = ' + carId,
                delay: 250,
                dataType: 'json',
                processResults: function (data) {
                    return { results: data };
                }
            }
        });

        if (isImportado) {
            product1.prop('disabled', true);
            product1.val(null).trigger('change');
        } else {
            product1.prop('disabled', false);
            product1.select2({
                placeholder: 'Buscar...',
                allowClear: true,
                ajax: {
                    url: _url + '/ajax/get_table_data?table=' + product1.data('table') + 
                         '&value=' + product1.data('value') +
                         '&display=' + product1.data('display') + p1_display2 + p1_display3 + 
                         '&where=' + product1.data('where') +
                         '&car_id=' + carId +
                         '&menu=secundario' + 
                         '&option= products.car_id = ' + carId,
                    delay: 250,
                    dataType: 'json',
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            });
        }

    } else {
        $('#productLink').addClass('d-none');
        product.prop('disabled', false).val(null).trigger('change');
        product1.prop('disabled', false).val(null).trigger('change');
    }
});
	


	$('.select2-ajax').on('change',function (e) {
	
	if ($(this).prop('id') == 'car_id') {
    if ($(this).val()) { 
        $.ajax({
            url: _url + '/vehiculo/get-company/' + $(this).val(),
            async: false,
            dataType: 'json',
            success: function(data) {
                $('#service').data('company', data.company);
                $('#car_id').data('company', data.company);
                $('#company_id').val(data.company);
                $('#company_id_s').val(data.company);
            },
            error: function(error) {
                console.log('Error: Al cargar empresa');
            }
        });
    }
}


	if($(this).prop('id') == 'service') {
	if ($(this).val()) { 
		$.ajax({
			url :_url + '/products/get-company/'+$(this).val(),
			async: false,
			dataType: 'json',
			success: function(data) {
				$('#service').data('company', data.company);
				$('#car_id').data('company', data.company);
				//console.log(car.data('company'));
				$('#company_id').val( data.company);
				$('#company_id_s').val( data.company);
			},
			error: function(error) {
				// console.log('Error: Al cargar empresa' )
			}
		});
	}
	}
})


			function limpiarItems(nro_interno) {
				return;
				$('#nro_interno_tmp').val("");
                 if (nro_interno > 0) {
                    $.ajax({
                        url: "{{ url('vehiculo/utilizadas-pieza') }}" + "/" + nro_interno,
                        dataType: 'json',
                        success: function(res) {
                            let selected =res.pieza_listas[0].seleccionados;
                            if (selected){
								$('#nro_interno_tmp').val(selected);
                            }
                           
                        }
                    });

                }
            }



			  $('#form_create').on('submit', function(e) {
				let product_total = parseFloat($("#product_total").val());
				const product_total_ = parseFloat(product_total); // Intenta convertir a número

				if (Number.isNaN(product_total_)) { // Verifica si NO es NaN
						e.preventDefault();
						//alert("Precio de Producto no pueden tener un valor menor 0");
						if (typeof $.toast !== 'undefined') {$.toast({ position: 'top-right', text: 'Precio de Producto no pueden tener un valor menor 0', icon: 'error' });}
              			return false; //for old browsers 
				} 

				 if (validar_summary() === false) {
					e.preventDefault();
						//alert("Producto no pueden tener valor 0");
						if (typeof $.toast !== 'undefined') {$.toast({ position: 'top-right', text: 'Producto no pueden tener valor 0', icon: 'error' });}
              			return false; //for old browsers 
    			}
    //$(this).submit(); 
    //you don't have to submit manually if you didn't prevent the default event before*/

              });

function validar_summary() {
    let valido = true;
	let product_total=0;
    $("#order-table > tbody > tr").each(function (index, obj) {
        product_total = parseFloat($(this).find(".input-sub-total").val());
		if (product_total==0){
				valido = false;
		}
    });
	return valido;
    
}
	
	$(document).on('change', '#product, #product1', function() {
    var $this = $(this);
    var product_id = $this.val();
    
    if (product_id == '') {
        return;
    }
    let InternoVehiculo = $('#car_id option:selected').val();
	
	var isImportado = importadoIds.includes(InternoVehiculo);

	if (!isImportado) {
    // Validar si el producto ya fue agregado en la tabla de órdenes
		if ($("#order-table > tbody > #product-" + InternoVehiculo + product_id).length > 0) {
			if (typeof $.toast !== 'undefined') {
				$.toast({ 
					position: 'top-right', 
					text: 'Producto ya se encuentra agregado', 
					icon: 'error' 
				});
			}
			// Limpiamos el selector que causó el duplicado para que el usuario pueda volver a buscar
			$this.val("").trigger('change.select2');
			return;		
		}
	}
	  

    let textoVehiculo = $('#car_id option:selected').text();
    let textoPieza    = $this.find('option:selected').text();

    let product_data = {
        id: InternoVehiculo + product_id,
        item_name: textoPieza,
        marca_modelo: textoVehiculo,
        item_id: product_id
    };
	
   let maxCantidad = isImportado ? 100 : 1;
   let esBloqueado = isImportado ? '':'readonly style="background-color: #eee; cursor: not-allowed;"';

    
    var unit_cost = 1;
    var sub_total = 1;

    let product_row = `
        <tr id="product-${product_data.id}">
            <td></td>
            <td><b>${product_data.item_name} ${product_data.marca_modelo}</b></td>
            <td class="description">
                <input type="text" name="product_new_description[]" class="form-control input-description" value="">
            </td>
            <td class="text-center quantity">
                <input type="text" value="1" name="quantity_new[]" min="1" class="form-control input-quantity text-center" max="${maxCantidad}"  ${esBloqueado} >
            </td>
            <td class="text-right unit-cost">
                <input type="text" name="unit_new_cost[]" data-id="${product_data.id}" onChange="monto_en_usd(this, ${product_data.id})" class="form-control input-unit-cost text-right" value="${unit_cost.toFixed(2)}">
            </td>
            <td class="text-right sub-total">
                <input type="text" name="sub_new_total[]" class="form-control input-sub-total text-right" value="${sub_total.toFixed(2)}" readonly>
            </td>
            <td class="text-right usd">
                <input disabled id="usd_monto-${product_data.id}" type="text" class="form-control input-usd text-right">
            </td>
            <td>${InternoVehiculo}</td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-xs remove-product"><i class='fa fa-trash'></i></button>
            </td>
            <input type="hidden" name="product_new_id[]" value="-1">
            <input type="hidden" name="product_new_interno[]" value="${InternoVehiculo}">
            <input type="hidden" name="product_new_items_id[]" value="${product_data.item_id}">
            <input type="hidden" name="product_new_tax[]" class="input-product-tax" value="0">
        </tr>`;

    $("#order-table > tbody").append(product_row);
    update_summary();

    // Opcional: Limpiar el selector tras agregarlo para permitir una nueva selección
    $this.val("").trigger('change.select2');
});

$(document).on('input', '.input-quantity', function() {
    var max = parseInt($(this).attr('max'));
    var val = parseInt($(this).val());
    
    if (!isNaN(val) && val > max) {
        $(this).val(max);
        
        // Opcional: Puedes disparar el evento 'change' aquí si tienes fórmulas que recalculen subtotales
        $(this).trigger('change'); 
    }
});


car.select2({
    placeholder: 'Seleccione o busque por número interno...',
    minimumInputLength: 0, // Permite cargar los 30 primeros sin escribir nada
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
                tipo: 'interno',
                q: params.term || '' // Si no escribe nada, envía vacío
            };
        },
        processResults: function (data) {
            return { results: data.results };
        }
    },
     templateSelection: function (data) {
        if (data.element) {
            const ignoredKeys = ['id', 'text', 'selected', 'disabled', 'element', '_resultId', 'title'];
            Object.keys(data).forEach(function (key) {
                if (!ignoredKeys.includes(key) && data[key] !== null && data[key] !== undefined) {
                    $(data.element).attr('data-' + key, data[key]);
                }
            });
        }
        return data.text;
    }
});


</script>
@endsection