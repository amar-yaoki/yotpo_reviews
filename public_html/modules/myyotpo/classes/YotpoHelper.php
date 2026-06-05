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
