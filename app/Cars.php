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
	
	public const EXCLUDED_CAR_IDS = ['11156', '11628'];
    public const AUTHORIZED_TIPO_CARS = [1,4,5,6,8,12];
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
6	APTO	- COTIZACION 
8	BD	- COTIZACION - MENOS EL MOTOR 
11	NO APTO NO AUTORIZADO -  RESERVAS - MENOS EL MOTOR SEMIARMADO
12	APTO SIN RETIRAR - RESERVA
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
            'permite_cotizacion' => false,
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
            'permite_cotizacion' => false,
            'permite_reserva' => true,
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
	
}
