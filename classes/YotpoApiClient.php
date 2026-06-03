<?php
/**
 * Yotpo API Client — supports API v1 (legacy) and Core API v3
 *
 * @author    Amar Amoretti — https://yaoki.academy
 * @license   MIT
 */

class YotpoApiClient
{
    const API_V1 = 'v1';
    const API_V3 = 'v3';

    private $accessToken;
    private $appKey;
    private $storeId;

    public function __construct($accessToken, $appKey, $storeId = null)
    {
        $this->accessToken = $accessToken;
        $this->appKey = $appKey;
        $this->storeId = $storeId;
    }

    public function submitOrder($order, $apiVersion = self::API_V1)
    {
        if ($apiVersion === self::API_V3) {
            return $this->submitOrderV3($order);
        }
        return $this->submitOrderV1($order);
    }

    private function submitOrderV1($order)
    {
        $url = 'https://api.yotpo.com/apps/' . urlencode($this->appKey) . '/purchases';

        $customer = $this->getCustomerData($order);
        $lineItems = $this->getLineItems($order);

        $payload = [
            'utoken' => $this->accessToken,
            'email' => $customer['email'],
            'customer_name' => $customer['firstname'] . ' ' . $customer['lastname'],
            'order_id' => (int) $order->id,
            'order_date' => $order->date_add,
            'currency_iso' => $order->getCurrency()->iso_code,
            'products' => [],
        ];

        foreach ($lineItems as $item) {
            $payload['products'][] = [
                'name' => $item['name'],
                'url' => $item['url'],
                'image' => $item['image_url'],
                'description' => $item['description'],
                'price' => $item['unit_price_tax_incl'],
                'product_id' => $item['product_id'],
            ];
        }

        return $this->post($url, $payload);
    }

    private function submitOrderV3($order)
    {
        if (empty($this->storeId)) {
            PrestaShopLogger::addLog('Yotpo v3: Store ID is required', 2);
            return false;
        }

        $url = 'https://api.yotpo.com/core/v3/stores/' . urlencode($this->storeId) . '/orders';

        $customer = $this->getCustomerData($order);
        $lineItems = $this->getLineItems($order);

        $payload = [
            'external_id' => (string) $order->id,
            'order_date' => $order->date_add,
            'email' => $customer['email'],
            'customer' => [
                'firstname' => $customer['firstname'],
                'lastname' => $customer['lastname'],
            ],
            'line_items' => [],
        ];

        foreach ($lineItems as $item) {
            $payload['line_items'][] = [
                'external_id' => (string) $item['product_id'],
                'product_name' => $item['name'],
                'product_url' => $item['url'],
                'image_src' => $item['image_url'],
                'price' => (float) $item['unit_price_tax_incl'],
                'currency' => $order->getCurrency()->iso_code,
            ];
        }

        return $this->post($url, $payload, true);
    }

    private function getCustomerData($order)
    {
        $customer = $order->getCustomer();
        $address = $order->getAddressCollection();
        $firstAddress = reset($address);

        return [
            'email' => $customer->email,
            'firstname' => $firstAddress ? $firstAddress->firstname : $customer->firstname,
            'lastname' => $firstAddress ? $firstAddress->lastname : $customer->lastname,
        ];
    }

    private function getLineItems($order)
    {
        $items = [];
        $products = $order->getProducts();

        foreach ($products as $product) {
            $idProduct = (int) $product['product_id'];
            $productObj = new Product($idProduct, false, Configuration::get('PS_LANG_DEFAULT'));
            $cover = Product::getCover($idProduct);

            $items[] = [
                'product_id' => $idProduct,
                'name' => $product['product_name'],
                'url' => $productObj->getLink(),
                'image_url' => $cover
                    ? Context::getContext()->link->getImageLink(
                        $productObj->link_rewrite,
                        $idProduct . '-' . $cover['id_image']
                    )
                    : '',
                'description' => strip_tags($productObj->description_short),
                'unit_price_tax_incl' => (float) $product['unit_price_tax_incl'],
                'quantity' => (int) $product['product_quantity'],
            ];
        }

        return $items;
    }

    private function post($url, $payload, $useBearer = false)
    {
        $headers = ['Content-Type: application/json', 'Accept: application/json'];

        if ($useBearer) {
            $headers[] = 'Authorization: Bearer ' . $this->accessToken;
        }

        $json = json_encode($payload);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            PrestaShopLogger::addLog('Yotpo API curl error: ' . $error, 2);
            return false;
        }

        $validCodes = [200, 201, 202];
        if (!in_array($httpCode, $validCodes)) {
            $truncated = mb_strlen($response) > 500 ? mb_substr($response, 0, 500) . '...' : $response;
            PrestaShopLogger::addLog(
                sprintf('Yotpo API HTTP %d: %s', $httpCode, $truncated),
                2
            );
            return false;
        }

        return true;
    }
}
