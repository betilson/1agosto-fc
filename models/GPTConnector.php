<?php

class GPTConnector
{
    private $apiKey;
    private $apiUrl = 'https://api.openai.com/v1/chat/completions';
    
    public function __construct($apiKey = null)
    {
        $this->apiKey = $apiKey ?: 'sk-tKy9xHlV2x5F5VTca8eaVES90gIHJsMB0ABv3T14IVT2pFjxPILpEJmxCHLDJiwI';
    }
    
    public function sendMessage($message, $model = 'gpt-3.5-turbo')
    {
        $data = [
            'model' => $model,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $message
                ]
            ],
            'max_tokens' => 1000,
            'temperature' => 0.7
        ];
        
        $ch = curl_init($this->apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new Exception("GPT API request failed: " . $response);
        }
        
        $result = json_decode($response, true);
        return $result['choices'][0]['message']['content'] ?? null;
    }
}