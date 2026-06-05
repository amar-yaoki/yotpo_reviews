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

class MyYotpoInstall
{
    public static function getInstallableHooks()
    {
        return [
            'displayProductListReviews',
            'displayFooterProduct',
            'displayReassurance',
            'displayHeader',
            'displayBackOfficeHeader',
            'displayOrderConfirmation',
            'actionOrderStatusPostUpdate',
            'displayFooter',
            'displayLeftColumn',
            'displayLeftColumnProduct',
            'displayRightColumnProduct',
        ];
    }
}
