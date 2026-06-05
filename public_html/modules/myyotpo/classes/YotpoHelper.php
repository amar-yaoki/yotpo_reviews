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

class YotpoHelper
{
    public static function isPasswd($passwd)
    {
        // Check method for PS 1.7 and PS 1.8
        if (method_exists('Validate', 'isPasswd')) {
            // phpcs:ignore
            return Validate::isPasswd($passwd);
        }

        if (method_exists('Validate', 'isAcceptablePasswordLength')) {
            return Validate::isAcceptablePasswordLength($passwd);
        }

        throw new PrestaShopException('Method Not Available', 1);
    }
}
