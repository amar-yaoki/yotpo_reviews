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

class YotpoReview extends HttpClient
{
    /**
     * @param intval $product_sku
     *
     * @return array|false $response or boolean false
     */
    public function getAverageScore($productSku = 'yotpo_site_reviews')
    {
        if (!Validate::isNullOrUnsignedId($productSku)
        && 'yotpo_site_reviews' != $productSku
        && 'all_products' != $productSku) {
            return false;
        }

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
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
        ];
        curl_setopt_array($curl, $options);

        $content = json_decode(curl_exec($curl), true);
        $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if (200 === $code && is_array($content)) {
            return $content;
        }

        return false;
    }
}
