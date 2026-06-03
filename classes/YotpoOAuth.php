<?php
/**
 * Yotpo OAuth token management
 *
 * @author    Amar Amoretti — https://yaoki.academy
 * @license   MIT
 */

class YotpoOAuth
{
    const OAUTH_URL = 'https://api.yotpo.com/oauth/token';

    private $appKey;
    private $secret;
    private $token;

    public function __construct($appKey, $secret)
    {
        $this->appKey = $appKey;
        $this->secret = $secret;
    }

    public function getAccessToken()
    {
        if ($this->token) {
            return $this->token;
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => self::OAUTH_URL,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'client_id' => $this->appKey,
                'client_secret' => $this->secret,
                'grant_type' => 'client_credentials',
            ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json',
            ],
            CURLOPT_TIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            PrestaShopLogger::addLog('Yotpo OAuth curl error: ' . $error, 2);
            return false;
        }

        if ($httpCode !== 200) {
            PrestaShopLogger::addLog('Yotpo OAuth HTTP ' . $httpCode . ': ' . $response, 2);
            return false;
        }

        $data = json_decode($response, true);
        if (!isset($data['access_token'])) {
            PrestaShopLogger::addLog('Yotpo OAuth: no access_token in response', 2);
            return false;
        }

        $this->token = $data['access_token'];
        return $this->token;
    }
}
