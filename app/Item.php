<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableTable;

class Item extends Model implements AuditableTable
{
	 use Auditable;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'items';
	
	protected $guarded = [];  

	protected $fillable = [
    'item_name',
    'extra_datos',
    'item_type',
    'company_id',
    'allCar',
    'activo',
    'categoria',
    'type',
    'combo_producto',
    'con_oblea',
    'importado',
    'secundario',
	];

protected $casts = [
    'extra_datos' => 'array',
    'allCar'      => 'boolean',
];
	
    public function product()
    {
        return $this->hasOne('App\Product',"item_id")->withDefault();
    }
	
	
	public function service()
    {
        return $this->hasOne('App\Service',"item_id")->withDefault();
    }
	
	
	public function product_stock()
    {
        return $this->hasOne('App\Stock',"product_id")->withDefault();
    }

}