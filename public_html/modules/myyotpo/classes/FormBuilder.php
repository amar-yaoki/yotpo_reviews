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

class FormBuilder
{
    protected static function helperOption($module)
    {
        $helper = new HelperOptions($module);
        $helper->id = $module->id;
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $module->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->module = $module;

        return $helper;
    }

    public static function build(MyYotpo $module)
    {
        $registrationForm = self::registerForm($module);
        $settingsForm = self::settingsForm($module);

        $context = Context::getContext();
        $context->smarty->assign('registrationForm', $registrationForm);

        $installableHooks = MyYotpoInstall::getInstallableHooks();

        $hookStatus = [];
        foreach ($installableHooks as $hook) {
            $hookStatus[$hook] = Hook::isModuleRegisteredOnHook($module, $hook, $context->shop->id);
        }

        $context->smarty->assign('hookStatus', $hookStatus);

        $modal = $module->display($module->getLocalPath(), 'views/templates/admin/modal.tpl');

        return $modal . $settingsForm;
    }

    public static function registerForm(MyYotpo $module)
    {
        $helper = static::helperOption($module);

        $fieldsOptions = [
            'general' => [
                'title' => $module->l('Welcome to Yotpo'),
                'description' => $module->display($module->getLocalPath(), 'views/templates/admin/help.tpl'),
                'fields' => [
                    'MY_YOTPO_EMAIL' => [
                        'title' => $module->l('Email'),
                        'type' => 'text',
                        'desc' => $module->l('Your email address for the Yotpo account.'),
                    ],
                    'MY_YOTPO_NAME' => [
                        'title' => $module->l('Full Name'),
                        'type' => 'text',
                        'desc' => $module->l('Your first and last name.'),
                    ],
                    'MY_YOTPO_PASSWORD' => [
                        'title' => $module->l('Password'),
                        'type' => 'password',
                        'desc' => $module->l('Choose a strong password (min. 6 characters).'),
                    ],
                    'MY_YOTPO_CONFIRM_PASSWORD' => [
                        'title' => $module->l('Confirm Password'),
                        'type' => 'password',
                        'desc' => $module->l('Re-enter your password.'),
                    ],
                ],
                'submit' => [
                    'name' => 'create_account',
                    'title' => $module->l('Create Account'),
                ],
            ],
        ];

        return $helper->generateOptions($fieldsOptions);
    }

    public static function settingsForm($module)
    {
        $helper = static::helperOption($module);

        $myYotpoLanguage = new MyYotpoLanguage();
        $validLanguages = $myYotpoLanguage->getValidLanguages();

        $languageOptions = [];
        foreach ($validLanguages as $key => $value) {
            $languageOptions[] = [
                'id' => $key,
                'name' => $value,
            ];
        }

        $context = Context::getContext();
        $orderStates = OrderState::getOrderStates($context->language->id);
        $osChoices = [];
        $jsChoices = [];
        foreach ($orderStates as $os) {
            $osChoices[$os['id_order_state']] = $os['name'];
            // $jsChoices[$os['id_order_state']] = 'onclick="myYotpoOsFinished(this)"';
        }

        $settingsLink = "{$module->l('Find it in your profile configuration in')}
                            <a href=\"https://settings.yotpo.com/#/general_settings\">Yotpo</a>";

        $fieldsOptions = [
            'api' => [
                'title' => $module->l('API Settings'),
                'description' => $module->l('Connect your store to Yotpo. Get your credentials from') .
                    ' <a href="https://login.yotpo.com/#/login" target="_blank">Yotpo login</a> → ' .
                    $module->l('General Settings.'),
                'fields' => [
                    'MY_YOTPO_ACCOUNT_ID' => [
                        'title' => $module->l('Account ID'),
                        'type' => 'text',
                        'desc' => $settingsLink,
                        'cast' => 'intval',
                    ],
                    'MY_YOTPO_API_KEY' => [
                        'title' => $module->l('API Key'),
                        'type' => 'text',
                        'desc' => $settingsLink,
                    ],
                    'MY_YOTPO_API_SECRET' => [
                        'title' => $module->l('API Secret'),
                        'type' => 'text',
                        'desc' => $settingsLink,
                    ],
                    'MY_YOTPO_API_VERSION' => [
                        'title' => $module->l('API Version'),
                        'type' => 'select',
                        'desc' => $module->l('v1 (Legacy) works with all PrestaShop versions. v3 (Core API) requires PrestaShop 8+ and a Yotpo account enabled for v3.'),
                        'identifier' => 'id',
                        'list' => [
                            ['id' => 'v1', 'name' => 'v1 (Legacy — PS 1.7+)'],
                            ['id' => 'v3', 'name' => 'v3 (Core API — PS 8+)'],
                        ],
                    ],
                    'MY_YOTPO_DEFAULT_LANGUAGE' => [
                        'title' => $module->l('Default Language'),
                        'type' => 'select',
                        'desc' => $module->l(
                            'Fallback language used when the visitor language is not supported by Yotpo.'
                        ),
                        'identifier' => 'id',
                        'list' => $languageOptions,
                    ],
                ],
                'submit' => [
                    'name' => 'settings',
                    'title' => $module->l('Save'),
                ],
            ],
            'content' => [
                'title' => $module->l('Content'),
                'description' => $module->l('Configure review triggers and community features.'),
                'fields' => [
                    'MY_YOTPO_OS_FINISHED[]' => [
                        'title' => $module->l('Mail-After-Purchase trigger'),
                        'type' => 'checkbox',
                        'desc' => $module->l(
                            'Select the order statuses that will trigger a review invitation email to the customer.'
                        ),
                        'js' => $jsChoices,
                        'choices' => $osChoices,
                    ],
                    'MY_YOTPO_COMMUNITY_QA' => [
                        'title' => $module->l('Community Q&A'),
                        'type' => 'bool',
                        'desc' => $module->l('Enable community questions and answers on product pages.'),
                        // https://yap.yotpo.com/#/general/locked/tools_qa.general_settings
                    ],
                ],
                'submit' => [
                    'name' => 'settings',
                    'title' => $module->l('Save'),
                ],
            ],
            'marketing' => [
                'title' => $module->l('Display'),
                'description' => $module->l('Choose where and how reviews, ratings, and badges appear on your store.'),
                'fields' => [
                    'MY_YOTPO_REVIEWS_WIDGET' => [
                        'title' => $module->l('Reviews Widget'),
                        'type' => 'bool',
                        'desc' => $module->l('Show the main reviews widget on the product page footer.'),
                        // https://yap.yotpo.com/#/tools/widget/general_settings
                    ],
                    'MY_YOTPO_REVIEWS_TAB' => [
                        'title' => $module->l('Floating Reviews Tab'),
                        'type' => 'bool',
                        'desc' => $module->l('Show a floating reviews tab on the side of the page.'),
                        // https://yap.yotpo.com/#/tools/reviews_tab
                    ],
                    'MY_YOTPO_STAR_RATING' => [
                        'title' => $module->l('Star Rating (Product Page)'),
                        'type' => 'bool',
                        'desc' => $module->l('Show star rating on the product detail page.'),
                        // https://yap.yotpo.com/#/tools/star_rating
                    ],
                    'MY_YOTPO_STAR_RATING_LIST' => [
                        'title' => $module->l('Star Rating (Category / Search)'),
                        'type' => 'bool',
                        'desc' => $module->l('Show star rating in product lists, categories, and search results.'),
                        // https://yap.yotpo.com/#/tools/star_rating
                    ],
                    'MY_YOTPO_EMBEDDED_TOP_PRODUCTS' => [
                        'title' => $module->l('Top Products Widget'),
                        'type' => 'bool',
                        'desc' => $module->l('Show a sidebar widget with top-rated products.'),
                    ],
                    'MY_YOTPO_EMBEDDED_RECENT_REVIEWS' => [
                        'title' => $module->l('Recent Reviews Widget'),
                        'type' => 'bool',
                        'desc' => $module->l('Show a sidebar widget with recently reviewed products.'),
                    ],
                    'MY_YOTPO_BADGES' => [
                        'title' => $module->l('Site Badge'),
                        'type' => 'bool',
                        'desc' => $module->l('Show the Yotpo site badge in the footer.'),
                    ],
                ],
                'submit' => [
                    'name' => 'settings',
                    'title' => $module->l('Save'),
                ],
            ],
            'schema' => [
                'title' => $module->l('Schema'),
                'description' => $module->l('Enable structured data markup to help search engines understand your content.'),
                'fields' => [
                    'MY_YOTPO_PRODUCT_SCHEMA' => [
                        'title' => $module->l('Product Schema'),
                        'type' => 'bool',
                        'desc' => $module->l('Add Product structured data to product pages.') .
                            ' <a href="https://developers.google.com/search/docs/data-types/product" target="_blank">Learn more</a>',
                    ],
                    'MY_YOTPO_STORE_SCHEMA' => [
                        'title' => $module->l('Store Schema'),
                        'type' => 'bool',
                        'desc' => $module->l('Add LocalBusiness structured data to your store.') .
                            ' <a href="https://developers.google.com/search/docs/data-types/local-business" target="_blank">Learn more</a>',
                    ],
                ],
                'submit' => [
                    'name' => 'settings',
                    'title' => $module->l('Save'),
                ],
            ],
            'past_orders' => [
                'title' => $module->l('Past Orders'),
                'description' => $module->l('Send review invitations for orders that were placed before the module was installed.'),
                'fields' => [
                    'MY_YOTPO_PAST_ORDERS_DAYS_BACK' => [
                        'title' => $module->l('Lookback days'),
                        'type' => 'text',
                        'desc' => $module->l('Include orders placed up to this many days ago.'),
                    ],
                    'MY_YOTPO_PAST_ORDERS_LIMIT' => [
                        'title' => $module->l('Max orders'),
                        'type' => 'text',
                        'desc' => $module->l('Maximum number of past orders to process.'),
                    ],
                    'MY_YOTPO_PAST_ORDERS_BULK_SIZE' => [
                        'title' => $module->l('Batch size'),
                        'type' => 'text',
                        'desc' => $module->l('Number of orders sent per API request.'),
                    ],
                ],
                'submit' => [
                    'name' => 'past_orders',
                    'title' => $module->l('Submit past orders'),
                    'class' => 'pull-left',
                    'icon' => 'process-icon-upload',
                    'type' => 'submit',
                ],
            ],
        ];

        return $helper->generateOptions($fieldsOptions);
    }
}
