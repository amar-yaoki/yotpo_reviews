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

class AdminYotpoMapController extends ModuleAdminController
{
    public $toolbar_title;
    protected $statuses_array = [];
    private $purchases = [];

    public function __construct()
    {
        $this->bootstrap = true;
        $this->table = 'purchases';
        $this->className = '';
        $this->lang = false;
        // $this->addRowAction('view');
        $this->explicitSelect = true;
        $this->allow_export = true;
        $this->deleted = false;
        $this->context = Context::getContext();
        $this->_default_pagination = 10;
        $this->_pagination = [10, 20, 50, 100, 300, 1000];
        $this->identifier = 'id_order';
        $this->specificConfirmDelete = true;

        parent::__construct();

        $this->bulk_actions = [
            'delete' => [
                'text' => $this->module->l('Delete'),
                'confirm' => $this->module->l('Delete selected orders?'),
                'icon' => 'icon-trash',
            ],
        ];

        $this->fields_list = [
            'order_id' => [
                'title' => $this->module->l('Order Id'),
                'type' => 'text',
                'orderby' => false,
                'search' => false,
            ],
            'order_line_id' => [
                'title' => $this->module->l('Id'),
                'type' => 'text',
                'orderby' => false,
                'search' => false,
            ],
            'order_date' => [
                'title' => $this->module->l('Order date'),
                'type' => 'date',
                'orderby' => false,
                'search' => false,
            ],
            'user_email' => [
                'title' => $this->module->l('User email'),
                'type' => 'text',
                'orderby' => false,
                'search' => false,
            ],
            'user_name' => [
                'title' => $this->module->l('User name'),
                'type' => 'text',
                'orderby' => false,
                'search' => false,
            ],
            'product_name' => [
                'title' => $this->module->l('Product name'),
                'type' => 'text',
                'orderby' => false,
                'search' => false,
            ],
            'product_sku' => [
                'title' => $this->module->l('Product sku'),
                'type' => 'text',
                'orderby' => false,
                'search' => false,
            ],
            'product_description' => [
                'title' => $this->module->l('Product description'),
                'type' => 'text',
                'orderby' => false,
                'search' => false,
            ],
            'created_at' => [
                'title' => $this->module->l('Created at'),
                'type' => 'date',
                'orderby' => false,
                'search' => false,
            ],
        ];
    }

    public function renderList()
    {
        $this->addRowAction('view');
        $this->addRowAction('delete');

        return parent::renderList();
    }

    public function getList(
        $id_lang,
        $order_by = null,
        $order_way = null,
        $start = 0,
        $limit = null,
        $id_lang_shop = false
    ) {
        if (!isset($this->list_id)) {
            $this->list_id = $this->table;
        }

        // Count
        $use_limit = true;
        if (false === $limit) {
            $use_limit = false;
        } elseif (empty($limit)) {
            if (isset($this->context->cookie->{$this->list_id . '_pagination'})
            && $this->context->cookie->{$this->list_id . '_pagination'}) {
                $limit = $this->context->cookie->{$this->list_id . '_pagination'};
            } else {
                $limit = $this->_default_pagination;
            }
        }

        $limit = (int) Tools::getValue($this->list_id . '_pagination', $limit);
        if (in_array($limit, $this->_pagination)
        && $limit != $this->_default_pagination) {
            $this->context->cookie->{$this->list_id . '_pagination'} = $limit;
        } else {
            unset($this->context->cookie->{$this->list_id . '_pagination'});
        }

        // Page
        $page = 1;
        if ((int) Tools::getValue('submitFilter' . $this->list_id)) {
            $page = (int) Tools::getValue('submitFilter' . $this->list_id);
        }

        // API call
        $params = [
            'page' => $page,
            'count' => $limit != $this->_default_pagination ? $limit : $this->_default_pagination,
        ];

        $yotpoOrder = new YotpoOrder(
            Configuration::get('MY_YOTPO_API_KEY'),
            Configuration::get('MY_YOTPO_API_SECRET')
        );

        $response = $yotpoOrder->getListOfOrders($params);

        if ($response && $response['status']['code'] == 200
        && !empty($response['response']['purchases'])) {
            // $this->_list =  array_reverse($response['response']['purchases']);
            $this->_list = $response['response']['purchases'];
        }

        if (is_array($this->_list) && count($this->_list)) {
            foreach ($this->_list as $key => $item) {
                $this->_list[$key]['id_' . $this->table] = $item['order_line_id'];
                $this->_list[$key]['id_order'] = $item['order_id'];
                if (isset($item['created_at'])) {
                    $this->_list[$key]['created_at'] = date('Y-m-d', strtotime($item['created_at']));
                }

                if (isset($item['order_date'])) {
                    $this->_list[$key]['order_date'] = date('Y-m-d', strtotime($item['order_date']));
                }
            }
        }

        $this->_listTotal = !empty($response['response']['total_purchases']) ? $response['response']['total_purchases'] : 0;
    }

    public function renderKpis()
    {
        $time = time();
        $kpis = [];

        $yotpoReview = new YotpoReview(
            Configuration::get('MY_YOTPO_API_KEY'),
            Configuration::get('MY_YOTPO_API_SECRET')
        );

        $response = $yotpoReview->getAverageScore('yotpo_site_reviews');
        if (isset($response['status']['code']) && $response['status']['code'] === 200) {
            $site_average = (float) $response['response']['bottomline']['average_score'];
            $site_count = (int) $response['response']['bottomline']['total_reviews'];

            $helper = new HelperKpi();
            $helper->id = 'box-conversion-rate';
            $helper->icon = 'icon-comment';
            // $helper->chart = true;
            $helper->color = 'color1';
            $helper->title = $this->l('Site Reviews', null, null, false);
            $helper->subtitle = $site_count . ' ' . $this->l('reviews', null, null, false);
            $helper->value = round($site_average, 1) . ' / 5.0';
            $kpis[] = $helper->generate();

            $response = $yotpoReview->getAverageScore('all_products');
            if (isset($response['status']['code']) && $response['status']['code'] === 200) {
                if (is_array($response['response']['bottomlines']) && count($response['response']['bottomlines'])) {
                    $reviews = [];
                    $count = 0;
                    foreach ($response['response']['bottomlines'] as $item) {
                        if ('yotpo_site_reviews' != $item['domain_key']) {
                            $reviews[] = (float) ($item['product_score'] * $item['total_reviews']);
                            $count += (int) $item['total_reviews'];
                        }
                    }

                    $average_score = array_sum($reviews) / $count;

                    $helper = new HelperKpi();
                    $helper->id = 'box-conversion-rate';
                    $helper->icon = 'icon-shopping-cart';
                    // $helper->chart = true;
                    $helper->color = 'color2';
                    $helper->title = $this->l('Products', null, null, false);
                    $helper->subtitle = $count . ' ' . $this->l('reviews', null, null, false);
                    $helper->value = round($average_score, 1) . ' / 5.0';
                    $kpis[] = $helper->generate();

                    // Grand total
                    $helper = new HelperKpi();
                    $helper->id = 'box-conversion-rate';
                    $helper->icon = 'icon-plus';
                    // $helper->chart = true;
                    $helper->color = 'color3';
                    $helper->title = $this->l('Total', null, null, false);
                    $helper->subtitle = ($count + $site_count) . ' ' . $this->l('reviews', null, null, false);
                    $helper->value = round((($average_score * $count) + ($site_average * $site_count)) / ($count + $site_count), 1) . ' / 5.0';
                    $kpis[] = $helper->generate();
                }
            }

            $helper = new HelperKpiRow();
            $helper->kpis = $kpis;

            return $helper->generate();
        }
    }

    public function renderView()
    {
        $id_order = (int) Tools::getValue('id_order');
        $back = self::$currentIndex . '&token=' . (Tools::getValue('token') ? Tools::getValue('token') : $this->token);
        $link = $this->context->link->getAdminLink('AdminOrders');

        Tools::redirectAdmin($link . '&id_order=' . $id_order . '&vieworder&back=' . urlencode($back));
    }

    public function processDelete()
    {
        if (Tools::isSubmit('delete' . $this->table)
        && Tools::getIsset($this->identifier)) {
            $yotpoOrder = new YotpoOrder(
                Configuration::get('MY_YOTPO_API_KEY'),
                Configuration::get('MY_YOTPO_API_SECRET')
            );

            $id_order = (int) Tools::getValue($this->identifier);
            if ($yotpoOrder->deletePurchase($id_order)) {
                $this->redirect_after = self::$currentIndex . '&conf=2&token=' . $this->token;
            } else {
                $this->errors[] = sprintf('An error occurred when trying to delete element %06d', $id_order);
            }
        }
    }

    public function processBulkDelete()
    {
        if (is_array($this->boxes) && count($this->boxes)) {
            $yotpoOrder = new YotpoOrder(
                Configuration::get('MY_YOTPO_API_KEY'),
                Configuration::get('MY_YOTPO_API_SECRET')
            );

            if ($response = $yotpoOrder->deletePurchase($this->boxes)) {
                $this->redirect_after = self::$currentIndex . '&conf=2&token=' . $this->token;
            } else {
                $this->errors[] = sprintf(
                    $this->module->l('An ocurred has occurred when trying to delete element %s'),
                    json_encode($response)
                );
            }
        }

        if (!count($this->errors)) {
            return true;
        }

        return false;
    }
}
