<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Notifications\WhatsAppChannel;

class MensajeWhatsAppGeneral extends Notification implements ShouldQueue
{
    use Queueable;

    // Opcional: reintentos y tiempo máximo por si la API de WhatsApp tarda en responder
    public $tries = 3;
    public $timeout = 30;

    private $mensaje;
    private $urlPdf;

    public function __construct(string $mensaje, ?string $urlPdf = null)
    {
        $this->mensaje = $mensaje;
        $this->urlPdf = $urlPdf;
    }

    public function via($notifiable)
    {
        return [WhatsAppChannel::class];
    }

    public function toInfobip($notifiable)
    {
        $telefono = $notifiable->phone_number ?? $notifiable->phone;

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

 */