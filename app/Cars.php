<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableTable;

class Cars extends Model implements AuditableTable
{
    use SoftDeletes;
    use HasFactory;
    use Auditable;
	
	public const EXCLUDED_IMPORTADO = ['11628'];
	public const EXCLUDED_SIN_LIMITE = ['11156'];
	public const EXCLUDED_CAR_IDS     = [
		...Cars::EXCLUDED_IMPORTADO,
		...Cars::EXCLUDED_SIN_LIMITE,
	];
	
    public const AUTHORIZED_TIPO_CARS = [1,4,5,6,8,11,12,13];
    public const DISABLED_TIPO_CARS  = [0];

	
	
/* id	estado		
1	COMPACTADO	
4	NO APTO SIN RETIRAR	
5	NO APTO AUTORIZADO	
6	APTO	
8	BD	
11	NO APTO NO AUTORIZADO
12	APTO SIN RETIRAR
13	COMPACTADO POR AJUSTE
 
 
- Apto sin retirar - Reserva --> 12
- No apto autorizado - reserva - menos el motor semiarmado --> 5
- No apto sin retirar - reserva - menos el motor  --> 4
- No apto autorizado Autorizado Cotización ( menos el motor)  --> repetido
- BD - se cotiza y se desarma el motor. --> 6 

id	estado		
1	COMPACTADO	-  NO SE PUEDE REALIZAR NI COTIZACIÖN Y NI RESERVAS - SOBRE VEHICULO pero si COTIZACION SOBRE PIEZAS DE STOCK.
4	NO APTO SIN RETIRAR	-  RESERVAS - MENOS EL MOTOR SEMIARMADO
5	NO APTO AUTORIZADO	-  RESERVAS - MENOS EL MOTOR SEMIARMADO
-6	APTO	- COTIZACION 
-8	BD	- COTIZACION - MENOS EL MOTOR 
11	NO APTO NO AUTORIZADO -  RESERVAS - MENOS EL MOTOR SEMIARMADO
12	APTO SIN RETIRAR - RESERVAS
13	COMPACTADO POR AJUSTE - NO SE PUEDE REALIZAR NI COTIZACIÖN Y NI RESERVAS - SOBRE VEHICULO pero si COTIZACION SOBRE PIEZAS DE STOCK.
	
*/
    protected $fillable = [
        'id',
        'fecha_asignacion',
        'fecha_confirmacion_contacto',
        'fecha_ingreso',
        'tipo_baja',
        'idAseguradora',
        'idLugar_entrega',
        'idEstado',
        'observaciones_admin',
        'motor_nro',
        'dominio',
        'chasis',
        'idMarca_modelo',
        'company_id',
        'fecha_envio_baja',
        'fecha_envio_drnpa',
        'fecha_finalizacion',
        'estado_tramite',
        'titular',
        'no_drnpa',
        'tipo_vehiculo'
    ];
	
	public const ESTADO_REGLAS = [
        1 => [
            'id' => 1,
            'estado' => 'COMPACTADO',
            'descripcion' => 'NO SE PUEDE REALIZAR NI COTIZACIÓN Y NI RESERVAS - SOBRE VEHÍCULO pero si COTIZACIÓN SOBRE PIEZAS DE STOCK.',
            'permite_cotizacion' => true, //--> no es lo normal compactado no permite sacar piezas 
            'permite_reserva' => false,
            'permite_cotizacion_stock' => true,
            'restriccion' => null,
        ],
        4 => [
            'id' => 4,
            'estado' => 'NO APTO SIN RETIRAR',
            'descripcion' => 'RESERVAS - MENOS EL MOTOR SEMIARMADO',
            'permite_cotizacion' => false,
            'permite_reserva' => true,
            'permite_cotizacion_stock' => false,
            'restriccion' => 'MENOS EL MOTOR SEMIARMADO',
        ],
        5 => [
            'id' => 5,
            'estado' => 'NO APTO AUTORIZADO',
            'descripcion' => 'RESERVAS - MENOS EL MOTOR SEMIARMADO',
            'permite_cotizacion' => true, //---> false
            'permite_reserva' => false,  //--> true
            'permite_cotizacion_stock' => false,
            'restriccion' => 'MENOS EL MOTOR SEMIARMADO',
        ],
        6 => [
            'id' => 6,
            'estado' => 'APTO',
            'descripcion' => 'COTIZACION',
            'permite_cotizacion' => true,
            'permite_reserva' => false,
            'permite_cotizacion_stock' => false,
            'restriccion' => null,
        ],
        8 => [
            'id' => 8,
            'estado' => 'BD',
            'descripcion' => 'COTIZACION - MENOS EL MOTOR',
            'permite_cotizacion' => true,
            'permite_reserva' => false,
            'permite_cotizacion_stock' => false,
            'restriccion' => 'MENOS EL MOTOR',
        ],
        11 => [
            'id' => 11,
            'estado' => 'NO APTO NO AUTORIZADO',
            'descripcion' => 'RESERVAS - MENOS EL MOTOR SEMIARMADO',
            'permite_cotizacion' => false,
            'permite_reserva' => true,
            'permite_cotizacion_stock' => false,
            'restriccion' => 'MENOS EL MOTOR SEMIARMADO',
        ],
        12 => [
            'id' => 12,
            'estado' => 'APTO SIN RETIRAR',
            'descripcion' => 'RESERVA',
            'permite_cotizacion' => false,
            'permite_reserva' => true,
            'permite_cotizacion_stock' => false,
            'restriccion' => null,
        ],
        13 => [
            'id' => 13,
            'estado' => 'COMPACTADO POR AJUSTE',
            'descripcion' => 'NO SE PUEDE REALIZAR NI COTIZACIÓN Y NI RESERVAS - SOBRE VEHÍCULO pero si COTIZACIÓN SOBRE PIEZAS DE STOCK.',
            'permite_cotizacion' => false,
            'permite_reserva' => false,
            'permite_cotizacion_stock' => true,
            'restriccion' => null,
        ],
    ];
	
	/*
	$regla = Cars::getReglaPorEstadoId($car->tipo_car_id);
if ($regla && !$regla['permite_reserva']) {
    // bloquear reserva
}
## JS
const reglasCars = @json(\App\Models\Cars::ESTADO_REGLAS);
	*/

    /**
     * Devuelve todas las reglas en formato JSON.
     */
    public static function getEstadoReglasJson(): string
    {
        return json_encode(self::ESTADO_REGLAS, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    /**
     * Obtiene la regla de un estado específico por su ID.
     */
    public static function getReglaPorEstadoId(int $id): ?array
    {
        return self::ESTADO_REGLAS[$id] ?? null;
    }

    public function tramitador()
    {
        return $this->belongsTo('App\User','idTramitador','id');
    }


    public function aseguradora()
    {
        return $this->belongsTo('App\Aseguradora','idAseguradora','id');
    }
    public function provincias()
    {
        return $this->belongsTo('App\Provincia','provincia','id');
    }
    public function lugar_entrega()
    {
        return $this->belongsTo('App\Lugar_entregas','idLugar_entrega','id');
    }

    public function marca_modelo()
    {
        return $this->belongsTo('App\MarcaModelo','idMarca_modelo','id');
    }
    public function estado()
    {
        return $this->belongsTo('App\Estado','idEstado','id');
    }
    public function responsable_retiro()
    {
        return $this->belongsTo('App\User','idResponsable_retiro','id');
    }
    public function pieza()
    {
        return $this->hasMany('App\Product','car_id','id');
    }
    public function img()
    {
        return $this->hasMany('App\Imagen','idCar','id')->whereNull('seccion');;
    }

    public function img_recepcion()
    {
        return $this->hasMany('App\Imagen','idCar','id') ->where('seccion', 'receptor');
    }

    public function pieza_ausente()
    {
        return $this->hasMany('App\Pieza_ausente','id_car','id');
    }
    public function seguimiento()
    {
        return $this->hasOne('App\Seguimiento_car','idCar','id');
    }

    public function company()
    {
        return $this->belongsTo('App\Company','company_id','id');
    }

    public function checkpoints()
    {
        return $this->hasMany('App\CheckpointVehiculo','vehiculo_id','id');
    }

    public function str_interno()
    {
        if ($this->company_id == 1) {
           return 'PM-'.$this->id;
        } else if ($this->company_id == 2) {
            return 'PC-'.$this->id;
        }
    }
	
	 protected $casts = [
        'properties' => 'array', 
       
    ];

    public function estado_relacion()
{
    return $this->belongsTo('App\CambioEstadoCar', 'idEstado', 'id_estado');
}

public function scopeAutorizadosPorRegla($query, ?string $permiso = null, string $columna = 'tipo_car')
{
    return $query->whereIn($columna, self::getTiposAutorizados($permiso));
}
/* Cars::autorizadosPorRegla('permite_cotizacion')->get();*/


/**
 * Filtra los IDs autorizados de AUTHORIZED_TIPO_CARS según uno o varios permisos.
 *
 * @param string|array|null $permisos Ej: 'permite_cotizacion', ['permite_cotizacion', 'permite_cotizacion_stock'] o null (todos)
 * @param bool              $soloIds  true: devuelve array de IDs | false: devuelve reglas completas
 * @return array
 */
public static function getTiposAutorizados($permisos = null, bool $soloIds = true): array
{
    $listaPermisos = is_string($permisos) ? [$permisos] : $permisos;

    $filtrados = array_filter(
        self::ESTADO_REGLAS,
        function (array $regla, int $id) use ($listaPermisos) {
            if (!in_array($id, self::AUTHORIZED_TIPO_CARS, true)) {
                return false;
            }

            if ($listaPermisos !== null && count($listaPermisos) > 0) {
                foreach ($listaPermisos as $permiso) {
                    if (($regla[$permiso] ?? false) === true) {
                        return true;
                    }
                }
                return false;
            }

            return true;
        },
        ARRAY_FILTER_USE_BOTH
    );

    return $soloIds ? array_keys($filtrados) : $filtrados;
}
/*
// 1. Cotización + Stock: [1, 6, 8, 13]
$idsCotizacionYStock = Cars::getTiposAutorizados(['permite_cotizacion', 'permite_cotizacion_stock']);

// 2. Reserva + Stock: [1, 4, 5, 11, 12, 13]
$idsReservaYStock = Cars::getTiposAutorizados(['permite_reserva', 'permite_cotizacion_stock']);

// 3. Directo en la consulta Eloquent:
$cars = Cars::whereNotIn('id', Cars::EXCLUDED_CAR_IDS)
    ->whereIn('idEstado', Cars::getTiposAutorizados(['permite_cotizacion', 'permite_cotizacion_stock']))
    ->get();
*/

/**
 * Filtra los IDs autorizados de AUTHORIZED_TIPO_CARS según una regla o permiso.
 *
 * @param string|null $permiso  'permite_cotizacion' | 'permite_reserva' | 'permite_cotizacion_stock' | null (devuelve todos los autorizados)
 * @param bool        $soloIds  true: devuelve array de IDs [6, 8] | false: devuelve array completo con las reglas
 * @return array
 */
public static function getTiposAutorizados_old(?string $permiso = null, bool $soloIds = true): array
{
    $filtrados = array_filter(
        self::ESTADO_REGLAS,
        function (array $regla, int $id) use ($permiso) {
            // 1. Solo permitir los que estén en AUTHORIZED_TIPO_CARS
            if (!in_array($id, self::AUTHORIZED_TIPO_CARS, true)) {
                return false;
            }

            // 2. Si se pasa un permiso, validar que sea true en esa regla
            if ($permiso !== null) {
                return ($regla[$permiso] ?? false) === true;
            }

            return true;
        },
        ARRAY_FILTER_USE_BOTH
    );

    return $soloIds ? array_keys($filtrados) : $filtrados;
}
/* 
// 1. Todos los tipos autorizados: [1, 4, 5, 6, 8, 12]
$todos = Cars::getTiposAutorizados();

// 2. Solo los autorizados que permiten cotización: [6, 8]
$cotizables = Cars::getTiposAutorizados('permite_cotizacion');

// 3. Solo los autorizados que permiten reserva: [4, 5, 12]
$reservables = Cars::getTiposAutorizados('permite_reserva');

// 4. Solo los autorizados que permiten cotización sobre stock: [1]
$stock = Cars::getTiposAutorizados('permite_cotizacion_stock');

// 5. Obtener el detalle completo (estado, descripcion, restriccion) en lugar de solo IDs
$detalleCotizables = Cars::getTiposAutorizados('permite_cotizacion', false);

// 6. Uso directo en una consulta Laravel:
$cars = Cars::whereIn('tipo_car', Cars::getTiposAutorizados('permite_reserva'))->get(); 


*/
	
}
