<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class YotpoOrder extends HttpClient
{
    public function makeMapRequest(array $params = [])
    {
        if ($this->getApiVersion() === 'v3') {
            $url = self::YOTPO_API_URL . 'core/v3/stores/' . $this->getApiKey() . '/orders';
            $token = $this->getAccessToken();

            $params['platform'] = 'prestashop';

            $response = static::executeApi($url, $params, 'POST', ['Authorization: Bearer ' . $token]);

            if (is_array($response)) {
                return ['code' => 200, 'response' => $response];
            }

            return ['code' => 400, 'message' => 'Purchase request failed'];
        }

        $url = $this->getPurchasesUrl();

        $params['utoken'] = $this->getAccessToken();
        $params['platform'] = 'prestashop';

        $response = static::executeApi($url, $params, 'POST');

        if (is_array($response)) {
            return ['code' => 200, 'response' => $response];
        }

        return ['code' => 400, 'message' => 'Purchase request failed'];
    }

    public function makePastOrdersRequest($params)
    {
        if (empty($params)) {
            return false;
        }

        $params['platform'] = 'prestashop';

        // Fix H7: route to v3 endpoint when API version is v3
        if ($this->getApiVersion() === 'v3') {
            $url = self::YOTPO_API_URL . 'core/v3/stores/' . $this->getApiKey() . '/orders/mass_create';
            $token = $this->getAccessToken();
            $response = static::executeApi($url, $params, 'POST', ['Authorization: Bearer ' . $token]);
        } else {
            $url = $this->getPurchasesUrl() . '/mass_create';
            $params['utoken'] = $this->getAccessToken();
            $response = static::executeApi($url, $params, 'POST');
        }

        if (is_array($response)) {
            return ['code' => 200, 'response' => $response];
        }

        return ['code' => 400, 'message' => 'Past orders request failed'];
    }

    public function getListOfOrders(array $params = [])
    {
        $url = $this->getPurchasesUrl();
        $params['utoken'] = $this->getAccessToken();

        $response = static::executeApi($url, $params, 'GET');

        if (is_array($response)) {
            return $response;
        }

        return false;
    }

    public function deletePurchases(array $orderIds)
    {
        $url = $this->getPurchasesUrl();
        $token = $this->getAccessToken();
        $url = Tools::url($url, http_build_query(['utoken' => $token]));

        $params = [
            'utoken' => $token,
        ];
        foreach ($orderIds as $id) {
            $params['orders'][] = ['order_id' => (int) $id];
        }

        return static::executeApi($url, $params, 'DELETE');
    }

    public function deletePurchase($orderId)
    {
        $url = $this->getPurchasesUrl();
        $token = $this->getAccessToken();
        $url = Tools::url($url, http_build_query(['utoken' => $token]));

        $params = [
            'utoken' => $token,
            'orders' => [
                ['order_id' => (int) $orderId],
            ],
        ];

        return static::executeApi($url, $params, 'DELETE');
    }

    private function getPurchasesUrl()
    {
        return self::YOTPO_API_URL . 'apps/' . $this->getApiKey() . '/purchases';
    }
}
