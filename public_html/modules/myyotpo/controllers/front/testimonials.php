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
