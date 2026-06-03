<?php
/**
 * Yotpo Reviews for PrestaShop
 *
 * @author    Amar Amoretti — https://yaoki.academy
 * @license   MIT
 * @version   1.0.0
 *
 * Integrates Yotpo product reviews, star ratings, and post-purchase
 * email requests. Supports both Yotpo API v1 (legacy) and Core API v3.
 * Compatible with PrestaShop 1.7.x through 8.x.
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once dirname(__FILE__) . '/classes/YotpoOAuth.php';
require_once dirname(__FILE__) . '/classes/YotpoApiClient.php';

class Yotpo_Reviews extends Module
{
    const CONFIG_APP_KEY = 'YOTPO_APP_KEY';
    const CONFIG_SECRET = 'YOTPO_SECRET';
    const CONFIG_STORE_ID = 'YOTPO_STORE_ID';
    const CONFIG_GUID = 'YOTPO_GUID';
    const CONFIG_API_VERSION = 'YOTPO_API_VERSION';

    public function __construct()
    {
        $this->name = 'yotpo_reviews';
        $this->tab = 'advertising_marketing';
        $this->version = '1.0.0';
        $this->author = 'Amar Amoretti — yaoki.academy';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '1.7.0',
            'max' => _PS_VERSION_,
        ];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Yotpo Reviews');
        $this->description = $this->l('Yotpo product reviews, star ratings, and post-purchase emails (API v1 & v3).');
        $this->confirmUninstall = $this->l('Are you sure you want to uninstall Yotpo Reviews?');
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('displayHeader')
            && $this->registerHook('displayProductAdditionalInfo')
            && $this->registerHook('displayReassurance')
            && $this->registerHook('actionOrderStatusPostUpdate')
            && $this->installTab();
    }

    public function uninstall()
    {
        return $this->uninstallTab()
            && Configuration::deleteByName(self::CONFIG_APP_KEY)
            && Configuration::deleteByName(self::CONFIG_SECRET)
            && Configuration::deleteByName(self::CONFIG_STORE_ID)
            && Configuration::deleteByName(self::CONFIG_GUID)
            && Configuration::deleteByName(self::CONFIG_API_VERSION)
            && parent::uninstall();
    }

    private function installTab()
    {
        $tab = new Tab();
        $tab->active = 1;
        $tab->class_name = 'AdminYotpoReviews';
        $tab->name = [];
        foreach (Language::getLanguages(true) as $lang) {
            $tab->name[$lang['id_lang']] = 'Yotpo Reviews';
        }
        $tab->id_parent = (int) Tab::getIdFromClassName('AdminModules');
        $tab->module = $this->name;

        return $tab->add();
    }

    private function uninstallTab()
    {
        $tabId = (int) Tab::getIdFromClassName('AdminYotpoReviews');
        if ($tabId) {
            $tab = new Tab($tabId);
            return $tab->delete();
        }
        return true;
    }

    public function getContent()
    {
        $output = '';

        if (Tools::isSubmit('submit' . $this->name)) {
            $appKey = Tools::getValue(self::CONFIG_APP_KEY);
            $secret = Tools::getValue(self::CONFIG_SECRET);
            $storeId = Tools::getValue(self::CONFIG_STORE_ID);
            $apiVersion = Tools::getValue(self::CONFIG_API_VERSION);

            if (empty($appKey) || empty($secret)) {
                $output .= $this->displayError($this->l('App Key and Secret are required.'));
            } else {
                Configuration::updateValue(self::CONFIG_APP_KEY, $appKey);
                Configuration::updateValue(self::CONFIG_SECRET, $secret);
                Configuration::updateValue(self::CONFIG_STORE_ID, $storeId);
                Configuration::updateValue(self::CONFIG_API_VERSION, $apiVersion);

                $guid = Configuration::get(self::CONFIG_GUID);
                if (empty($guid)) {
                    $guid = Tools::passwdGen(16);
                    Configuration::updateValue(self::CONFIG_GUID, $guid);
                }

                $output .= $this->displayConfirmation($this->l('Settings saved.'));

                if ($apiVersion === 'v3' && empty($storeId)) {
                    $output .= $this->displayError($this->l('Store ID is required for Core API v3.'));
                } else {
                    $oauth = new YotpoOAuth($appKey, $secret);
                    $token = $oauth->getAccessToken();
                    if ($token) {
                        $output .= $this->displayConfirmation(
                            sprintf($this->l('Yotpo connection successful. Using API %s.'), $apiVersion)
                        );
                    } else {
                        $output .= $this->displayError(
                            $this->l('Yotpo connection failed. Check your credentials and verify your Yotpo account is active.')
                        );
                    }
                }
            }
        }

        return $output . $this->renderForm();
    }

    private function renderForm()
    {
        $fieldsForm = [
            'form' => [
                'legend' => [
                    'title' => $this->l('Yotpo API Settings'),
                    'icon' => 'icon-cog',
                ],
                'input' => [
                    [
                        'type' => 'text',
                        'label' => $this->l('App Key'),
                        'name' => self::CONFIG_APP_KEY,
                        'required' => true,
                        'desc' => $this->l('Find in Yotpo Admin > Settings > API Keys.'),
                    ],
                    [
                        'type' => 'text',
                        'label' => $this->l('Secret'),
                        'name' => self::CONFIG_SECRET,
                        'required' => true,
                        'desc' => $this->l('Your Yotpo API secret.'),
                    ],
                    [
                        'type' => 'text',
                        'label' => $this->l('Store ID'),
                        'name' => self::CONFIG_STORE_ID,
                        'required' => false,
                        'desc' => $this->l('Required for Core API v3. Found in Yotpo Admin > Settings.'),
                    ],
                    [
                        'type' => 'select',
                        'label' => $this->l('API Version'),
                        'name' => self::CONFIG_API_VERSION,
                        'required' => true,
                        'options' => [
                            'query' => [
                                ['id' => 'v1', 'name' => 'API v1 (legacy)'],
                                ['id' => 'v3', 'name' => 'Core API v3'],
                            ],
                            'id' => 'id',
                            'name' => 'name',
                        ],
                        'desc' => $this->l('v1 works on all Yotpo accounts. v3 requires Core API access — contact Yotpo support to enable it.'),
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Save'),
                    'class' => 'btn btn-default pull-right',
                ],
            ],
        ];

        $helper = new HelperForm();
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->title = $this->displayName;
        $helper->submit_action = 'submit' . $this->name;
        $helper->default_form_language = (int) Configuration::get('PS_LANG_DEFAULT');

        $helper->fields_value[self::CONFIG_APP_KEY] = Configuration::get(self::CONFIG_APP_KEY);
        $helper->fields_value[self::CONFIG_SECRET] = Configuration::get(self::CONFIG_SECRET);
        $helper->fields_value[self::CONFIG_STORE_ID] = Configuration::get(self::CONFIG_STORE_ID);
        $helper->fields_value[self::CONFIG_API_VERSION] = Configuration::get(self::CONFIG_API_VERSION, 'v1');

        return $helper->generateForm([$fieldsForm]);
    }

    public function hookDisplayHeader($params)
    {
        $appKey = Configuration::get(self::CONFIG_APP_KEY);
        if (empty($appKey)) {
            return '';
        }

        $this->context->controller->registerStylesheet(
            'yotpo-css',
            $this->_path . 'views/css/yotpo.css',
            ['media' => 'all', 'priority' => 200]
        );

        $this->context->controller->registerJavascript(
            'yotpo-widget',
            '//staticw2.yotpo.com/' . urlencode($appKey) . '/widget.js',
            ['server' => 'remote', 'position' => 'bottom', 'priority' => 200]
        );

        return '';
    }

    public function hookDisplayProductAdditionalInfo($params)
    {
        $appKey = Configuration::get(self::CONFIG_APP_KEY);
        if (empty($appKey)) {
            return '';
        }

        $productId = isset($params['product']['id_product'])
            ? (int) $params['product']['id_product']
            : (isset($params['id_product']) ? (int) $params['id_product'] : 0);

        if ($productId < 1) {
            return '';
        }

        $product = new Product($productId, false, $this->context->language->id);
        if (!Validate::isLoadedObject($product)) {
            return '';
        }

        $cover = Product::getCover($productId);
        $imageUrl = $cover
            ? $this->context->link->getImageLink($product->link_rewrite, $productId . '-' . $cover['id_image'])
            : '';

        $this->context->smarty->assign([
            'yotpo_app_key' => $appKey,
            'yotpo_product_id' => $productId,
            'yotpo_product_name' => $product->name,
            'yotpo_product_url' => $this->context->link->getProductLink($product),
            'yotpo_product_image' => $imageUrl,
            'yotpo_product_description' => strip_tags($product->description_short),
            'yotpo_product_price' => $product->getPrice(true),
        ]);

        return $this->display(__FILE__, 'views/templates/front/star_rating.tpl');
    }

    public function hookDisplayReassurance($params)
    {
        $appKey = Configuration::get(self::CONFIG_APP_KEY);
        if (empty($appKey)) {
            return '';
        }

        $this->context->smarty->assign([
            'yotpo_app_key' => $appKey,
            'yotpo_guid' => Configuration::get(self::CONFIG_GUID),
        ]);

        return $this->display(__FILE__, 'views/templates/front/badge.tpl');
    }

    public function hookActionOrderStatusPostUpdate($params)
    {
        $appKey = Configuration::get(self::CONFIG_APP_KEY);
        $secret = Configuration::get(self::CONFIG_SECRET);
        $storeId = Configuration::get(self::CONFIG_STORE_ID);
        $apiVersion = Configuration::get(self::CONFIG_API_VERSION, 'v1');

        if (empty($appKey) || empty($secret)) {
            return;
        }

        if ($apiVersion === 'v3' && empty($storeId)) {
            PrestaShopLogger::addLog('Yotpo: Store ID missing for API v3', 2);
            return;
        }

        $newOrderStatus = $params['newOrderStatus'];
        $validStatuses = [
            (int) Configuration::get('PS_OS_DELIVERED'),
            (int) Configuration::get('PS_OS_SHIPPING'),
        ];

        if (!in_array((int) $newOrderStatus->id, $validStatuses)) {
            return;
        }

        $order = $params['order'];
        if (!Validate::isLoadedObject($order)) {
            return;
        }

        try {
            $oauth = new YotpoOAuth($appKey, $secret);
            $token = $oauth->getAccessToken();
            if (!$token) {
                PrestaShopLogger::addLog('Yotpo: OAuth failed — check credentials', 2);
                return;
            }

            $client = new YotpoApiClient($token, $appKey, $storeId);
            $result = $client->submitOrder($order, $apiVersion);

            if ($result) {
                PrestaShopLogger::addLog(
                    sprintf('Yotpo: Order #%d submitted via API %s', $order->id, $apiVersion),
                    1
                );
            } else {
                PrestaShopLogger::addLog(
                    sprintf('Yotpo: Order #%d submission failed (API %s)', $order->id, $apiVersion),
                    2
                );
            }
        } catch (Exception $e) {
            PrestaShopLogger::addLog('Yotpo: ' . $e->getMessage(), 3);
        }
    }
}
