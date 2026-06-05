<?php
/**
 * myyotpo -- Yotpo Integration Module for PrestaShop
 *
 * @author    Amar Amoretti <amar@yaoki.academy>
 * @copyright 2026 Amar Amoretti -- https://yaoki.academy
 * @license   Non-Commercial (see LICENSE-NC.md)
 *
 * @version   1.4.7
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

use PrestaShopLogger as Logger;

abstract class HttpClient
{
    private $apiKey = '';
    private $secretToken = '';
    public const YOTPO_API_URL = 'https://api.yotpo.com/';
    protected $lastResponse;

    public function __construct(string $apiKey, string $secretToken)
    {
        $this->apiKey = $apiKey;
        $this->secretToken = $secretToken;
    }

    public function getApiKey()
    {
        return $this->apiKey;
    }

    public function getSecretToken()
    {
        return $this->secretToken;
    }

    public function getApiVersion()
    {
        return Configuration::get('MY_YOTPO_API_VERSION') ?: 'v1';
    }

    public function getAccessToken()
    {
        return static::accessToken($this->apiKey, $this->secretToken, $this->getApiVersion());
    }

    /**
     * @return string $response['access_token'] or boolean false
     */
    protected static function accessToken(string $apiKey, string $secretToken, string $apiVersion = 'v1')
    {
        if (empty($apiKey) || empty($secretToken)) {
            Logger::addLog('Yotpo API Key or Secret Token is empty');

            return false;
        }

        $cacheId = 'Yotpo::Api::accessToken_' . $apiVersion;

        if (!Cache::isStored($cacheId)) {
            if ($apiVersion === 'v3') {
                $url = self::YOTPO_API_URL . 'core/v3/stores/' . $apiKey . '/access_tokens';
                $postFields = json_encode(['secret' => $secretToken]);
                $headers = ['Content-Type: application/json'];
            } else {
                $params = [
                    'client_id' => $apiKey,
                    'client_secret' => $secretToken,
                    'grant_type' => 'client_credentials',
                ];
                $url = self::YOTPO_API_URL . 'oauth/token';
                $postFields = http_build_query($params);
                $headers = ['Content-Type: application/x-www-form-urlencoded'];
            }

            $curl = curl_init();
            $options = [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $postFields,
                CURLOPT_HTTPHEADER => $headers,
            ];
            curl_setopt_array($curl, $options);

            $content = json_decode(curl_exec($curl), true);
            $response_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if (in_array($response_code, [200, 201]) && isset($content['access_token'])) {
                Cache::store($cacheId, $content['access_token']);

                return $content['access_token'];
            }

            Logger::addLog('Unable to get Yotpo access token', 3, null, 'Yotpo', 0, true);
            throw new PrestaShopException('Unable to get Yotpo access token');
        }

        return Cache::retrieve($cacheId);
    }

    public function getLastResponse()
    {
        return $this->lastResponse;
    }

    public function setLastResponse($lastResponse)
    {
        $this->lastResponse = $lastResponse;

        return $this;
    }

    /**
     * @param string $url
     * @param array $params
     *
     * @return array $response or boolean false
     */
    public static function executeApi(string $url, array $params = [], string $method = 'GET', array $extraHeaders = [])
    {
        if (!function_exists('curl_init')) {
            Logger::addLog('Curl is not enabled', 3, null, 'Yotpo', 0, true);
            throw new PrestaShopException('Curl is not enabled');
        }

        if ('GET' === $method && count($params)) {
            $url .= '?' . http_build_query($params);
        }

        $headers = ['Content-Type: application/json'];
        if (!empty($extraHeaders)) {
            $headers = array_merge($headers, $extraHeaders);
        }

        $curl = curl_init();
        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_HTTPHEADER => $headers,
        ];

        // Fix H7: handle DELETE and PUT body, not only POST
        if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE']) && is_array($params) && count($params)) {
            $options[CURLOPT_CUSTOMREQUEST] = $method;
            $options[CURLOPT_POSTFIELDS] = json_encode($params);
            if ($method === 'POST') {
                $options[CURLOPT_POST] = true;
            }
        }

        curl_setopt_array($curl, $options);

        $raw = curl_exec($curl);
        $curlError = curl_error($curl);  // Fix H5: capture curl errors
        $content = json_decode($raw, true);
        $response_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        // Fix H5: log curl-level errors
        if ($curlError) {
            Logger::addLog("Yotpo cURL error for {$method} {$url}: {$curlError}", 3, null, 'Yotpo', 0, true);
            return false;
        }

        if (200 === $response_code || 201 === $response_code) {
            return $content;
        }

        // Fix H9: include response body in error log for easier debugging
        $bodySnippet = is_string($raw) ? Tools::substr($raw, 0, 300) : '(empty)';
        Logger::addLog("Yotpo API error {$response_code} [{$method} {$url}]: {$bodySnippet}", 3, null, 'Yotpo', 0, true);

        return false;
    }
}
