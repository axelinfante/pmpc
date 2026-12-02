<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use App\Notifications\DBChannel;
use App\Notifications\WhatsAppChannel;

class NotificacionGeneral extends Notification implements ShouldQueue
{
    use Queueable;

    public $tries = 3;
    public $timeout = 30;

    private $titulo;
    private $mensaje;
    private $urlDestino;
    private $urlPdf;
    private $mensajeWhatsApp;
    private $canal;

    /**
     * @param string      $titulo          Título en el panel
     * @param string|null $mensaje         Contenido HTML o texto para el panel
     * @param string|null $urlDestino      Enlace al hacer clic en la notificación
     * @param string|null $urlPdf          URL pública de PDF adjunto para WhatsApp
     * @param string|null $mensajeWhatsApp Texto limpio y formateado para WhatsApp
     * @param string      $canal           'ambos' | 'panel' | 'whatsapp'
     */
    public function __construct(
        string $titulo,
        ?string $mensaje = null,
        ?string $urlDestino = null,
        ?string $urlPdf = null,
        ?string $mensajeWhatsApp = null,
        string $canal = 'ambos'
    ) {
        $this->titulo          = $titulo;
        $this->mensaje         = $mensaje ?? $titulo;
        $this->urlDestino      = $urlDestino ?? url('/dashboard');
        $this->urlPdf          = $urlPdf;
        $this->mensajeWhatsApp = $mensajeWhatsApp;
        $this->canal           = strtolower($canal);
    }

    public function via($notifiable)
    {
        $canales = [];
        $esModelo = $notifiable instanceof Model;

        // 1. Panel interno (solo si se pidió 'ambos' o 'panel', y es un usuario real de BD)
        if (in_array($this->canal, ['ambos', 'panel']) && $esModelo) {
            $canales[] = DBChannel::class;
        }

        // 2. WhatsApp (si se pidió 'ambos' o 'whatsapp')
        if (in_array($this->canal, ['ambos', 'whatsapp'])) {
            $canales[] = WhatsAppChannel::class;
        }

        return $canales;
    }

    public function toArray($notifiable)
    {
        return [
            'id'         => $notifiable->id,
            'url'        => $this->urlDestino,
            'client_url' => $this->urlDestino,
            'title'      => $this->titulo,
            'content'    => $this->mensaje,
        ];
    }

    public function toTwilio($notifiable)
    {
        $textoFinal = $this->mensajeWhatsApp
            ?? trim(preg_replace('/\s+/', ' ', strip_tags($this->mensaje)));

        $data = ['message' => $textoFinal];

        if (!empty($this->urlPdf)) {
            $data['mediaUrl'] = $this->urlPdf;
        }

        return $data;
    }

     /**
     * Función generalizada para notificar con referencia en panel, WhatsApp, PDF y modal opcionales.
     *
     * @param mixed       $destinatarios Usuario, colección de usuarios o Notification::route(...)
     * @param string      $titulo        Título o estado (ej: 'Pieza Desarmada', 'Orden Finalizada')
     * @param string|null $referencia    Texto corto debajo del título en el panel (ej: 'Orden #27376')
     * @param string|null $textoWhatsApp Texto exacto para WhatsApp (opcional; si es null, usa título + referencia)
     * @param string|null $urlPdf        URL pública de PDF adjunto (opcional)
     * @param string|null $htmlPieza     Contenido HTML para el modal (opcional; si viene vacío o null, no muestra botón)
     * @param string      $canal         Canal de entrega: 'ambos' (por defecto), 'panel' o 'whatsapp'
     * @return void
     */
    public static function enviar(
        $destinatarios,
        string $titulo,
        ?string $referencia = null,
        ?string $textoWhatsApp = null,
        ?string $urlPdf = null,
        ?string $htmlPieza = '',
        string $canal = 'ambos'
    ): void {
        if (empty($destinatarios)) {
            return;
        }

        $tituloTraducido = _lang($titulo);
        $mensajePanel    = !empty(trim((string) $referencia)) ? e($referencia) : $tituloTraducido;
		
		$botones = '';

        // 1. Botón de Modal (solo si $htmlPieza tiene datos)
        if (!empty(trim((string) $htmlPieza))) {
            $tituloModal = !empty(trim((string) $referencia))
                ? "{$tituloTraducido} - {$referencia}"
                : $tituloTraducido;

            $botones .= '<span class="view-details badge badge-primary text-white font-weight-bold px-2 py-1 mt-1 mr-1 d-inline-block" style="cursor:pointer; font-size: 11px;"
                data-title="' . e($tituloModal) . '"
                data-body=\'' . htmlspecialchars($htmlPieza, ENT_QUOTES, 'UTF-8') . '\' 
                data-toggle="modal" 
                data-target="#detailsModal">
                <i class="fa fa-list-alt text-white"></i> Ver detalle
            </span>';
        }

        // 2. Botón de PDF (solo si $urlPdf tiene enlace)
        if (!empty(trim((string) $urlPdf))) {
            $botones .= '<a href="' . e($urlPdf) . '" target="_blank" class="badge badge-danger text-white font-weight-bold px-2 py-1 mt-1 d-inline-block" style="cursor:pointer; font-size: 11px; text-decoration: none;">
                <i class="fa fa-file-pdf-o text-white"></i> Ver PDF
            </a>';
        }

        if ($botones !== '') {
            $mensajePanel .= '<br>' . $botones;
        }
		

        /*if (!empty(trim((string) $htmlPieza))) {
            $tituloModal = !empty(trim((string) $referencia))
                ? "{$tituloTraducido} - {$referencia}"
                : $tituloTraducido;
				
				
				
				

            $botonModal = '<span class="view-details badge badge-primary text-white font-weight-bold px-2 py-1 mt-1 d-inline-block" style="cursor:pointer; font-size: 11px;"
                data-title="' . e($tituloModal) . '"
                data-body=\'' . htmlspecialchars($htmlPieza, ENT_QUOTES, 'UTF-8') . '\' 
                data-toggle="modal" 
                data-target="#detailsModal">
                <i class="fa fa-list-alt text-white"></i> Ver detalle
            </span>';

            $mensajePanel .= '<br>' . $botonModal;
        }*/

        //$urlDestino = 'javascript:void(0)';
        $urlDestino = '';
        $mensajeWsp = $textoWhatsApp ?? "*{$tituloTraducido}*" . ($referencia ? "\n{$referencia}" : '');
		
		
		

        NotificationFacade::send($destinatarios, new self(
            $tituloTraducido,
            $mensajePanel,
            $urlDestino,
            $urlPdf,
            $mensajeWsp,
            $canal
        ));
    }
	
	
}

/*
$destinatario = (object) ['phone_number' => '584121234567'];
//Notification::send($destinatario, new MensajeWhatsAppGeneral("Hola, tu factura está lista"));

// Ejemplo: todos los usuarios administradores o una lista de clientes
/* $usuarios = User::whereIn('id', [1, 5, 8])->get();

NotificacionGeneral::enviar(
    $usuario,
    'Pieza Desarmada',
    "Orden #{$numeroOrden}",
    $textoWhatsApp,
    null,
    $htmlPieza,
    'ambos'
);

*/
