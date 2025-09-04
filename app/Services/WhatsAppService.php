<?php

namespace App\Services;

use Twilio\Rest\Client;

class WhatsAppService
{
    protected $client;
    protected $from;
    
    public function __construct()
    {
        // Lo ideal es cargar desde .env 
        $sid   = env('TWILIO_SID', 'AC71bd5e2708fe801fbdb692ee59f5ec65');
        $token = env('TWILIO_AUTH_TOKEN', 'd1fa075b06e10f5fffb532977ab992c2');
        $from = env('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886'); // Sandbox de Twilio


        if (!$sid || !$token || !$from) {
            throw new \Exception("⚠️ Twilio credentials are not set properly in .env file.");
        }

        $this->client = new Client($sid, $token);
        $this->from = 'whatsapp:+14155238886';
    }
    
    public function sendRegistro($to, $nombre)
    {
        $mensaje = "¡Hola, {$nombre}! 🤩\n\n" .
            "¡Tu registro en **Skylink** ha sido completado con éxito! 🎉\n\n" .
            "Estamos trabajando para que disfrutes de la mejor conexión. En breve, configuraremos tu plan de internet y te enviaremos una nueva notificación con todos los detalles.\n\n" .
            "¡Gracias por unirte a la familia Skylink! 🌐";

        return $this->sendWhatsApp($to, $mensaje, $this->logoUrl, $qr = null);
    }

    public function sendPlanActualizado($id, $to, $nombre, $nombrePlan, $velocidad, $costoTotal, $imagen)
    {
        // Formatear el costo para que se vea como moneda
        $costoFormateado = '$' . number_format($costoTotal, 2, '.', ',');

        $qr = 'http://skylink.infinityfreeapp.com/public/users/' . $id . '/' . $imagen;

        $mensaje = "¡Hola, {$nombre}! 🎉\n\n" .
                "Tu plan en **Skylink** ha sido actualizado con éxito. ¡Prepárate para una mejor conexión! 🚀\n\n" .
                "**Detalles de tu nuevo plan:**\n" .
                "Plan: {$nombrePlan}\n" .
                "Velocidad: {$velocidad}\n" .
                "Costo total: {$costoFormateado}\n\n" .
                "En la imagen adjunta encontrarás los datos de tu nueva red, incluyendo el nombre (SSID), la contraseña y un código QR para que te conectes fácilmente.\n\n" .
                "¡Gracias por ser parte de la familia Skylink! 🌐";

        return $this->sendWhatsApp($to, $mensaje, $this->logoUrl, $qr);
    }

    public function sendInvoice($id, $to, $nombre, $nombrePlan, $velocidad, $costoTotal, $imagen  = null)
    {
        $costoFormateado = '$' . number_format($costoTotal, 2, '.', ',');

        // Construir el mensaje de la factura
        $mensaje = "¡Hola, {$nombre}! 👋\n\n" .
                "Tu factura de **Skylink** ya está disponible. Te recordamos que tienes hasta el **día 15** de este mes para realizar el pago y evitar recargos a tu cuenta. 🗓️\n\n" .
                "**Detalles de la factura:**\n" .
                "Plan: {$nombrePlan}\n" .
                "Velocidad: {$velocidad}\n" .
                "Costo total: {$costoFormateado}\n\n" .
                "Puedes realizar tu pago de forma presencial acudiendo a alguna de nuestras direcciones.\n\n" .
                "¡Gracias por tu preferencia! 🚀";

        // Llamar a la función principal para enviar el mensaje de WhatsApp
        return $this->sendWhatsApp($to, $mensaje, $this->logoUrl, $qr = null);
    }

    public function sendOverdueInvoice($id, $to, $nombre, $nombrePlan, $velocidad, $costoTotal, $imagen = null)
    {
        // Definir el costo del recargo
        $recargoPorAtraso = 100.00;

        // Calcular el nuevo costo total, incluyendo el recargo
        $costoConRecargo = $costoTotal + $recargoPorAtraso;

        // Formatear ambos costos para que se vean como moneda
        $costoTotalFormateado = '$' . number_format($costoTotal, 2, '.', ',');
        $costoConRecargoFormateado = '$' . number_format($costoConRecargo, 2, '.', ',');

        // Construir el mensaje para la factura vencida
        $mensaje = "¡Hola, {$nombre}! 👋\n\n" .
                "Te escribimos para recordarte que tu factura de **Skylink** está vencida. 😔\n\n" .
                "Debido al retraso en el pago, se ha aplicado un recargo de **{$costoTotalFormateado}**, lo que eleva tu saldo pendiente a **{$costoConRecargoFormateado}**.\n\n" .
                "Para evitar la desconexión de tu servicio, te pedimos por favor realizar tu pago lo antes posible en cualquiera de nuestras direcciones físicas.\n\n" .
                "¡Agradecemos tu atención y te esperamos! 🙏";

        // Llamar a la función principal para enviar el mensaje de WhatsApp
        return $this->sendWhatsApp($to, $mensaje, $this->logoUrl, $qr = null);
    }

    private function sendWhatsApp($to, $mensaje, $imagen = null, $qr)
    {
        $to =  '+5214581169821';
        $this->from = 'whatsapp:+14155238886';
        try {
            $data = [
                'from' => $this->from,
                'body' => $mensaje,
                'statusCallback' => url('/twilio/status-callback') // 👈 Aquí tu webhook
            ];

            if ($imagen) {
                $data['mediaUrl'] = [$imagen];
            }

            $message = $this->client->messages->create(
                "whatsapp:{$to}",
                $data
            );
            if($qr){

                $data = [
                'from' => $this->from,
                    'body' => '',
                    'statusCallback' => url('/twilio/status-callback') // 👈 Aquí tu webhook
                ];

                $data['mediaUrl'] = [$qr];
                
                $message = $this->client->messages->create(
                    "whatsapp:{$to}",
                    $data
                );
            }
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
                    'mediaUrl' => [$pdfPath] // URL pública del PDF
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
