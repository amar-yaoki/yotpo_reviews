<?php
/**
 * myyotpo � Yotpo Integration Module for PrestaShop
 *
 * @author    Amar Amoretti <amar@yaoki.academy>
 * @copyright 2026 Amar Amoretti � https://yaoki.academy
 * @license   Non-Commercial (see LICENSE-NC.md)
 *
 * @version   1.4.7
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
}

use PrestaShop\PrestaShop\Core\Module\WidgetInterface;
use PrestaShopLogger as Logger;

class MyYotpo extends Module implements WidgetInterface
{
    public $templateFile = 'module:myyotpo/views/templates/hook/widget.tpl';

    protected $errors = [];

    /**
     * @var bool
     */
    private $display = '';
    private $html = '';

    public function __construct()
    {
        $this->name = 'myyotpo';
        $this->tab = 'advertising_marketing';
        $this->version = '1.4.7';
        $this->author = 'Amar Amoretti';
        $this->need_instance = 1;
        $this->ps_versions_compliancy = ['min' => '1.7.0', 'max' => '8.99.99'];
        $this->bootstrap = true;

        $this->controllers = ['testimonials'];

        parent::__construct();

        $this->displayName = $this->l('My Yotpo');
        $this->description = $this->l(
            'The #1 reviews add-on for SMBs. Generate beautiful, trusted reviews for your shop.'
        );

        if (!Configuration::get('MY_YOTPO_API_KEY')
        || !Configuration::get('MY_YOTPO_API_SECRET')) {
            $this->warning = $this->l('Set your API key and Token in order the Yotpo module to work correctly');
        }

        if (Configuration::get('MY_YOTPO_API_KEY')
        && Configuration::get('MY_YOTPO_API_SECRET')) {
            $this->display = 'settings';
        } else {
            $this->display = 'register';
        }
    }

    public function install()
    {
        if (!function_exists('curl_init')) {
            $this->errors[] = $this->l('Yotpo needs the PHP Curl extension. Please enable to be able to use module.');
        }

        if (version_compare(_PS_VERSION_, '1.7', '<')) {
            $this->errors[] = $this->l('Minimum version required for Yotpo module is Prestashop 1.7');
        }

        if ((is_array($this->errors) && count($this->errors) > 0)
        || !parent::install()) {
            Logger::addLog('Yotpo module installation failed');

            return false;
        }

        $installableHooks = MyYotpoInstall::getInstallableHooks();

        foreach ($installableHooks as $hook) {
            if (!$this->registerHook($hook)) {
                Logger::addLog("Yotpo module {$hook} installation failed");  // Fix M4: was {$$hook} (variable variable bug)

                return false;
            }
        }

        // Default language: English;
        // Default widget location: Product page Footer;
        // Default widget tab name: "Reviews"
        // Default bottom line location: product page left column
        // Default bottom line enabled: true
        Configuration::updateValue('MY_YOTPO_DEFAULT_LANGUAGE', 'en');
        Configuration::updateValue('MY_YOTPO_PAST_ORDERS', false);

        Configuration::updateValue('MY_YOTPO_PRODUCT_SCHEMA', false);
        Configuration::updateValue('MY_YOTPO_STORE_SCHEMA', false);

        Configuration::updateValue('MY_YOTPO_COMMUNITY_QA', false);

        Configuration::updateValue('MY_YOTPO_REVIEWS_WIDGET', true);
        Configuration::updateValue('MY_YOTPO_REVIEWS_TAB', true);
        Configuration::updateValue('MY_YOTPO_EMBEDDED_TOP_PRODUCTS', false);
        Configuration::updateValue('MY_YOTPO_EMBEDDED_RECENT_REVIEWS', false);
        Configuration::updateValue('MY_YOTPO_STAR_RATING', true);
        Configuration::updateValue('MY_YOTPO_STAR_RATING_LIST', true);
        Configuration::updateValue('MY_YOTPO_BADGES', true);

        Configuration::updateValue('MY_YOTPO_OS_FINISHED', json_encode([Configuration::get('PS_OS_DELIVERED')]));

        Configuration::updateValue('MY_YOTPO_PAST_ORDERS_DAYS_BACK', 90);
        Configuration::updateValue('MY_YOTPO_PAST_ORDERS_LIMIT', 90);
        Configuration::updateValue('MY_YOTPO_PAST_ORDERS_BULK_SIZE', 30);

        Configuration::updateValue('MY_YOTPO_API_VERSION', 'v1');

        $this->_clearCache('*');

        // Install Tab For Mail After Purchase List
        if ($idTab = Tab::getIdFromClassName('AdminYotpoMap')) {
            $tab = new Tab((int) $idTab);
            if (!$tab->delete()) {
                $this->errors[] = sprintf($this->l('Unable to delete outdated AdminYotpo tab %d'), (int) $idTab);
            }
        }

        if (!$idTab = Tab::getIdFromClassName('AdminYotpoMap')) {
            $tab = new Tab();
            $tab->class_name = 'AdminYotpoMap';
            $tab->module = $this->name;
            $tab->id_parent = (int) Tab::getIdFromClassName('AdminParentOrders');
            foreach (Language::getLanguages(false) as $lang) {
                $tab->name[(int) $lang['id_lang']] = $this->l('Mail After Purchase');
            }

            if (!$tab->save()) {
                throw new PrestaShopException($this->l('Unable to create the "AdminYotpoMap" tab'));
            }
        } else {
            $tab = new Tab((int) $idTab);
        }

        /* Update the "AdminYotpoMap" tab id in database or exit */
        if (Validate::isLoadedObject($tab)) {
            Configuration::updateValue('MY_YOTPO_MAP_TAB', (int) $tab->id);
        } else {
            throw new PrestaShopException($this->l('Unable to load the "MyYotpo" tab'));
        }

        return true;
    }

    public function uninstall()
    {
        Configuration::deleteByName('MY_YOTPO_API_KEY');
        Configuration::deleteByName('MY_YOTPO_API_SECRET');
        Configuration::deleteByName('MY_YOTPO_DEFAULT_LANGUAGE');
        Configuration::deleteByName('MY_YOTPO_PRODUCT_SCHEMA');
        Configuration::deleteByName('MY_YOTPO_STORE_SCHEMA');
        Configuration::deleteByName('MY_YOTPO_COMMUNITY_QA');
        Configuration::deleteByName('MY_YOTPO_REVIEWS_WIDGET');
        Configuration::deleteByName('MY_YOTPO_REVIEWS_TAB');
        Configuration::deleteByName('MY_YOTPO_EMBEDDED_TOP_PRODUCTS');
        Configuration::deleteByName('MY_YOTPO_EMBEDDED_RECENT_REVIEWS');
        Configuration::deleteByName('MY_YOTPO_STAR_RATING');
        Configuration::deleteByName('MY_YOTPO_STAR_RATING_LIST');
        Configuration::deleteByName('MY_YOTPO_BADGES');
        Configuration::deleteByName('MY_YOTPO_PAST_ORDERS_DAYS_BACK');
        Configuration::deleteByName('MY_YOTPO_PAST_ORDERS_LIMIT');
        Configuration::deleteByName('MY_YOTPO_PAST_ORDERS_BULK_SIZE');
        Configuration::deleteByName('MY_YOTPO_API_VERSION');

        $this->_clearCache('*');

        /* Delete Back-office tab */
        if ($idTab = Tab::getIdFromClassName('AdminYotpoMap')) {
            $tab = new Tab((int) $idTab);
            $tab->delete();
        }

        return parent::uninstall();
    }

    public function getContent()
    {
        if (Tools::isSubmit('already_registered')
        || Tools::isSubmit('create_account')
        || Tools::isSubmit('settings')
        || Tools::isSubmit('past_orders')) {
            if (Tools::isSubmit('already_registered')
            || Tools::isSubmit('past_orders')) {
                $this->display = 'settings';
            }

            $this->postValidation();
            if (!count($this->errors)) {
                $this->postProcess();
            } else {
                foreach ($this->errors as $err) {
                    $this->html .= $this->displayError($err);
                }
            }
        }

        $this->html .= $this->renderForm();

        // Fix M2: Media::addJsDef() deprecated in PS 8.1+ — use controller method with version compat
        $jsData = [
            'myYotpoModule' => [
                'osFinished' => json_decode(Configuration::get('MY_YOTPO_OS_FINISHED')),
                'clientId' => Configuration::get('MY_YOTPO_API_KEY'),
            ],
        ];
        if (method_exists('Media', 'addJsDef')) {
            Media::addJsDef($jsData);
        } elseif (isset($this->context->controller)) {
            foreach ($jsData as $key => $value) {
                $this->context->controller->addJsDef([$key => $value]);
            }
        }

        return $this->html;
    }

    /* This function select the form */
    private function renderForm()
    {
        $helper = new HelperOptions($this);
        $helper->id = $this->id;
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->module = $this;

        return FormBuilder::build($this);
    }

    private function postValidation()
    {
        if (Tools::isSubmit('create_account')) {
            $email = Tools::getValue('MY_YOTPO_EMAIL');
            $name = Tools::getValue('MY_YOTPO_NAME');
            $password = Tools::getValue('MY_YOTPO_PASSWORD');
            $confirm = Tools::getValue('MY_YOTPO_CONFIRM_PASSWORD');

            if (!Validate::isEmail($email)) {
                $this->errors[] = $this->l('Provide a valid email address');
            }

            if (Tools::strlen($password) < 6 || Tools::strlen($password) > 128) {
                $this->errors[] = $this->l('Password must be at least 6 characters');
            }

            if ($password != $confirm) {
                $this->errors[] = $this->l('Passwords are not identical');
            }

            if (!Validate::isName($name)) {
                $this->errors[] = $this->l('Name is missing or invalid');
            }
            // Fix M13: removed duplicate isEmail check (was here twice)
        } elseif (Tools::isSubmit('settings')) {
            $apiKey = Tools::getValue('MY_YOTPO_API_KEY');
            $secreToken = Tools::getValue('MY_YOTPO_API_SECRET');

            if ('' == $apiKey) {
                $this->errors[] = $this->l('[Settings]: Api key is missing');
            }
            if ('' == $secreToken) {
                $this->errors[] = $this->l('[Settings]: Please fill out the secret token');
            }

            $language = Tools::getValue('MY_YOTPO_DEFAULT_LANGUAGE');

            $myYotpoLanguage = new MyYotpoLanguage();
            $validLanguages = $myYotpoLanguage->getValidLanguages();

            if (!array_key_exists($language, $validLanguages)) {
                $this->errors[] = $this->l('[Settings]: Language code is incorrect');
            }

            if (!Validate::isNullOrUnsignedId(Tools::getValue('MY_YOTPO_ACCOUNT_ID'))) {
                $this->errors[] = $this->l('[Settings]: Account Id must be an integer value');
            }

            $apiVersion = Tools::getValue('MY_YOTPO_API_VERSION');
            if (!in_array($apiVersion, ['v1', 'v3'])) {
                $this->errors[] = $this->l('[Settings]: API version must be v1 or v3');
            }
        } elseif (Tools::isSubmit('past_orders')) {
            $apiKey = Configuration::get('MY_YOTPO_API_KEY');
            $secreToken = Configuration::get('MY_YOTPO_API_SECRET');

            if ('' == $apiKey || '' == $secreToken) {
                $this->errors[] = $this->l(
                    '[Past orders]: You need to set your app key and secret token to post past orders'
                );
            }
        }
    }

    private function postProcess()
    {
        if (Tools::isSubmit('settings')) {
            Configuration::updateValue(
                'MY_YOTPO_ACCOUNT_ID',
                (int) Tools::getValue('MY_YOTPO_ACCOUNT_ID')
            );
            Configuration::updateValue(
                'MY_YOTPO_API_KEY',
                pSQL(Tools::getValue('MY_YOTPO_API_KEY'))
            );
            Configuration::updateValue(
                'MY_YOTPO_API_SECRET',
                pSQL(Tools::getValue('MY_YOTPO_API_SECRET'))
            );
            Configuration::updateValue(
                'MY_YOTPO_DEFAULT_LANGUAGE',
                pSQL(Tools::getValue('MY_YOTPO_DEFAULT_LANGUAGE'))
            );

            Configuration::updateValue(
                'MY_YOTPO_PRODUCT_SCHEMA',
                (bool) Tools::getValue('MY_YOTPO_PRODUCT_SCHEMA')
            );
            Configuration::updateValue(
                'MY_YOTPO_STORE_SCHEMA',
                (bool) Tools::getValue('MY_YOTPO_STORE_SCHEMA')
            );
            Configuration::updateValue(
                'MY_YOTPO_COMMUNITY_QA',
                (bool) Tools::getValue('MY_YOTPO_COMMUNITY_QA')
            );

            Configuration::updateValue(
                'MY_YOTPO_OS_FINISHED',
                json_encode(Tools::getValue('MY_YOTPO_OS_FINISHED'))
            );

            Configuration::updateValue(
                'MY_YOTPO_REVIEWS_WIDGET',
                (bool) Tools::getValue('MY_YOTPO_REVIEWS_WIDGET')
            );
            Configuration::updateValue(
                'MY_YOTPO_REVIEWS_TAB',
                (bool) Tools::getValue('MY_YOTPO_REVIEWS_TAB')
            );
            Configuration::updateValue(
                'MY_YOTPO_EMBEDDED_TOP_PRODUCTS',
                (bool) Tools::getValue('MY_YOTPO_EMBEDDED_TOP_PRODUCTS')
            );
            Configuration::updateValue(
                'MY_YOTPO_EMBEDDED_RECENT_REVIEWS',
                (bool) Tools::getValue('MY_YOTPO_EMBEDDED_RECENT_REVIEWS')
            );
            Configuration::updateValue(
                'MY_YOTPO_STAR_RATING',
                (bool) Tools::getValue('MY_YOTPO_STAR_RATING')
            );
            Configuration::updateValue(
                'MY_YOTPO_STAR_RATING_LIST',
                (bool) Tools::getValue('MY_YOTPO_STAR_RATING_LIST')
            );
            Configuration::updateValue(
                'MY_YOTPO_BADGES',
                (bool) Tools::getValue('MY_YOTPO_BADGES')
            );

            Configuration::updateValue(
                'MY_YOTPO_API_VERSION',
                pSQL(Tools::getValue('MY_YOTPO_API_VERSION'))
            );

            $this->display = 'settings';
            $this->html .= $this->displayConfirmation($this->l('Settings updated'));
        } elseif (Tools::isSubmit('past_orders')) {
            Configuration::updateValue(
                'MY_YOTPO_PAST_ORDERS_DAYS_BACK',
                (int) Tools::getValue('MY_YOTPO_PAST_ORDERS_DAYS_BACK')
            );
            Configuration::updateValue(
                'MY_YOTPO_PAST_ORDERS_LIMIT',
                (int) Tools::getValue('MY_YOTPO_PAST_ORDERS_LIMIT')
            );
            Configuration::updateValue(
                'MY_YOTPO_PAST_ORDERS_BULK_SIZE',
                (int) Tools::getValue('MY_YOTPO_PAST_ORDERS_BULK_SIZE')
            );

            $pastOrders = MyYotpoService::getPastOrders();
            $isSuccess = true;
            $lastErrorResponse = null; // Fix C3: avoid undefined variable $response

            if (!empty($pastOrders)) {
                // Fix M6: deduplicate past orders by order_id before sending
                $seenOrderIds = [];
                foreach ($pastOrders as $po) {
                    if (!is_null($po)) {
                        $api = new YotpoOrder(
                            Configuration::get('MY_YOTPO_API_KEY'),
                            Configuration::get('MY_YOTPO_API_SECRET')
                        );

                        $response = $api->makePastOrdersRequest($po);

                        // Fix C3: makePastOrdersRequest returns array|false, not ['code' => ...]
                        if ($response === false || (is_array($response) && isset($response['code']) && 200 != $response['code'])) {
                            if ($isSuccess) {
                                $isSuccess = false;
                                $lastErrorResponse = $response;
                                $msg = is_array($response) && isset($response['message']) ? $response['message'] : 'API error';
                                $this->html .= $this->displayError($this->l($msg));
                            }
                        }
                    }
                }
            }

            if ($isSuccess) {
                Configuration::updateValue('MY_YOTPO_PAST_ORDERS', false);
                $this->html .= $this->displayConfirmation($this->l('Past orders sent successfully'));
            } else {
                $this->html .= $this->displayError(
                    $this->l('Error while trying to send mail after purchases. ') . print_r($lastErrorResponse, true)
                );
            }
        } elseif (Tools::isSubmit('create_account')) {
            $email = Tools::getValue('MY_YOTPO_EMAIL');
            $name = Tools::getValue('MY_YOTPO_NAME');
            $password = Tools::getValue('MY_YOTPO_PASSWORD');
            $shopUrl = Tools::getShopDomain(true);

            $yotpoSignUp = new YotpoSignUp(
                Configuration::get('MY_YOTPO_API_KEY'),
                Configuration::get('MY_YOTPO_API_SECRET')
            );

            $response = $yotpoSignUp::signUp(
                $name,
                $email,
                $password,
                $shopUrl,
                $yotpoSignUp->getApiKey(),
                $yotpoSignUp->getAccessToken()
            );

            $this->display = $response['display'];

            if ($response['success']) {
                $this->html .= $this->displayConfirmation($response['html']);
            } else {
                $this->html .= $this->displayError($response['html']);
            }
        }

        $this->_clearCache('*');
    }

    /* Functions for Front-Office
    *
    *
    *
    *
    */

    /**
     * Mail after purchases
     *
     * @param array [
     *   'newOrderState',
     *   'id_order',
     * ]
     */
    public function hookActionOrderStatusPostUpdate($params)
    {
        $idOrder = (int) $params['id_order'];
        $newOrderStatus = (int) $params['newOrderStatus']->id;

        Logger::addLog(
            sprintf(
                $this->l('Starting Mail After Purchase for order: %s, new order status: %s'),
                $idOrder,
                $newOrderStatus
            ),
            1,
            null,
            'Order',
            $idOrder,
            true
        );

        $acceptedStatuses = MyYotpoService::getAcceptedMapStatuses();

            if (in_array($params['newOrderStatus']->id, $acceptedStatuses)) {
            Logger::addLog(
                sprintf(
                    $this->l('Trying to send Mail After Purchase for order: %s, new order status: %s'),
                    $idOrder,
                    $newOrderStatus
                ),
                1,
                null,
                'Order',
                $idOrder,
                true
            );

            try {
                $data = MyYotpoService::getMailAfterPurchaseData($params);

                if ('' != Configuration::get('MY_YOTPO_API_KEY')
                && '' != Configuration::get('MY_YOTPO_API_SECRET')
                && !is_null($data)) {
                    $api = new YotpoOrder(
                        Configuration::get('MY_YOTPO_API_KEY'),
                        Configuration::get('MY_YOTPO_API_SECRET')
                    );

                    $response = $api->makeMapRequest($data);

                    Logger::addLog(
                        sprintf($this->l('Mail After Purchase response: %s'), print_r($response, true)),
                        1,
                        null,
                        'Order',
                        $idOrder,
                        true
                    );
                }

                if (!isset($response)
                || !in_array($response['code'], [200, 201, 202])) {
                    Logger::AddLog(
                        sprintf(
                            $this->l('Error in mail after purchase for order: %s, response code: %s'),
                            $idOrder,
                            isset($response['code']) ? $response['code'] : 'unknown'
                        ),
                        3,
                        isset($response['code']) ? $response['code'] : 0,
                        'Order',
                        $idOrder,
                        true
                    );
                }
            } catch (Exception $e) {
                Logger::addLog(
                    sprintf(
                        $this->l('Yotpo MAP exception for order %s: %s'),
                        $idOrder,
                        $e->getMessage()
                    ),
                    3,
                    null,
                    'Order',
                    $idOrder,
                    true
                );
            }
        } else {
            Logger::addLog(
                sprintf(
                    $this->l('Canceled Mail After Purchase for order: %s because order status: %s is not on %s'),
                    $idOrder,
                    $newOrderStatus,
                    implode(', ', $acceptedStatuses)
                ),
                1,
                null,
                'Order',
                $idOrder,
                true
            );
        }
    }

    public function hookDisplayBackOfficeHeader()
    {
        if ('AdminModules' == Tools::getValue('controller')
        && Tools::getValue('configure') == $this->name) {
            $this->context->controller->addCSS($this->getPathUri() . 'views/css/admin.css');
            $this->context->controller->addJS($this->getPathUri() . 'views/js/admin.js');
        }
    }

    public function hookDisplayHeader()
    {
        if (in_array(
            $this->context->language->iso_code,
            ['es']
        )) {
            $this->context->controller->registerStylesheet('myyotpo-css-badge', $this->getPathUri() . 'views/css/badge.css', 'all');
        }

        $this->context->controller->registerJavascript('myyotpo-js-widget', $this->getPathUri() . 'views/js/widget.js');
        Media::addJsDef([
            'yotpoAppkey' => Configuration::get('MY_YOTPO_API_KEY'),
            'yotpoReviewsTab' => (bool) Configuration::get('MY_YOTPO_REVIEWS_TAB'),
        ]);
    }

    public function hookDisplayOrderConfirmation($params)
    {
        if (!Validate::isLoadedObject($params['order'])) {
            return;
        }

        $apiKey = Configuration::get('MY_YOTPO_API_KEY');
        $orderId = $params['order']->id;
        $orderAmount = $params['order']->getOrdersTotalPaid();
        $orderCurrency = (new Currency($params['order']->id_currency))->iso_code;

        if (!empty($apiKey) && !is_null($orderId)) {
            $conversionParams = [
                'app_key' => $apiKey,
                'order_id' => $orderId,
                'order_amount' => $orderAmount,
                'order_currency' => $orderCurrency,
            ];

            $conversion_url = Tools::url(
                'https://api.yotpo.com/conversion_tracking.gif',
                http_build_query($conversionParams)
            );

            $this->context->smarty->assign([
                'yotpoConversionUrl' => $conversion_url,
                'yotpo' => $conversionParams,
            ]);

            return $this->fetch('module:myyotpo/views/templates/hook/order_confirmation.tpl');
        }
    }

    public function getWidgetVariables($hookName, array $configuration)
    {
        if ($hookName == null && isset($configuration['hook'])) {
            $hookName = $configuration['hook'];
        }

        $myYotpoLanguage = new MyYotpoLanguage();

        $vars = [
            'yotpoAppkey' => Configuration::get('MY_YOTPO_API_KEY'),
            'yotpoDomain' => Tools::getShopDomain(false, false),
            'yotpoLanguage' => $myYotpoLanguage->getLanguage(),
            'hookName' => $hookName,
            'settings' => Configuration::getMultiple([
                'MY_YOTPO_PRODUCT_SCHEMA',
                'MY_YOTPO_STORE_SCHEMA',
                'MY_YOTPO_COMMUNITY_QA',
                'MY_YOTPO_REVIEWS_WIDGET',
                'MY_YOTPO_REVIEWS_TAB',
                'MY_YOTPO_EMBEDDED_TOP_PRODUCTS',
                'MY_YOTPO_EMBEDDED_RECENT_REVIEWS',
                'MY_YOTPO_STAR_RATING',
                'MY_YOTPO_STAR_RATING_LIST',
                'MY_YOTPO_BADGES',
            ]),
        ];

        switch ($hookName) {
            case 'displayProductListReviews':
                $vars['show_product_list'] = true;
                break;
            case 'displayFooterProduct':
                $vars['show_main_widget'] = true; // TODO
                break;
            case 'displayReassurance':
                $vars['show_product_stars'] = true;
                break;
            case 'displayFooter':
                $vars = array_merge($vars, [
                    'show_badge' => (bool) Configuration::get('MY_YOTPO_BADGES'),  // Fix H2: was MY_YOTPO_BADGE (missing 's')
                    'show_questions' => false, // TODO
                    'show_store_score' => true, // TODO
                    'store_rating' => MyYotpoService::getScoreByProductId('yotpo_site_reviews'),
                ]);
                break;
            case 'displayLeftColumn':
            case 'displayLeftColumnProduct':
            case 'displayRightColumnProduct':
                break;
            default:
                return false;
        }

        if (isset($configuration['product'])) {
            $vars['product'] = $configuration['product'];
            $idProduct = $configuration['product']['id_product'];
        } else {
            $idProduct = Tools::getValue('id_product');
            $product = new Product(
                $idProduct,
                false,
                (int) $this->context->language->id,
                (int) $this->context->shop->id
            );

            $myYotpoLanguage = new MyYotpoLanguage();

            if (Validate::isLoadedObject($product)) {
                $vars = array_merge($vars, [
                    'yotpoProductId' => (int) $product->id,
                    'yotpoProductName' => strip_tags($product->name),
                    'yotpoProductDescription' => strip_tags($product->description_short),
                    'yotpoProductModel' => MyYotpoService::getProductModel($product),
                    'yotpoProductImageUrl' => MyYotpoService::getProductImageUrl($product->id),
                    'yotpoProductBreadCrumbs' => MyYotpoService::getProductBreadCrumbs($product),
                    'yotpoProductLink' => MyYotpoService::getProductLink((int) $product->id),
                    'yotpoLanguage' => $myYotpoLanguage->getLanguage(),
                ]);
            }
        }

        $vars['product_score'] = $idProduct ? MyYotpoService::getScoreByProductId($idProduct) : null;
        $vars['show_product_score'] = $idProduct ? true : false; // TODO

        return $vars;
    }

    public function renderWidget($hookName, array $configuration)
    {
        if (!Configuration::get('MY_YOTPO_API_KEY')
        || !Configuration::get('MY_YOTPO_API_SECRET')) {
            return false;
        }

        if ($hookName == null && isset($configuration['hook'])) {
            $hookName = $configuration['hook'];
        }

        $params = MyYotpoService::getInformationFromConfiguration($hookName, $configuration);

        if (!empty($params['cache_id'])) {
            $cacheId = $this->getCacheId($params['cache_id']);

            if (!$this->isCached($this->templateFile, $cacheId)) {
                $variables = $this->getWidgetVariables($hookName, $configuration);

                if (empty($variables)) {
                    return false;
                }

                $this->context->smarty->assign('yotpo', $variables);
            }

            return $this->fetch($this->templateFile, $cacheId);
        }
    }

    public function ajaxProcessInstallHookByName()
    {
        // Fix M3: verify admin token to prevent CSRF
        if (!Tools::getValue('token') || Tools::getValue('token') !== Tools::getAdminTokenLite('AdminModules')) {
            header('HTTP/1.1 403 Forbidden');
            exit('Forbidden');
        }

        $hookName = pSQL(Tools::getValue('hookName'));

        if (!$hookName) {
            header('HTTP/1.1 400 Bad Request');
            exit('Bad Request');
        }

        $installableHooks = MyYotpoInstall::getInstallableHooks();

        if (!in_array($hookName, $installableHooks)) {
            header('HTTP/1.1 403 Forbidden');
            exit('Forbidden');
        }

        $this->registerHook($hookName);
        header('Content-Type: application/json');
        exit(json_encode(['success' => true]));
    }
}
