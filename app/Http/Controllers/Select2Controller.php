<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Contact;
use App\Product;
use App\Item;
use App\Cars;


class Select2Controller extends Controller
{

    public function __construct()
    {
        date_default_timezone_set(get_company_option('timezone', get_option('timezone', 'Asia/Dhaka')));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
	 
	  public function get_table_data(Request $request)
    {
		
		if ($request->get('where')=="999"){
			return self::SearchGeneral($request);
		}
		
		$permiso = match ($request->get('accion')) {
			'reserva' => 'permite_reserva',
			'stock'   => 'permite_cotizacion_stock',
			default   => ['permite_cotizacion'], // Por defecto: [6, 8]
		};
		
		if ($request->get('where')=="101"){
			return self::SearchCliente($request);
		}
		if ($request->get('where')=="9"){
			return self::SearchProducts($request);
		}
		if ($request->get('where')=="100"){
			return self::SearchItems($request, $permiso);
		}
		
        $companias_global= empty(session('cia')) ? company_id_arr() : company_id_arr(); company_id_arr();
        
        $data_where = array(
            '1' => array(), //general company Data
            '2' => array( 'item_type' => 'product'), //Item Type Product
            '3' => array('company_id' => company_id(), 'type' => 'income'), //Income Category
            '4' => array('company_id' => company_id(), 'type' => 'expense'), //Expense Category
            '5' => array('company_id' => company_id(), 'item_type' => 'service'), //Item Type Service
            '6' => array( 'staff_roles.name' => 'transportista'), //roles.
            '7' => array( 'staff_roles.name' => 'tramitador'), //roles.
            //8, // marca y modelo
            '9' => array('item_type' => 'product'), //Item Type Product Piezas $display_option
            '100' => array('item_type' => 'product','activo' => 'Si'), //Item Type Product Piezas $display_option
        );

        

        $table = $request->get('table');
        $value = $request->get('value');
        $display = $request->get('display');
        $display2 = $request->get('display2');
        $display3 = $request->get('display3') ?? '';
        $where = $request->get('where');
        $option = $request->get('option', false);
        $company = $request->get('company', false);

        $q = $request->get('q');
		
		if ($where == 11 && empty($display)) {
			$display  = "IF(cars.company_id = 1, CONCAT('PM', COALESCE(tipo_vehiculo, ''), '-', LPAD(cars.id, 10, '0')), CONCAT('PC', COALESCE(tipo_vehiculo, ''), '-', LPAD(cars.id, 10, '0')))";
			//$display2 = "IF(cars.idMarca_modelo > 0, marcas.marca, 'Sin marca')";
			//$display3 = "IF(cars.idMarca_modelo > 0, modelos.modelo, 'Sin modelo')";
			
			$display2 = "IF(cars.idMarca_modelo > 0, COALESCE(NULLIF(marcas.marca, ''), 'Sin marca'), 'Sin marca')";
			$display3 = "IF(cars.idMarca_modelo > 0, COALESCE(NULLIF(modelos.modelo, ''), 'Sin modelo'), 'Sin modelo')";
		}
		

        $display_option = "$display as text";
        if ($display2 != '') {
            $display_option = "CONCAT($display,' - ',$display2) AS text";
        }

        //IF(cars.company_id = 1, CONCAT('PM',products.tipo_vehiculo,'-',LPAD(cars.id, 7, '0')), CONCAT('PC-',tipo_vehiculo,'-',LPAD(cars.id, 7, '0') ))

        if ($display2 != '' && $display3 != '') {
            if ($where == 9) {
                $display_option = "CONCAT('Codigo ',products.id,' - interno : ',IF(cars.company_id = 1, CONCAT('PM',COALESCE(cars.tipo_vehiculo,''),'-',LPAD(cars.id, 7, '0')), CONCAT('PC',COALESCE(cars.tipo_vehiculo,''),'-',LPAD(cars.id, 7, '0') )),' - ', IFNULL(CONCAT('Motor :',nro_motor,' - ') ,''), ' ' ,$display,' - ',$display2,' - ',$display3) AS text";
            } else {
                $display_option = "CONCAT($display,' - ',$display2,' - ',$display3) AS text";
            }

        }
		
		
        //    dd($display_option);

        if ($where != '') {
            $result = DB::table($table)
                ->select("$value as id", DB::raw($display_option))
                ->where($display, 'LIKE', "$q%");


            if ($where == 6 || $where == 7) {


                return $result->join('staff_roles', 'users.role_id', '=', 'staff_roles.id')->where($data_where[$where])->get();
            } else if ($where == 8) {
                //dd($company);
                if ($company != 'undefined' && $company) {
                    $display_option .= ", IF(cars.company_id = " . $company . ", false, true) as disabled";
                }
                // $display_option .= ", IF(cars.company_id = 1, CONCAT('PM-',cars.id), CONCAT('PC-',cars.id)) as id";
                $result = DB::table($table)
                    ->select("$value as id", DB::raw($display_option));

                $display3 = $display3 == '' ? 'modelos.modelo' : $display3;
                // devolver vehiculo marca modelo
                return $result->leftJoin('marca_modelos', 'cars.idMarca_modelo', '=', 'marca_modelos.id')->leftJoin(
                    'marcas',
                    'marca_modelos.idMarca',
                    '=',
                    'marcas.id'
                )->leftJoin(
                        'modelos',
                        'marca_modelos.idModelo',
                        '=',
                        'modelos.id'
                    )->where(function ($q) {
                        $q->where('cars.idEstado', 5)->orwhere('cars.idEstado', 1)->orwhere('cars.idEstado', 6)->orwhere('cars.idEstado', 8);
                    })->where(function ($c) use ($display2, $display3, $q) {
                        $c->orWhere('marcas.marca', 'LIKE', "$q%")->orWhere('modelos.modelo', 'LIKE', "$q%")->orWhere('cars.id', 'LIKE', "%$q%");
                    })
                    //     ->where
                    // ($data_where[1])
                    ->get();
            } elseif ($where == 9) {


                if ($option && $option != 'undefined') {


                    return $result->whereRaw($option)->join('items', 'products.item_id', '=', 'items.id')->where('products.stock', 1)->where(function ($q) {
                        $q->where('products.estado', '!=', 'descompuesto')->orWhereNull('products.estado');
                    })->whereRaw('products.id NOT IN (SELECT quotation_items.product_id from quotation_items)')
                    // ->leftJoin('quotations_items', 'products.id', '!=', 'quotations_items.product_id')
                        ->leftJoin('marca_modelos', 'products.marca_modelo', '=', 'marca_modelos.id')->leftJoin(
                            'marcas',
                            'marca_modelos.idMarca',
                            '=',
                            'marcas.id'
                        )->leftJoin(
                            'modelos',
                            'marca_modelos.idModelo',
                            '=',
                            'modelos.id'
                        )->leftJoin('cars', 'cars.id', '=', 'products.nro_interno')    
                        ->where(function ($str) use ($display3, $display2, $q, $display) {
                            $str->orwhere($display, 'LIKE', "$q%");
                            $str->orwhere('products.nro_interno', 'LIKE', "$q%");
                            $str->orwhere('nro_motor', 'LIKE', "$q%");
                            $str->orwhere('products.id', '=', "$q%");
                        })->whereIn("products.company_id",$companias_global)->get();
                }

                if ($company != 'undefined' && $company) {
                   // $display_option .= ", IF(items.company_id = " . $company . ", false, true) as disabled";
                    $display_option .= ", IF(products.company_id = " . $company . ", false, true) as disabled";
                }

                $result = DB::table($table)
                    ->select("$value as id", DB::raw($display_option));
                return $result->where
                ('products.allCar', null)->join('items', 'products.item_id', '=', 'items.id')->where('products.stock', 1)->where(function ($q) {
                    $q->where('products.estado', '!=', 'descompuesto')->orWhereNull('products.estado');
                })
                    // ->where('products.car_id', null)
                    ->leftJoin('marca_modelos', 'products.marca_modelo', '=', 'marca_modelos.id')->leftJoin(
                        'marcas',
                        'marca_modelos.idMarca',
                        '=',
                        'marcas.id'
                    )->leftJoin(
                        'modelos',
                        'marca_modelos.idModelo',
                        '=',
                        'modelos.id'
                    )->leftJoin('cars', 'cars.id', '=', 'products.nro_interno')
                    ->where(function ($str) use ($display3, $display2, $q, $display) {
                        $str->orWhere(
                            'marcas.marca',
                            'LIKE',
                            "$q%"
                        )->orWhere
                            ('modelos.modelo', 'LIKE', "$q%")->orwhere($display, 'LIKE', "$q%");


                        $str->orwhere('products.nro_interno', 'LIKE', "$q%");
                        $str->orwhere('nro_motor', 'LIKE', "$q%");
                        $str->orwhere('products.id', '=', "$q%");
                    })->whereIn("products.company_id",$companias_global)->get();




            } elseif ($where == 10) {

                if ($company != 'undefined' && $company) {
                    $display_option .= ", IF(cars.company_id = " . $company . ", false, true) as disabled";
                }
                // $display_option .= ", IF(cars.company_id = 1, CONCAT('PM-',cars.id), CONCAT('PC-',cars.id)) as id";
                $result = DB::table($table)
                    ->select("$value as id", DB::raw($display_option));

                $display3 = $display3 == '' ? 'modelos.modelo' : $display3;
                // devolver vehiculo marca modelo
                return $result->leftJoin('marca_modelos', 'cars.idMarca_modelo', '=', 'marca_modelos.id')->leftJoin(
                    'marcas',
                    'marca_modelos.idMarca',
                    '=',
                    'marcas.id'
                )->leftJoin(
                        'modelos',
                        'marca_modelos.idModelo',
                        '=',
                        'modelos.id'
                    )->where(function ($q) {
                        $q->where('cars.idEstado', '!=', 5)->orwhere('cars.idEstado', '!=', 6)->orwhere('cars.idEstado', 8);
                    })->where(function ($c) use ($display2, $display3, $q) {
                        $c->orWhere($display2, 'LIKE', "$q%")->orWhere($display3, 'LIKE', "$q%")->orWhere('cars.id', 'LIKE', "%$q%");
                    })
                    //     ->where
                    // ($data_where[1])
                    ->get();


            } elseif ($where == 11) {
                //dd($company);
                if ($company != 'undefined' && $company) {
                    $display_option .= ", IF(cars.company_id = " . $company . ", false, true) as disabled";
                }
                // $display_option .= ", IF(cars.company_id = 1, CONCAT('PM-',cars.id), CONCAT('PC-',cars.id)) as id";
                $result = DB::table($table)
                    ->select("$value as id", DB::raw($display_option));

                $display3 = $display3 == '' ? 'modelos.modelo' : $display3;
                // devolver vehiculo marca modelo
                return $result->leftJoin('marca_modelos', 'cars.idMarca_modelo', '=', 'marca_modelos.id')->leftJoin(
                    'marcas',
                    'marca_modelos.idMarca',
                    '=',
                    'marcas.id'
                )->leftJoin(
                        'modelos',
                        'marca_modelos.idModelo',
                        '=',
                        'modelos.id'
                    )->where(function ($q) use ($companias_global,$permiso) {
						// Obtener los estados permitidos para Venta (los autorizados menos los deshabilitados)
						//$estadosVenta = array_diff(Cars::AUTHORIZED_TIPO_CARS, Cars::DISABLED_TIPO_CARS);
                        //$q->whereIn('cars.idEstado', $estadosVenta);
						$q->whereIn('cars.idEstado', Cars::getTiposAutorizados($permiso));
                        //$q->whereIn('cars.idEstado', [1,5,6,8,12]);
						$q->whereIn("cars.company_id",$companias_global);
                        //$q->where('cars.idEstado', 5)->orwhere('cars.idEstado', 6)->orwhere('cars.idEstado', 8);
                        //$q->where('cars.idEstado', 5)->orwhere('cars.idEstado', 1)->orwhere('cars.idEstado', 6)->orwhere('cars.idEstado', 8);
                    })->where(function ($c) use ($display2, $display3, $q) {
                        $c->orWhere('marcas.marca', 'LIKE', "$q%")->orWhere('modelos.modelo', 'LIKE', "$q%")->orWhere('cars.id', 'LIKE', "%$q%");
                    })
                    //     ->where
                    // ($data_where[1])
                    ->get();
            } elseif ($where == 101) {
                    return $result->whereIn("company_id",$companias_global)->orderBy("text")->get();
                    }
            else {

                return $result->where($data_where[$where])->orderBy("text")->get();
            }
        } else {
            $result = DB::table($table)
                ->select("$value as id", DB::raw($display_option))
                ->where(function($c) use ($q,$display,$display2) {
                    $c->where($display, 'LIKE', "%$q%");
                    if($display2 != '') {
                        $c->orWhere($display2, 'LIKE', "%$q%");
                    }
                })
                ->get();
        }
		
        return $result;
    }
	
	private function SearchCliente(Request $request)
{
    $search = $request->input('q');
    $companias_global = company_id_arr(); 
    
    if (empty($search)) {
        return Contact::query()
            ->select('id', DB::raw("CONCAT('[', IFNULL(dni_cuit, 'Sin DNI'), '] ', IFNULL(contact_name, 'Sin nombre')) AS text"))
			->where("activo",'=','Si')
            ->whereIn("company_id", $companias_global)
            ->orderBy('contact_name', 'ASC')
            ->limit(30)
            ->get();
    }
    
    
    $result = Contact::query()
        ->select(
            'id', 
            DB::raw("CONCAT('[', IFNULL(dni_cuit, 'Sin DNI'), '] ', IFNULL(contact_name, 'Sin nombre')) AS text")
        )
        ->where(function ($query) use ($search) {
            $query->where('dni_cuit', 'LIKE', '%' . $search . '%')
                  ->orWhere('contact_name', 'LIKE', '%' . $search . '%');
        })
        //->whereIn("company_id", $companias_global)
		->where("activo",'=','Si')
        ->orderBy('contact_name', 'ASC')
        ->get();
        
    return $result;
}
	
	
	private function SearchProducts(Request $request)
{
$search = $request->input('q');
$companias_global = company_id_arr(); 
//$company = company_id(); 
$company = count($companias_global) === 1 ? $companias_global[0] : company_id();


// Se actualiza el string SQL dinámico ya que ahora nro_interno puede ser 0
$rawText = "
    CONCAT(
        'IdProducto ', products.id, 
        IF(products.nro_interno >= 0 AND cars.id IS NOT NULL,
            CONCAT(
                ' - Interno : ',
                IF(cars.company_id = 1, 
                    CONCAT('PM', COALESCE(cars.tipo_vehiculo,''), '-', LPAD(cars.id, 10, '0')), 
                    CONCAT('PC', COALESCE(cars.tipo_vehiculo,''), '-', LPAD(cars.id, 10, '0'))
                )
            ),
            ' - Sin Vehículo Asociado'
        ), 
        ' - ', 
        items.item_name,
        IF(products.nro_interno >= 0 AND cars.motor_nro IS NOT NULL, 
            CONCAT(' - ', 'Motor : ', cars.motor_nro), 
            ''
        ), 
        IFNULL(CONCAT(' - ', marcas.marca), ''), 
        IFNULL(CONCAT(' / ', modelos.modelo), '')
    )
"; 

$selectArray = [
    'products.id',
    DB::raw("($rawText) AS text")
];

if (!empty($company) && $company !== 'undefined') {
    $selectArray[] = DB::raw("IF(products.company_id = " . intval($company) . ", false, true) as disabled");
}

$query = Product::query()
    ->select($selectArray)
    ->leftJoin('items', 'products.item_id', '=', 'items.id')
    ->leftJoin('marca_modelos', 'products.marca_modelo', '=', 'marca_modelos.id')
    ->leftJoin('marcas', 'marca_modelos.idMarca', '=', 'marcas.id')
    ->leftJoin('modelos', 'marca_modelos.idModelo', '=', 'modelos.id')
    
    // 1. REESTRUCTURACIÓN DEL LEFT JOIN CON CONDICIONES ESPECÍFICAS
    ->leftJoin('cars', function ($join) use ($companias_global) {
        $join->on('cars.id', '=', 'products.nro_interno')
             ->whereIn("products.company_id", $companias_global)
             ->where(function ($q) {
                 $q->where('products.nro_interno', '>=', 0)
                   ->orWhereNull('products.nro_interno');
             });
    })
    
    // 2. Filtros base de la tabla principal (products)
    ->whereNull('products.allCar')
    ->where('products.stock', 1)
    ->where(function ($q) {
        $q->whereNotNull('products.fecha_desarme_a_stock');
    });

// 3. Bloque de búsqueda condicional
if (empty($search)) {
    $result = $query->limit(50)
        ->groupBy('products.id')
        ->orderBy('products.id', 'ASC')
        ->get();
} else {
    $query->where(function ($str) use ($search) {
        $str->orWhere('marcas.marca', 'LIKE', "%$search%")
            ->orWhere('items.item_name', 'LIKE', "%$search%")
            ->orWhere('modelos.modelo', 'LIKE', "%$search%")
            ->orWhere('products.nro_interno', 'LIKE', "%$search%")
            ->orWhere('cars.motor_nro', 'LIKE', "%$search%")
            ->orWhere('products.id', 'LIKE', "%$search%");
    });
    
    $result = $query->groupBy('products.id')
        ->orderBy('products.id', 'ASC')
        ->get();
}

return $result;
   
}


public function SearchItems(Request $request, $permiso)
{
		$term = trim((string) $request->input('q', ''));
		$sinLimite = $request->boolean('sinlimite');
		$itemsFormateados = $this->searchProductos($term,
		(string) $request->input('menu', ''),
		$request->input('car_id',0), $sinLimite
		);
	return $itemsFormateados;
}

public function SearchItems_old(Request $request)
{
    $search = $request->input('q');
    $carId = $request->input('car_id');
    $currentId = $request->input('current_id');
    $menu = $request->input('menu',''); 
	$allCarValor = ($menu === 'secundario') ? 0 : 1;
	$sinLimite = $request->boolean('sinlimite'); // Convierte 'true'/1/'on' a true y 'false'/0/'' a false
	
    // 1. Creamos la consulta base
    $query = Item::query()
        ->select('id', 'item_name as text')
        ->where(function ($q) use ($currentId, $allCarValor,$menu) {
			if ($menu === 'importado'){
             $q->where('activo', 'Si')
			 ->where('importado',  'Si');
			}else{
				 $q->where('activo', 'Si')
				  ->where('allCar', $allCarValor);
				  //->where('importado', 'No');
				  
				/*$q->where('activo', 'Si')
				->where('allCar',  $allCarValor);*/
			}
			 
            $q->when($currentId, fn($query) => $query->orWhere('id', $currentId));
        });
    
    if (empty($search)) {
        $items = $query->orderBy('item_name', 'ASC')
            ->limit(30) 
            ->get(); 
    } else {
        $items = $query->where('item_name', 'LIKE', "%{$search}%")
            ->orderBy('item_name', 'ASC')
            ->get(); 
    }
     //  si 
	 
	 $menu = ($sinLimite==true) ? 'importado' : $menu;

     $productsInfo = $this->obtenerInfoProductos($items->pluck('id'), $carId, $menu);
     $itemsFormateados = $this->formatearItems($items, $productsInfo, $menu);

	return $itemsFormateados;
}


/**
 * Formatea los items aplicando las reglas de negocio
 */
private function formatearItems($items, $productsInfo, $menu = 'importado')
{
	
    return $items->map(function ($item) use ($productsInfo,$menu) {
        $mensaje = "";
        $disabledRow = false;
        
        $product = $productsInfo->get($item->id);

		if ($menu === 'importado'){
			$mensaje = '';
			$disabledRow = false;  
		}else{	
				if ($product) {
					$estado = $product->estado ?? '';   
					$id_producto = $product->idproducto ?? '';

					/* if ($estado === "Anulado") {
						$mensaje = " - $id_producto ($estado)";
						$disabledRow = true; 
					} else {
						$mensaje = " (id_prod: $id_producto)";
						$disabledRow = true;  
					} */
					
					if ($estado === "Anulado" || $estado === "Reservado") {
						$mensaje = " - $id_producto ($estado)";
						$disabledRow = true;
					} else {
						$mensaje = " (id_prod: $id_producto)";
						$disabledRow = true;
					}
					
				}	
		}	

        return [
            'id'       => $item->id,
            'text'     => $item->text . $mensaje,
            'disabled' => $disabledRow
        ];
    });
}


private function SearchGeneral(Request $request)
{
	
    $search       		= $request->input('q');
    $table        		= $request->input('table');        
    $value        		= $request->input('value', 'id');  
    $whereraw       	= $request->input('whereraw');    
    $display 			= $request->input('display'); 
    

    if (empty($table) || empty($display)) {
        return response()->json(['error' => 'Faltan parámetros obligatorios (table, display_name)'], 400);
    }
	
	
	$rawText = $display;
	$rawWhere = "1=1";
	
	if (!empty($whereraw)) {
        $rawWhere = $whereraw;
    }
	
	$display_columns = explode(',', $display);
    $display_columns = array_filter(array_map('trim', $display_columns));
	$concat_parts = [];
	
	  foreach ($display_columns as $index => $column) {
        $clean_col = preg_replace('/[^a-zA-Z0-9_]/', '', trim($column)); 
        
        if (!empty($clean_col)) {
            if (empty($concat_parts)) {
                $order_column = $clean_col; 
            }
            $concat_parts[] = "IFNULL($clean_col, '')";
            
            if ($index < count($display_columns) - 1) {
                $concat_parts[] = "' '";
            }
        }
    }
	
     $rawText = "CONCAT(" . implode(', ', $concat_parts) . ")";

	 $query = DB::table($table)
        ->select(
            DB::raw("$value AS id"),
            DB::raw("$rawText AS text")
        )
        ->whereRaw($rawWhere); 
	
	  if (!empty($search)) {
        $query->where(function ($q) use ($search, $display_columns) {
            foreach ($display_columns as $index => $column) {
                $clean_col = preg_replace('/[^a-zA-Z0-9_]/', '', trim($column));
                if (!empty($clean_col)) {
                    if ($index === 0) {
                        $q->where($clean_col, 'LIKE', '%' . $search . '%');
                    } else {
                        $q->orWhere($clean_col, 'LIKE', '%' . $search . '%');
                    }
                }
            }
        });
    }


  if (empty($search))
	{
	  $query->limit(30);
	}
    return $query->orderBy($order_column, 'ASC')->get();

}

	public function post_table_data(Request $request)
    {
        $request->validate([
            'tipo' => 'required|string',
            'q'    => 'nullable|string|max:100',
        ]);

        $tipo = $request->input('tipo');
        $term = trim((string) $request->input('q', ''));

		$permiso = match ($request->get('accion')) {
			'reserva' => 'permite_reserva',
			'stock'   => 'permite_cotizacion_stock',
			default   => ['permite_cotizacion'], // Por defecto: [6, 8]
		};
		
		$sinLimite = $request->boolean('sinlimite'); // Convierte 'true'/1/'on' a true y 'false'/0/'' a false
        switch ($tipo) {
            case 'interno':
                $results = $this->searchCars($term, 
				$request->input('sin_interno',0),
				$permiso);
                break;
			case 'items_productos':
					$results = $this->searchProductos($term,
					(string) $request->input('menu', ''),
					$request->input('nro_interno',0), $sinLimite
					);
           break;

            default:
                return response()->json(['results' => []]);
        }

        return response()->json(['results' => $results]);
    }

 /**
     * Consulta interna de Cars con la regla de company_id,
     * filtros de estado/exclusión, bloqueados y campos extra.
     */
			private function searchCars(string $term,$includeSinInterno,$permiso)
			{
				$company_id  = (auth()->user()->id == 2) ? company_id_arr() : company_id();
				$company_ids = (array) $company_id;
				$disabledIds = Cars::DISABLED_TIPO_CARS;
				$extraFields = [];

				$selectCols = array_unique(array_merge(['id','company_id','tipo_vehiculo','idEstado'], $extraFields));
				
				

				$results = Cars::select($selectCols)
					->whereNotIn('id', Cars::EXCLUDED_CAR_IDS)
					//->whereIn('idEstado', Cars::AUTHORIZED_TIPO_CARS)
					->whereIn('idEstado', Cars::getTiposAutorizados($permiso))
					->whereIn('company_id', $company_ids)
					->when($term !== '', function ($query) use ($term) {
						$query->where(function ($sub) use ($term) {
							$sub->where('id', 'LIKE', "%{$term}%");
								//->orWhere('placa', 'LIKE', "%{$term}%");
						});
					})
					->orderBy('id', 'asc')
					->limit(30)
					->get()
					->map(function ($car) use ($disabledIds, $extraFields) {
						$isDisabled = in_array($car->idEstado, $disabledIds);
						$text       = nroInternoAlias($car->company_id, $car->tipo_vehiculo, $car->id);

						if ($isDisabled && !empty($car->estado?->estado)) {
							$text .= ' (' . $car->estado->estado . ')';
						}

						$item = [
							'id'       => $car->id,
							'text'     => $text,
							'disabled' => $isDisabled,
						];
						

						foreach ($extraFields as $field) {
							if (isset($car->{$field})) {
								$item[$field] = $car->{$field};
							}
						}

						return $item;
					});

				/*if ($term === '' || stripos('Sin Interno', $term) !== false) {
					$results->prepend([
						'id'   => 0,
						'text' => 'Sin Interno',
					]);
				}*/
				
				//$includeSinInterno = $request->boolean('include_sin_interno'); // devuelve true solo si viene como 1, true, "true", "on"
				if ($includeSinInterno && ($term === '' || stripos('Sin Interno', $term) !== false)) {
					$results->prepend([
						'id'   => 0,
						'text' => 'Sin Interno',
					]);
				}

				return $results->values();
			}
			
private function searchProductos(string $term, string $menu, $carId = null, $sinLimite = false, $currentId = null)
{
    $extraFields = [];
    $selectCols  = array_unique(array_merge(['id', 'item_name as text'], $extraFields));

    $query = Item::query()
        ->select($selectCols)
        ->where(function ($q) use ($currentId, $menu) {
            $q->where(function ($sub) use ($menu) {
                $sub->where('activo', 'Si');

                switch ($menu) {
                    case 'primario':
                    case 'predefinido':
                        $sub->where('allCar', 1);
                        break;

                    case 'secundario':
                        $sub->where('secundario', 'Si');
                        break;

                    case 'importado':
                        $sub->where('importado', 'Si');
                        break;

                   case 'todos':
    // Solo primarios y secundarios (excluye importados y huérfanos)
    $sub->where('importado', 'No')
        ->where(function ($m) {
            $m->where('allCar', 1)
              ->orWhere('secundario', 'Si');
        });
    break;
                }
            });

            if (!empty($currentId)) {
                $q->orWhere('id', $currentId);
            }
        })
        ->orderBy('item_name', 'ASC');

    if ($term === '') {
        $items = $query->limit(50)->get();
    } else {
        $items = $query->where('item_name', 'LIKE', "%{$term}%")->get();
    }

    $menu = ($sinLimite == true) ? 'importado' : $menu;

    $productsInfo     = $this->obtenerInfoProductos($items->pluck('id'), $carId, $menu);
    $itemsFormateados = $this->formatearItems($items, $productsInfo, $menu);

    return $itemsFormateados;
}			
			
	 private function searchProductos_old(string $term, string $menu, $carId = null,$sinLimite, $currentId = null )
			{
		 $extraFields = [];
		 $selectCols  = array_unique(array_merge(['id', 'item_name as text'], $extraFields));
		 $allCarValor = ($menu === 'secundario') ? 0 : 1;
		

    $query = Item::query()
        ->select($selectCols)
        ->where(function ($q) use ($currentId, $allCarValor, $menu) {
			$q->where('activo', 'Si');

            if ($menu === 'importado') {
                $q->where('importado', 'Si');
            } elseif ($menu !== 'todos') {
                $q->where('allCar', $allCarValor);
                    //->where('importado', 'No');
            }
/*            $q->where('activo', 'Si');

            if ($menu === 'importado') {
                $q->where('importado', 'Si');
            } elseif ($menu !== 'todos') {
                $q->where('allCar', $allCarValor);
            }*/

            if (!empty($currentId)) {
                $q->orWhere('id', $currentId);
            }
        })
        //->orderByRaw("CASE WHEN TRIM(item_name) REGEXP '^[A-Za-zÁÉÍÓÚáéíóúÑñ]' THEN 0 ELSE 1 END ASC")
        ->orderBy('item_name', 'ASC');

    if ($term === '') {
        $items = $query->limit(50)->get();
    } else {
        $items = $query->where('item_name', 'LIKE', "%{$term}%")->get();
    }
	
	//$extraItemCols    = []; // Ej: ['codigo', 'precio'] (asegúrate de incluirlos en $selectCols de Item)
	//$extraProductCols = []; // Ej: ['ubicacion', 'cantidad']

	//$productsInfo     = $this->obtenerInfoProductos($items->pluck('id'), $carId, $menu, $extraProductCols);
	//$itemsFormateados = $this->formatearItems($items, $productsInfo, $menu, $extraItemCols, $extraProductCols);
	 $menu = ($sinLimite==true) ? 'importado' : $menu;
	 
    $productsInfo     = $this->obtenerInfoProductos($items->pluck('id'), $carId, $menu);
    $itemsFormateados = $this->formatearItems($items, $productsInfo, $menu);

		return $itemsFormateados;
	}
	
	
	
	private function obtenerInfoProductos($itemIds, $carId, string $menu = '', array $extraProductCols = [])
{
    if ($menu === 'importado' || empty($carId) || $itemIds->isEmpty()) {
        return collect();
    }

    $cols = array_unique(array_merge(['item_id', 'estado', 'id as idproducto'], $extraProductCols));
	



// 1. Buscar lo que ya existe en products
$products = Product::select([
        'item_id',
        'id as idproducto',
        'estado',
    ])
    ->whereIn('item_id', $itemIds)
    ->where('nro_interno', $carId)
    ->toBase()
    ->get()
    ->keyBy('item_id');
	


// 2. Buscar lo que está en quotation_items con quotations_status Pendiente (o NULL)
$reserved = \DB::table('quotation_items')
    ->join('quotations', 'quotations.id', '=', 'quotation_items.quotation_id')
    ->select([
        'quotation_items.item_id',
        'quotations.quotation_number',
        'quotation_items.id as idproducto', // o 'quotations.id as idproducto'
    ])
    ->where('quotation_items.idCar', $carId)
    ->whereIn('quotation_items.item_id', $itemIds)
    ->where(function ($query) {
        $query->where('quotations.quotations_status', 'Pendiente')
              ->orWhereNull('quotations.quotations_status');
    })
    ->get()
    ->keyBy('item_id');

//	dd($products,$reserved, $itemIds);

// 3. Combinar ambos resultados en una sola colección indexada por item_id
foreach ($reserved as $itemId => $res) {
    if ($products->has($itemId)) {
        if ($products[$itemId]->estado !== 'Anulado') {
            $products[$itemId]->estado = 'Reservado';
        }
    } else {
        $products->put($itemId, (object) [
            'item_id'    => $itemId,
            'idproducto' => $res->quotation_number,
            'estado'     => 'Reservado',
        ]);
    }
}

return $products;
	
	//dd($resultado);

    /*return Product::select($cols)
        ->whereIn('item_id', $itemIds)
        ->where('nro_interno', $carId)
        ->toBase()
        ->get()
        ->keyBy('item_id');*/
}


/**
 * Formatea los items aplicando las reglas de negocio y agregando campos data-* opcionales
 */
/*private function formatearItems_old($items, $productsInfo, string $menu = 'importado', array $extraItemCols = [], array $extraProductCols = [])
{
    return $items->map(function ($item) use ($productsInfo, $menu, $extraItemCols, $extraProductCols) {
        $mensaje     = '';
        $disabledRow = false;
        $product     = ($menu !== 'importado') ? $productsInfo->get($item->id) : null;

        if ($product) {
            $estado      = $product->estado ?? '';
            $id_producto = $product->idproducto ?? '';

            $mensaje     = ($estado === 'Anulado') ? " - {$id_producto} ({$estado})" : " ({$id_producto})";
            $disabledRow = true;
        }

        $data = [
            'id'       => $item->id,
            'text'     => $item->text . $mensaje,
            'disabled' => $disabledRow,
            // Campos base útiles de producto si existen
            'idproducto' => $product->idproducto ?? '',
            'estado'     => $product->estado ?? '',
        ];

        // Agregar campos extra opcionales desde Item
        foreach ($extraItemCols as $col) {
            $data[$col] = $item->{$col} ?? '';
        }

        // Agregar campos extra opcionales desde Product
        foreach ($extraProductCols as $col) {
            $data[$col] = $product->{$col} ?? '';
        }

        return $data;
    })->values();
}
*/
	
		
//---
 /*
 
  
    $productsInfo = $this->obtenerInfoProductos($items->pluck('id'), $carId);
    $itemsFormateados = $this->formatearItems($items, $productsInfo, $menu);

	return $itemsFormateados;
---
*/
		
} // final



	

