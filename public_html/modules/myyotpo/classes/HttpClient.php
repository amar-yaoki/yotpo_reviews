<?php
/**
 * 2024 Jorge Vargas.
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the End User License Agreement (EULA)
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize module for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 * @author    Jorge Vargas <https://addons.prestashop.com/en/2_community-developer?contributor=3167>
 * @copyright 2012-2024 Jorge Vargas
 * @license   End User License Agreement (EULA)
 *
 * @see      http://addons.prestashop.com/es/2_community?contributor=3167
 *
 * @version   1.0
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

    public function getAccessToken()
    {
        return static::accessToken($this->apiKey, $this->secretToken);
    }

    /**
     * @return string $response['access_token'] or boolean false
     */
    protected static function accessToken(string $apiKey, string $secretToken)
    {
        if (empty($apiKey) || empty($secretToken)) {
            Logger::addLog('Yotpo API Key or Secret Token is empty');

            return false;
        }

        $cacheId = 'Yotpo::Api::accessToken';

        if (!Cache::isStored($cacheId)) {
            $params = [
                'client_id' => $apiKey,
                'client_secret' => $secretToken,
                'grant_type' => 'client_credentials',
            ];

            $url = self::YOTPO_API_URL . 'oauth/token';

            $curl = curl_init();
            $options = [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query($params),
                CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            ];
            curl_setopt_array($curl, $options);

            $content = json_decode(curl_exec($curl), true);
            $response_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if (200 === $response_code && isset($content['access_token'])) {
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
    public static function executeApi(string $url, array $params = [], string $method = 'GET')
    {
        if (!function_exists('curl_init')) {
            Logger::addLog('Curl is not enabled', 3, null, 'Yotpo', 0, true);
            throw new PrestaShopException('Curl is not enabled');
        }

        if ('GET' === $method && count($params)) {
            $url .= '?' . http_build_query($params);
        }

        $curl = curl_init();
        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        ];

        if (('POST' === $method) && is_array($params) && count($params)) {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_CUSTOMREQUEST] = $method;
            $options[CURLOPT_POSTFIELDS] = json_encode($params);
        }

        curl_setopt_array($curl, $options);

        $content = json_decode(curl_exec($curl), true);
        $response_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if (200 === $response_code) {
            return $content;
        }

        Logger::addLog("Received error code {$response_code} from Yotpo API for service {$method} {$url}", 3, null, 'Yotpo', 0, true);

        return false;
    }
}
