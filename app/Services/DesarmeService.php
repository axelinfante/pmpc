<?php

namespace App\Services;

use App\Invoice;
use App\InvoiceItem;
use App\OrdenDespacho;
use App\Orden_desarme;
use App\Product;
use App\User;
use App\Notifications\NotificacionGeneral;
use Carbon\Carbon;

class DesarmeService
{
    /**
     * Procesa el despacho, stock y notificación únicamente si la orden
     * acaba de transicionar al estado 'completado'.
     */
    public function procesarSiRecienCompletado(Orden_desarme $orden, ?string $estadoAnterior, ?Carbon $fechaStock = null): void
    {
        if ($orden->estado !== 'completado' || $estadoAnterior === 'completado') {
            return;
        }

        $fecha = $fechaStock ?? now();

        $this->generarOrdenDespacho($orden);
        $this->actualizarFechaStock($orden, $fecha);
		
		
		 if ($orden->venta?->user_id) {
				$usuario = User::find($orden->venta->user_id);
				if ($usuario) {
					$this->notificarPiezaDesarmada($orden, $usuario, $fecha);
				}
		}
    }

    private function generarOrdenDespacho(Orden_desarme $orden): void
    {
        if (!$orden->id_venta) {
            return;
        }

        $itemInvoice = InvoiceItem::where('invoice_id', $orden->id_venta)
            ->where('item_id', $orden->pieza)
            ->first();

        if (!$itemInvoice) {
            return;
        }

        $ordenDespacho = OrdenDespacho::firstOrNew([
            'invoice_id'     => $orden->id_venta,
            'invoiceitem_id' => $itemInvoice->id,
        ]);

        if (!$ordenDespacho->exists) {
            $ordenDespacho->description = $itemInvoice->description;
            $ordenDespacho->quantity    = $itemInvoice->quantity;
            $ordenDespacho->company_id  = $itemInvoice->company_id;
            $ordenDespacho->estatus     = 'pendiente';
            $ordenDespacho->save();
        }
    }

    private function actualizarFechaStock(Orden_desarme $orden, Carbon $fecha): void
    {
        if (!$orden->product_id) {
            return;
        }

        $stock = Product::find($orden->product_id);

        if ($stock) {
            $stock->fecha_desarme_a_stock = $fecha;
            $stock->save();
        }
    }

	private function notificarPiezaDesarmada(Orden_desarme $orden, $usuario, Carbon $fechaStock): void
    {
        $nroCotizacion     = $orden->venta?->invoice_number;
        $cotizacionMostrar = !empty($nroCotizacion) ? " / Cotización #{$nroCotizacion}" : '';
        $fechaFormateada   = $fechaStock->format('d/m/Y');
        $nombreItem        = $orden->item?->item_name ?? '';
        $puestoFinal       = $orden->puesto_final ?? 'N/A';
        $productId         = $orden->product_id ?? '';
        $nroInterno        = $orden->interno ?? '';

        $htmlPieza = <<<HTML
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nro Interno</th>
                    <th>Ítem</th>
                    <th>Fecha Desarme</th>
                    <th>Puesto Final</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{$productId}</td>
                    <td>{$nroInterno}</td>
                    <td>{$nombreItem}</td>
                    <td><small>{$fechaFormateada}</small></td>
                    <td>{$puestoFinal}</td>
                </tr>
            </tbody>
        </table>
        HTML;

        $titulo  = _lang('Pieza Desarmada');
        $mensaje = _lang('Orden') . " #{$orden->id}{$cotizacionMostrar} - Piezas desarmadas.";

        $listaPiezas  = "{$mensaje}\n Id : {$productId}\n";
        $listaPiezas .= "Pieza : {$nombreItem}\n";
        $listaPiezas .= "Fecha Desarme : {$fechaFormateada}\n";
        $listaPiezas .= "Puesto Final : {$puestoFinal}";

        $textoWhatsApp = "{$titulo}\n{$mensaje}\n*Detalle:*\n{$listaPiezas}";

		/*$numeros = ['584141047679'];
		$destinatarios = collect($numeros)->map(function ($numero) {
			return (object) ['phone_number' => $numero];
		});
		
		
	\Illuminate\Support\Facades\Log::info('DEBUG WhatsApp Desarme:', [
			'destinatarios' => $destinatarios,
			'texto'         => $textoWhatsApp,
		]);*/
		
        NotificacionGeneral::enviar(
            $destinatarios,
            $titulo,
            $mensaje,
            $textoWhatsApp,
            null,
            $htmlPieza
        );
    }
}
