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
