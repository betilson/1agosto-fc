<?php

namespace App\Core;

class SMS
{
    private $sid;
    private $token;
    private $from;
    private $baseUrl;

    public function __construct()
    {
        // Twilio Credentials - Configure in .env file or set directly here
        // Get from environment or use defaults (replace with your credentials)
        $this->sid = getenv('TWILIO_SID') ?: 'YOUR_TWILIO_SID';
        $this->token = getenv('TWILIO_TOKEN') ?: 'YOUR_TWILIO_TOKEN';
        $this->from = getenv('TWILIO_FROM') ?: '+17087922472';
        
        $this->baseUrl = "https://api.twilio.com/2010-04-01/Accounts/{$this->sid}/Messages.json";
    }

    /**
     * Send an SMS message using Twilio
     * 
     * @param string $to Recipient phone number (e.g., +244923000000)
     * @param string $message Message content
     * @return array Response from Twilio
     */
    public function send($to, $message)
    {
        // Normalizar número de telefone
        $to = preg_replace('/[^0-9+]/', '', $to);
        
        // Se não começa com +, adicionar código do país Angola
        if (strpos($to, '+') !== 0) {
            // Se tem 9 dígitos, é um número angolano sem código do país
            if (strlen($to) === 9) {
                $to = '+244' . $to;
            } elseif (strlen($to) >= 12 && strpos($to, '244') === 0) {
                // Tem 244 no início mas falta o +
                $to = '+' . $to;
            } else {
                // Assumir Angola
                $to = '+244' . $to;
            }
        }

        $data = [
            'From' => $this->from,
            'To' => $to,
            'Body' => $message
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->baseUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_USERPWD, $this->sid . ':' . $this->token);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local dev
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        curl_close($ch);

        if ($error) {
            return [
                'success' => false,
                'error' => 'Connection Error: ' . $error
            ];
        }

        $json = json_decode($response, true);

        // Twilio returns 200 or 201 for success
        if ($httpCode >= 200 && $httpCode < 300) {
            return [
                'success' => true,
                'sid' => $json['sid'] ?? null,
                'response' => $json
            ];
        }

        return [
            'success' => false,
            'error' => $json['message'] ?? 'Unknown Error',
            'code' => $json['code'] ?? $httpCode,
            'response' => $json
        ];
    }
}
