<?php

namespace App\Services;

use Twilio\Rest\Client;

class WhatsAppService
{
    protected $client;
    protected $from;
    
    public function __construct()
    {
        /* $sid = "AC71bd5e2708fe801fbdb692ee59f5ec65";
        $token = "d1fa075b06e10f5fffb532977ab992c2"; */

        $sid = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));
        $token = env('TWILIO_WHATSAPP_FROM');

        
        
        if (!$sid || !$token) {
            throw new \Exception("Twilio credentials are not set properly in .env file.");
        }
        
        $this->client = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));
        $this->from = env('TWILIO_WHATSAPP_FROM');

        $this->from = 'whatsapp:+14155238886';

        /* $this->client = new Client($sid, $token); */
    }
    
    public function sendRegistro($to, $nombre)
    {
        $mensaje = "🌐 *Bienvenido a Skylink* 🌐\n\n".
                "👋 Hola *{$nombre}*:\n".
                "Tu registro fue *exitoso* ✅\n\n".
                /* "👤 Usuario: *{$usuario}*\n".
                "🔑 Contraseña: *{$password}*\n\n". */
                "Accede aquí 📲: http://skylink.infinityfreeapp.com";

        return $this->sendWhatsApp($to, $mensaje, $this->logoUrl);
    }

    public function sendFactura($to, $nombre, $monto, $fecha, $urlPago, $pdfUrl)
    {
        $mensaje = "💳 *Tu factura está lista* 💳\n\n".
                "👋 Hola *{$nombre}*,\n".
                "Monto: *\${$monto} MXN*\n".
                "📅 Vence: *{$fecha}*\n\n".
                "🔗 Paga aquí: {$urlPago}";

        if (!$this->sendWhatsApp($to, $mensaje, $this->logoUrl)) {
            return false;
        }

        // Mandar PDF si se desea (sin imagen para no saturar)
        return $this->sendWhatsApp($to, "📄 Aquí tienes tu factura en PDF:", $pdfUrl);
    }

    public function sendVencimiento($to, $nombre, $fecha, $urlPago)
    {
        $mensaje = "⚠️ *Recordatorio de pago* ⚠️\n\n".
                "Hola *{$nombre}*, tu factura vence el *{$fecha}*.\n".
                "Evita suspensión y paga aquí: {$urlPago}";

        return $this->sendWhatsApp($to, $mensaje, $this->logoUrl);
    }

    private function sendWhatsApp($to, $mensaje, $imagen = null)
    {
        try {
            $data = [
                'from' => $this->from,
                'body' => $mensaje
            ];

            // Si se pasa una imagen, la añadimos
            if ($imagen) {
                $data['mediaUrl'] = [$imagen];
            }

            $this->client->messages->create(
                "whatsapp:{$to}",
                $data
            );
            return true;
        } catch (Exception $e) {
            \Log::error("Error enviando WhatsApp a {$to}: " . $e->getMessage());
            return false;
        }
    }

    private $logoUrl = "http://skylink.infinityfreeapp.com/assets/images/logos/skylink.png";

    /**
     * Enviar un PDF a través de WhatsApp.
     *
     * @param string $to Número de destino en formato internacional (e.g., +1234567890).
     * @param string $pdfPath Ruta pública del PDF que se va a enviar.
     * @return string SID del mensaje enviado.
     */
    public function sendInfo($to, $pdfPath)
    {
        $from = 'whatsapp:+14155238886'; // Usando el número del sandbox para pruebas

        try {
            $message = $this->client->messages->create(
                "whatsapp:$to", // Número de destino con el formato internacional
                [
                    'from' => $from, // Número de origen de WhatsApp
                    'body' => 'Aquí tienes el PDF de tu orden de servicio.', // Mensaje de texto
                    /* 'mediaUrl' => [$pdfPath] // URL pública del PDF */
                ]
            );

            return $message->sid; // Retorna el SID del mensaje enviado

        } catch (\Exception $e) {
            // Loguea el error para depuración
            \Log::error('Error enviando WhatsApp: ' . $e->getMessage());

            // Devuelve una respuesta con el mensaje de error
            return response()->json(['message' => 'Error enviando PDF por WhatsApp: ' . $e->getMessage()], 500);
        }
    }
}
