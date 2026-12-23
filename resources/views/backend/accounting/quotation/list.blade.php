@extends('layouts.app')

@section('content')
<style type="text/css">
#quotation-table td:nth-child(5){
	text-align: center !important;
}

 </style>
<div class="row">
	<div class="col-12">
	
		<div class="card mt-2">
			<span class="d-none panel-title">{{ _lang('Quotation List') }}</span>

			<div class="card-body">
			<div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
					<span class="text-muted small text-uppercase fw-bold me-1">Estados:</span>
					
					<!--<span class="badge rounded-pill bg-warning text-dark px-2.5 py-1 fw-bold">Pendiente / Sin Estado</span>-->
					<span class="badge rounded-pill px-2.5 py-1 fw-bold" style="background-color: #FFFACD;">Pendiente / Sin Estado</span>
					<span class="text-muted small">&rarr;</span>
					<span class="badge rounded-pill px-2.5 py-1 fw-bold" style="background-color: #FFD54F;">Estado Apto del Vehiculo</span>
					<span class="text-muted small">&rarr;</span>
					<span class="badge rounded-pill bg-success text-white px-2.5 py-1 fw-bold">Convertido</span>
					<span class="text-muted small">&rarr;</span>
					<span class="badge rounded-pill px-2.5 py-1 fw-bold" style="background-color: #D2B48C; color: white;">Anulado</span>
				</div>
				
				
				<!--	$(row).css('background-color', '#FFD54F');
					} else {
						$(row).css('background-color', '#FFFACD');
					}-->
				
			  @php $currency = currency() @endphp
			  <div style="width: 100%; padding-left: -10px;">
							<div class="table-responsive dt-responsive"> 
			  <table id="quotation-table" class="table table-bordered">
				<thead>
				  <tr>
					<th>{{ _lang('Nro reserva') }}</th>
					<th>{{ _lang('Quotation Date') }}</th>
					<th>{{ _lang('Quotation To') }}</th>
					<th class="text-right">{{ _lang('Grand Total') }}</th>
					<th class="text-right">{{ _lang('Interno') }}</th>
					<th class="text-right">{{ _lang('Marca') }}</th>
					<th class="text-right">{{ _lang('Modelo') }}</th>
					<th class="text-right">{{ _lang('Estado Pago') }}</th>
					<th class="text-right">{{ _lang('Estado Reserva') }}</th>
					<th class="text-center">{{ _lang('Action') }}</th>
				  </tr>
				</thead>
				<tbody>
				</tbody>
			  </table>
			  	</div>
			</div>
			</div>
		</div>
	</div>
</div>

@endsection

@section('js-script')
<script>
	$(function() {
		const estadosAutorizados = @json($autorizados);
		
		$('#quotation-table thead tr').clone(true).appendTo('#quotation-table thead');
            $('#quotation-table thead tr:eq(1) th').each(function(i) {
                var title = $(this).text(); //es el nombre de la columna
                if (i != 3 && i != 9) {
					
					
					
						if (i == 7) {
							
								$(this).html(`
									<select id="estado_pago" class="form-control select2 filtros"
										data-placeholder="{{ _lang('Invoice Status') }}"
										data-close-on-select="false"
										name="status[]" multiple="multiple">
										<option value="Unpaid">{{ _lang('Unpaid') }}</option>
										<option value="Paid">{{ _lang('Paid') }}</option>
										<option value="Partially_Paid">{{ _lang('Partially Paid') }}</option>
										<option value="Canceled">{{ _lang('Canceled') }}</option>
									</select>
								`);
								
							const aplicarFiltroStatus = function () {
								let valores = $('#estado_pago').val() || [];
								let keyword = valores.length > 0 ? JSON.stringify(valores) : '';

								if (quotation_table.column(i).search() !== keyword) {
									quotation_table.column(i).search(keyword).draw();
								}
							};

							$('#estado_pago')
								.select2({ width: '100%' })
								.on('select2:close', aplicarFiltroStatus)
								.on('select2:unselect', function () {
									// Si borró un tag con la 'x' estando cerrado, actualiza al instante
									if (!$(this).data('select2')?.isOpen()) {
										aplicarFiltroStatus();
									}
								});
							
					}else if (i == 8) {
							$(this).html(`
								<select id="filtro_quotations_status" class="form-control select2" name="quotations_status">
									<option value="">{{ _lang('Todos') }}</option>
									<option value="Pendiente">{{ _lang('Pendiente') }}</option>
									<option value="Anulado">{{ _lang('Anulado') }}</option>
									<option value="Convertido">{{ _lang('Convertido') }}</option>
								</select>
							`);

							$('#filtro_quotations_status')
								.select2({ width: '100%' })
								.on('change', function () {
									let valor = $(this).val() || '';

									if (quotation_table.column(i).search() !== valor) {
										quotation_table.column(i).search(valor).draw();
									}
								});
					}else if(i == 1){
						$(this).html( '<input style="width:100%;" type="text" id="fecha_ingreso" name="fecha_ingreso" value="" class="form-control select-filter" placeholder="Search...'+title+'" />' );
					}else{
							$(this).html(
								'<input style="width:100%;" type="text" value="" class="form-control filtros" placeholder="Search...' +
								title + '" />');

							$('.filtros', this).on('change', function() {
								if (quotation_table.column(i).search() !== this.value) {

									quotation_table
										.column(i)
										.search(this.value)
										.draw();
								}

							});
					}
					
                } else {
						$(this).html('');
                }

            });
	
        var quotation_table = $('#quotation-table').DataTable({
				processing: true,
				serverSide: true,
				//responsive: false,
				//scrollX: true,
				orderCellsTop: true,
				fixedHeader: false,
				lengthChange: true,
				//stateSave: true,
				//autoWidth: false,
				//ordering: false,
				//searching: true,
			ajax: '{{ url('reservas/get_table_data') }}',
			"columns" : [
				{ data : "quotation_number", name : "quotation_number" },
				{ data : "quotation_date", name : "quotation_date" },
				{ data : "contact_name", name : "contact_name" },				
				{ data : "grand_total", name : "grand_total" },
				{ data : "car_id", name : "car_id" },
				{ data : "marca", name : "marca" },
				{ data : "modelo", name : "modelo" },
				{ data : "status", name : "status" },
				  { data: "quotations_status", name: "quotations_status" }, 
				{ data : "action", name : "action" },
			],
			createdRow: function (row, data) {
				var estado = data.quotations_status;
				var estadoVehiculo = data.vehiculo_estado;

				if (estado === 'Pendiente' || !estado || estado === '') {
					const esAutorizado = estadoVehiculo !== null 
						&& estadoVehiculo !== '' 
						&& estadosAutorizados.includes(Number(estadoVehiculo));

					if (esAutorizado) {
						$(row).css('background-color', '#FFD54F');
					} else {
						$(row).css('background-color', '#FFFACD');
					}
				} else if (estado === 'Convertido') {
					$(row).css('background-color', '#98FB98');
				} else if (estado === 'Anulado') {
					$(row).css({
						'background-color': '#D2B48C',
						'color': 'white'
					});
				}
			},
			dom: 'Bfrltip',
                buttons: [
				{
                    text: 'Reset Filter',
                    action: function(e, dt, node, config) {
                      /*   
						//$('#filtro_status').val(['Pendiente']).trigger('change');
							 */

							$('.filtros').val('');
							$('.select-filter').val(null).trigger('change.select2');
							$('#estado_pago').val(null).trigger('change.select2');
							quotation_table.search('').columns().search('').draw();
							/*quotation_table
								.search('')
								.columns().search('')
								.column(7).search(JSON.stringify(['Pendiente']))
								.draw();							*/
							
                      }
                }],
			lengthMenu: [[ 20, 50, 500, 1000 ], [20,50, 500, 1000 ]],	
			"bStateSave": true,
			"bAutoWidth":false,	
			"ordering": false,
			"language": {
				"decimal":        "",
				"emptyTable":     "{{ _lang('No Data Found') }}",
				"info":           "{{ _lang('Showing') }} _START_ {{ _lang('to') }} _END_ {{ _lang('of') }} _TOTAL_ {{ _lang('Entries') }}",
				"infoEmpty":      "{{ _lang('Showing 0 To 0 Of 0 Entries') }}",
				"infoFiltered":   "(filtered from _MAX_ total entries)",
				"infoPostFix":    "",
				"thousands":      ",",
				"lengthMenu":     "{{ _lang('Show') }} _MENU_ {{ _lang('Entries') }}",
				"loadingRecords": "{{ _lang('Loading...') }}",
				"processing":     "{{ _lang('Processing...') }}",
				"search":         "{{ _lang('Search') }}",
				"zeroRecords":    "{{ _lang('No matching records found') }}",
				"paginate": {
					"first":      "{{ _lang('First') }}",
					"last":       "{{ _lang('Last') }}",
					"next":       "{{ _lang('Next') }}",
					"previous":   "{{ _lang('Previous') }}"
				}
			} 
        });
		
		 $('#fecha_ingreso').daterangepicker({
            autoUpdateInput: false,
            locale: {
                format: 'YYYY-MM-DD',
                cancelLabel: 'Clear'
            }
        });

         $('#fecha_ingreso').on('change', function(e) {
            let val = $(this).val();
            quotation_table.columns(1).search(val ? val : '', true, false );
            quotation_table.draw();
        });
    
    
        $('#fecha_ingreso').on('apply.daterangepicker', function(ev, picker) {
                let daterango =(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
                    $(this).val(daterango);
                    quotation_table.columns(1).search(daterango);
                    quotation_table.draw();
            });

            $('#fecha_ingreso').on('cancel.daterangepicker', function(ev, picker) {
                $('#fecha_ingreso').val(null).trigger('change');    
        });
		
		    $('.dataTables_filter input')
    .unbind('keypress keyup input')
    .bind('change input', function (e) {
        if ($(this).val().length >= 3 && e.keyCode == 13) {
            table.search(this.value).draw();
        }
    });
  
  $('#quotation-table').on('processing.dt', function (e, settings, processing) {
    if (processing) {
       	inicioLoading();
    } else {
        closeLoading();
    }
});
		
		
    });
</script>
@endsection




