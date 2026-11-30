<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notification;
use App\Notifications\DBChannel;
use App\Notifications\WhatsAppChannel;

class MensajeWhatsAppGeneral extends Notification implements ShouldQueue
{
    use Queueable;

    public $tries = 3;
    public $timeout = 30;

    private $titulo;
    private $mensaje;
    private $urlDestino;
    private $urlPdf;

    public function __construct(string $titulo, string $mensaje, ?string $urlDestino = null, ?string $urlPdf = null)
    {
        $this->titulo = $titulo;
		$this->mensaje = $mensaje ?? $titulo;
        $this->urlDestino = $urlDestino ?? url('/dashboard');
        $this->urlPdf = $urlPdf;
    }

    public function via($notifiable)
    {
        // Solo envía a la campanita (DBChannel) si $notifiable es un modelo real de BD (ej. User)
        if ($notifiable instanceof Model) {
            return [DBChannel::class, WhatsAppChannel::class];
        }

        // Si es un envío a un número suelto (AnonymousNotifiable), envía solo por WhatsApp
        return [WhatsAppChannel::class];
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

    public function toInfobip($notifiable)
    {
        // Obtiene el teléfono desde el modelo o desde Notification::route('whatsapp', ...)
        $telefono = $notifiable->phone_number 
            ?? $notifiable->phone 
            ?? $notifiable->routeNotificationFor('whatsapp');

        if ($this->urlPdf) {
            return [
                'message' => [
                    'from' => env('WHATSAPP_FROM'),
                    'to' => $telefono,
                    'content' => [
                        'mediaUrl' => $this->urlPdf,
                        'caption' => $this->mensaje,
                    ]
                ]
            ];
        }

        return [
            'message' => [
                'from' => env('WHATSAPP_FROM'),
                'to' => $telefono,
                'content' => ['text' => $this->mensaje]
            ]
        ];
    }

    public function toTwilio($notifiable)
    {
        $data = ['message' => $this->mensaje];
        if ($this->urlPdf) {
            $data['mediaUrl'] = $this->urlPdf;
        }
        return $data;
    }
}


//Notification::send($user, new MensajeWhatsAppGeneral("Hola, aquí tienes tu factura", $urlPublicaPdf));
    // Notification::send($user, new MensajeWhatsAppGeneral("Hola {$user->name}, tu pedido ha sido procesado."));
	//'to' => $notifiable->phone_number ?? $notifiable->phone,
// envio  tlf particular

//$destinatario = (object) ['phone_number' => '584121234567'];
//Notification::send($destinatario, new MensajeWhatsAppGeneral("Hola, tu factura está lista"));

// Ejemplo: todos los usuarios administradores o una lista de clientes
/* $usuarios = User::whereIn('id', [1, 5, 8])->get();

Notification::send($usuarios, new MensajeWhatsAppGeneral("Hola, aviso importante", $urlPublicaPdf));
---------------varios numeros------------
$numeros = ['584121234567', '584147654321', '584249876543'];

$destinatarios = collect($numeros)->map(function ($numero) {
    return (object) ['phone_number' => $numero];
});

Notification::send($destinatarios, new MensajeWhatsAppGeneral("Hola, aquí tienes el documento", $urlPublicaPdf));

Notification::send($user, new MensajeWhatsAppGeneral(
    'Nueva Factura Generada',                    // Título en la campanita
    'Se ha creado la factura #1045 por $150.00', // Contenido del mensaje y WhatsApp
    route('invoices.show', 1045),                // Enlace al hacer clic en la campanita
    $urlPublicaPdf                               // PDF opcional para WhatsApp
));

 */
 
 /****
 
 
Formas correctas de llamarlo (compatibles con ShouldQueue)

1. A un usuario registrado (Campanita + WhatsApp):php
Notification::send($user, new MensajeWhatsAppGeneral(
    'Nueva Factura',
    'Se ha creado la factura #1045 por $150.00',
    route('invoices.show', 1045),
    $urlPublicaPdf // Opcional (puedes omitirlo o pasar null)
));
Usa el código con precaución.
2. A varios usuarios registrados (Campanita + WhatsApp):php
$usuarios = User::whereIn('id', [1, 5, 8])->get();
Notification::send($usuarios, new MensajeWhatsAppGeneral('Aviso General', 'Mensaje para el equipo'));
Usa el código con precaución.
3. A uno o varios números sueltos (Solo WhatsApp, sin fallar en la cola):
(Usa Notification::route en lugar de (object) para que ShouldQueue funcione sin errores):php
$numeros = ['584121234567', '584147654321'];

foreach ($numeros as $numero) {
    Notification::route('whatsapp', $numero)
        ->notify(new MensajeWhatsAppGeneral('Aviso', 'Hola, aquí tienes el documento', null, $urlPublicaPdf));
}*/
