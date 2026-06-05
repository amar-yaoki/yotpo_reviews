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
                'title' => $module->l('Create your account'),
                'description' => $module->display($module->getLocalPath(), 'views/templates/admin/help.tpl'),
                'fields' => [
                    'MY_YOTPO_EMAIL' => [
                        'title' => $module->l('E-mail'),
                        'type' => 'text',
                        'desc' => $module->l('Type your email address'),
                    ],
                    'MY_YOTPO_NAME' => [
                        'title' => $module->l('Name'),
                        'type' => 'text',
                        'desc' => $module->l('Type your first and last name'),
                    ],
                    'MY_YOTPO_PASSWORD' => [
                        'title' => $module->l('Password'),
                        'type' => 'password',
                        'desc' => $module->l('Type a password'),
                    ],
                    'MY_YOTPO_CONFIRM_PASSWORD' => [
                        'title' => $module->l('Confirm password'),
                        'type' => 'password',
                        'desc' => $module->l('Confirm your password'),
                    ],
                ],
                'submit' => [
                    'name' => 'create_account',
                    'title' => $module->l('Register'),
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
            'general' => [
                'title' => $module->l('Configure Yotpo'),
                'description' => $module->l('To get your api key and secret token') .
                    ' <a class="alert-link" href="https://login.yotpo.com/#/login" target="_blank">' .
                $module->l('log in here') . '</a>, ' . $module->l('and go to your account settings.'),
                'fields' => [
                    'MY_YOTPO_ACCOUNT_ID' => [
                        'title' => $module->l('Account Id'),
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
                    'MY_YOTPO_DEFAULT_LANGUAGE' => [
                        'title' => $module->l('Default language'),
                        'type' => 'select',
                        'desc' => $module->l(
                            'Yotpo uses multi-laguage but is the language code is not exists the system uses this'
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
                'title' => $module->l('Configure Content'),
                'fields' => [
                    'MY_YOTPO_COMMUNITY_QA' => [
                        'title' => $module->l('Community Q&A'),
                        'type' => 'bool',
                        'desc' => $module->l('Show community questions and answers section'),
                        // https://yap.yotpo.com/#/general/locked/tools_qa.general_settings
                    ],
                    'MY_YOTPO_OS_FINISHED[]' => [
                        'title' => $module->l('Finished order states'),
                        'type' => 'checkbox',
                        'desc' => $module->l(
                            'Select order states that our module will use to request mail after purchases-'
                        ),
                        'js' => $jsChoices,
                        'choices' => $osChoices,
                    ],
                ],
                'submit' => [
                    'name' => 'settings',
                    'title' => $module->l('Save'),
                ],
            ],
            'marketing' => [
                'title' => $module->l('Configure Marketing'),
                'fields' => [
                    'MY_YOTPO_REVIEWS_WIDGET' => [
                        'title' => $module->l('Reviews widget'),
                        'type' => 'bool',
                        'desc' => $module->l('Show reviews widget in product footer'),
                        // https://yap.yotpo.com/#/tools/widget/general_settings
                    ],
                    'MY_YOTPO_REVIEWS_TAB' => [
                        'title' => $module->l('Reviews tab'),
                        'type' => 'bool',
                        'desc' => $module->l('Show float reviews tab'),
                        // https://yap.yotpo.com/#/tools/reviews_tab
                    ],
                    'MY_YOTPO_EMBEDDED_TOP_PRODUCTS' => [
                        'title' => $module->l('Embedded widget: Top Products'),
                        'type' => 'bool',
                        'desc' => $module->l('Show top products on left column'),
                    ],
                    'MY_YOTPO_EMBEDDED_RECENT_REVIEWS' => [
                        'title' => $module->l('Embedded widget: Recent Reviews'),
                        'type' => 'bool',
                        'desc' => $module->l('Show recent reviewed products on left column'),
                    ],
                    'MY_YOTPO_STAR_RATING' => [
                        'title' => $module->l('Star rating'),
                        'type' => 'bool',
                        'desc' => $module->l('Show star rating in product page'),
                        // https://yap.yotpo.com/#/tools/star_rating
                    ],
                    'MY_YOTPO_STAR_RATING_LIST' => [
                        'title' => $module->l('Star rating for products list'),
                        'type' => 'bool',
                        'desc' => $module->l('Show star rating in products list'),
                        // https://yap.yotpo.com/#/tools/star_rating
                    ],
                    'MY_YOTPO_BADGES' => [
                        'title' => $module->l('Badges'),
                        'type' => 'bool',
                        'desc' => $module->l('Show badge in footer'),
                    ],
                ],
                'submit' => [
                    'name' => 'settings',
                    'title' => $module->l('Save'),
                ],
            ],
            'other' => [
                'title' => $module->l('Configure Others'),
                'fields' => [
                    'MY_YOTPO_PRODUCT_SCHEMA' => [
                        'title' => $module->l('Product schema'),
                        'type' => 'bool',
                        'desc' => $module->l('Include product schema, see: ') .
                            'https://developers.google.com/search/docs/data-types/product',
                    ],
                    'MY_YOTPO_STORE_SCHEMA' => [
                        'title' => $module->l('Store schema'),
                        'type' => 'bool',
                        'desc' => $module->l('Include local business schema, see') .
                            'https://developers.google.com/search/docs/data-types/local-business',
                    ],
                ],
                'submit' => [
                    'name' => 'settings',
                    'title' => $module->l('Save'),
                ],
            ],
            'past_orders' => [
                'title' => $module->l('Past Orders'),
                'fields' => [
                    'MY_YOTPO_PAST_ORDERS_DAYS_BACK' => [
                        'title' => $module->l('Past orders days back'),
                        'type' => 'text',
                    ],
                    'MY_YOTPO_PAST_ORDERS_LIMIT' => [
                        'title' => $module->l('Past orders limit'),
                        'type' => 'text',
                    ],
                    'MY_YOTPO_PAST_ORDERS_BULK_SIZE' => [
                        'title' => $module->l('Bulk size'),
                        'type' => 'text',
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
