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

/**
 * @since 1.5.0
 */
class MyYotpoTestimonialsModuleFrontController extends ModuleFrontController
{
    public $ssl = false;
    public $display_column_left = false;

    public function initContent()
    {
        parent::initContent();

        $myYotpoLanguage = new MyYotpoLanguage();

        $this->context->smarty->assign([
            'yotpoAppkey' => Configuration::get('MY_YOTPO_API_KEY'),
            'yotpoDomain' => Tools::getShopDomain(false, false),
            'yotpoLanguage' => $myYotpoLanguage->getLanguage(),
        ]);
        $this->setTemplate('module:myyotpo/views/templates/front/testimonials.tpl');
    }
}
