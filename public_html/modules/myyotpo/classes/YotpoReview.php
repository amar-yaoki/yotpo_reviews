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

class YotpoReview extends HttpClient
{
    /**
     * Returns the average score and total reviews for a product or the whole store.
     * Supports both API v1 (legacy) and v3 (Core API).
     *
     * @param int|string $productSku  Product ID, 'yotpo_site_reviews', or 'all_products'
     *
     * @return array|false Response array or false on error
     */
    public function getAverageScore($productSku = 'yotpo_site_reviews')
    {
        if (!Validate::isNullOrUnsignedId($productSku)
        && 'yotpo_site_reviews' != $productSku
        && 'all_products' != $productSku) {
            return false;
        }

        // Fix H7: route to v3 endpoint when API version is v3
        if ($this->getApiVersion() === 'v3') {
            return $this->getAverageScoreV3($productSku);
        }

        return $this->getAverageScoreV1($productSku);
    }

    /**
     * v1 (legacy) average score endpoint.
     */
    private function getAverageScoreV1($productSku)
    {
        if (Validate::isNullOrUnsignedId($productSku) || 'yotpo_site_reviews' == $productSku) {
            $url = self::YOTPO_API_URL . 'products/' . $this->getApiKey() . '/' . $productSku . '/bottomline';
        } else {
            $url = self::YOTPO_API_URL . 'apps/' . $this->getApiKey() . '/bottom_lines?utoken=' . $this->getAccessToken();
        }

        $curl = curl_init();
        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
        ];
        curl_setopt_array($curl, $options);

        $raw = curl_exec($curl);
        $curlError = curl_error($curl);  // Fix H5: capture curl errors
        $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($curlError) {
            \PrestaShopLogger::addLog('Yotpo cURL error (getAverageScore v1): ' . $curlError, 3, null, 'Yotpo', 0, true);
            return false;
        }

        $content = json_decode($raw, true);
        if (200 === $code && is_array($content)) {
            return $content;
        }

        return false;
    }

    /**
     * v3 (Core API) average score endpoint.
     * Maps response to same structure as v1 for compatibility.
     */
    private function getAverageScoreV3($productSku)
    {
        $token = $this->getAccessToken();
        $headers = ['Authorization: Bearer ' . $token];

        if ('yotpo_site_reviews' === $productSku || 'all_products' === $productSku) {
            // Store-level stats
            $url = self::YOTPO_API_URL . 'core/v3/stores/' . $this->getApiKey() . '/reviews/stats';
            $response = static::executeApi($url, [], 'GET', $headers);

            if (!is_array($response)) {
                return false;
            }

            // Normalize to v1-compatible structure
            return [
                'status' => ['code' => 200],
                'response' => [
                    'bottomline' => [
                        'average_score' => $response['data']['average_score'] ?? 0,
                        'total_reviews' => $response['data']['total_reviews'] ?? 0,
                    ],
                ],
            ];
        } else {
            // Product-level stats
            $url = self::YOTPO_API_URL . 'core/v3/stores/' . $this->getApiKey() . '/products/' . (int) $productSku . '/reviews/stats';
            $response = static::executeApi($url, [], 'GET', $headers);

            if (!is_array($response)) {
                return false;
            }

            return [
                'status' => ['code' => 200],
                'response' => [
                    'bottomline' => [
                        'average_score' => $response['data']['average_score'] ?? 0,
                        'total_reviews' => $response['data']['total_reviews'] ?? 0,
                    ],
                ],
            ];
        }
    }
}
