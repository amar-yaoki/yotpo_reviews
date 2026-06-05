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

class MyYotpoService
{
    public static function getProductImageUrl($idProduct)
    {
        $idImage = Product::getCover((int) $idProduct);
        $context = Context::getContext();

        $image = new Image($idImage['id_image']);
        if (Validate::isLoadedObject($image)) {
            $media = Media::getMediaPath(_THEME_PROD_DIR_ . $image->getExistingImgPath() . '.' . $image->image_format);
            $link = $context->link->getMediaLink($media);

            return $link;
        }
    }

    public static function getProductModel(Product $product)
    {
        if (Validate::isEan13($product->ean13)) {
            return $product->ean13;
        } elseif (Validate::isUpc($product->upc)) {
            return $product->upc;
        }
    }

    public static function getProductLink($productId)
    {
        return Context::getContext()->link->getProductLink((int) $productId);
    }

    protected static function getProductDescription($product, $langId)
    {
        if (!empty($product['description_short'])) {
            return strip_tags($product['description_short']);
        }

        $fullProduct = new Product((int) $product['id_product'], false, (int) $langId);

        return strip_tags($fullProduct->description);
    }

    /**
     * @param array $params order
     */
    protected static function getMappedOrderDetails($params)
    {
        $cart = Cart::getCartByOrderId((int) $params['id_order']);

        if (Validate::isLoadedObject($cart)) {
            $products = $cart->getProducts();
            if (!empty($products)
            && method_exists('Shop', 'getContextShopID')
            && Shop::getContextShopID() != (int) $cart->id_shop) {
                Shop::initialize();
                $products = $cart->getProducts(true);
            }

            $currency = Currency::getCurrencyInstance((int) $cart->id_currency);
            if (!empty($products)
            && Validate::isLoadedObject($currency)) {
                $data = [];
                $data['order_date'] = $params['date_add'];
                $data['email'] = $params['email'];
                $data['customer_name'] = $params['firstname'] . ' ' . $params['lastname'];
                $data['firstname'] = $params['firstname'];
                $data['lastname'] = $params['lastname'];
                $data['order_id'] = (int) $params['id_order'];
                $data['currency_iso'] = $currency->iso_code;

                $productsArray = [];
                foreach ($products as $product) {
                    $productData = [
                        'url' => static::getProductLink($product['id_product']),
                        'name' => $product['name'],
                        'image' => MyYotpoService::getProductImageUrl((int) $product['id_product']),
                        'description' => static::getProductDescription($product, (int) $params['id_lang']),
                        'price' => $product['price'],
                    ];
                    $productsArray[(int) $product['id_product']] = $productData;
                }
                $data['products'] = $productsArray;

                return $data;
            }
        }
    }

    public static function getAcceptedMapStatuses()
    {
        return json_decode(Configuration::get('MY_YOTPO_OS_FINISHED'));
    }

    public static function getPastOrders()
    {
        $pastOrdersConfig = Configuration::getMultiple([
            'MY_YOTPO_PAST_ORDERS_DAYS_BACK',
            'MY_YOTPO_PAST_ORDERS_LIMIT',
            'MY_YOTPO_PAST_ORDERS_BULK_SIZE',
        ]);

        $orderHistory = Db::getInstance()->ExecuteS(
            'SELECT o.`id_order`,o.`id_lang`, o.`date_add`, c.`firstname`, c.`lastname`, c.`email`
		FROM `' . _DB_PREFIX_ . 'order_history` oh
		LEFT JOIN `' . _DB_PREFIX_ . 'orders` o ON (o.`id_order` = oh.`id_order`)
		LEFT JOIN `' . _DB_PREFIX_ . 'customer` c ON (c.`id_customer` = o.`id_customer`)
		WHERE oh.`id_order_history` IN (SELECT MAX(`id_order_history`)
            FROM `' . _DB_PREFIX_ . 'order_history` GROUP BY `id_order`)
            AND o.`date_add` <  NOW()
            AND DATE_SUB(NOW(), INTERVAL ' . pSQL($pastOrdersConfig['MY_YOTPO_PAST_ORDERS_DAYS_BACK']) . ' day) < o.`date_add`
            AND oh.`id_order_state` IN (' . join(',', static::getAcceptedMapStatuses()) . ')
		LIMIT 0,' . pSQL($pastOrdersConfig['MY_YOTPO_PAST_ORDERS_LIMIT']) . ''
        );

        if (is_array($orderHistory) && count($orderHistory)) {
            $orders = [];
            foreach ($orderHistory as $oh) {
                $mappedOrder = static::getMappedOrderDetails($oh);
                if (!is_null($mappedOrder)) {
                    $orders[] = $mappedOrder;
                }
            }

            $postBulkOrders = array_chunk($orders, $pastOrdersConfig['MY_YOTPO_PAST_ORDERS_BULK_SIZE']);
            $data = [];
            foreach ($postBulkOrders as $index => $bulk) {
                $data[$index] = [];
                $data[$index]['orders'] = $bulk;
                $data[$index]['platform'] = 'prestashop';
            }

            return $data;
        }
    }

    public static function getMailAfterPurchaseData($params)
    {
        $order = new Order((int) $params['id_order']);
        $customer = new Customer((int) $order->id_customer);
        $idLang = Context::getContext()->language->id;

        if (Validate::isLoadedObject($order)
        && Validate::isLoadedObject($customer)) {
            $singleMapParams = [
                'id_order' => (int) $params['id_order'],
                'date_add' => $order->date_add,
                'email' => $customer->email,
                'firstname' => $customer->firstname,
                'lastname' => $customer->lastname,
                'id_lang' => $idLang,
            ];

            $result = MyYotpoService::getMappedOrderDetails($singleMapParams);
            if (!is_null($result) && is_array($result)) {
                $result['platform'] = 'prestashop';

                return $result;
            }
        }
    }

    public static function getInformationFromConfiguration($hookName, $configuration)
    {
        if (!empty($configuration['product'])) {
            $product = $configuration['product'];

            if ($product instanceof Product
            && Validate::isLoadedObject($product)) {
                $productId = $product->id;
            } elseif (!empty($product['id_product'])) {
                $productId = $product['id_product'];
            }
        } elseif ('displayReassurance' == $hookName
        && Tools::getIsset('id_product')) {
            $productId = (int) Tools::getValue('id_product');
        }

        if (!empty($productId)) {
            return ['cache_id' => "myyotpo|{$hookName}|{$productId}"];
        }

        return ['cache_id' => "myyotpo|{$hookName}"];
    }

    public static function getProductBreadCrumbs($product)
    {
        if (!method_exists('Product', 'getProductCategoriesFull')) {
            return;
        }

        $result = [];
        $langId = Context::getContext()->language->id;
        $all_product_subs = Product::getProductCategoriesFull((int) $product->id, (int) $langId);
        if (isset($all_product_subs) && count($all_product_subs) > 0) {
            foreach ($all_product_subs as $subcat) {
                $subCategory = new Category((int) $subcat['id_category'], (int) $langId);
                $subCategory_path = $subCategory->getParentsCategories();

                foreach ($subCategory_path as $key) {
                    $result[] = $key['name'];
                }
            }
        }

        return implode(';', $result);
    }

    public static function getScoreByProductId($productId)
    {
        $reviewApi = new YotpoReview(Configuration::get('MY_YOTPO_API_KEY'), Configuration::get('MY_YOTPO_API_SECRET'));

        $requestResult = $reviewApi->getAverageScore($productId);
        if (is_array($requestResult) && $requestResult['status']['code'] == 200) {
            return $requestResult['response']['bottomline'];
        }

        return false;
    }
}
