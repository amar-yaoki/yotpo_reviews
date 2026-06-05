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
 * Function used to update your module from previous versions to the version 1.1,
 * Don't forget to create one file per version.
 */
function upgrade_module_1_4_2($module)
{
    /*
     * Do everything you want right there,
     * You could add a column in one of your module's tables
     */

    Configuration::updateValue('MY_YOTPO_PAST_ORDERS_DAYS_BACK', 90);
    Configuration::updateValue('MY_YOTPO_PAST_ORDERS_LIMIT', 90);
    Configuration::updateValue('MY_YOTPO_PAST_ORDERS_BULK_SIZE', 30);
    Configuration::updateValue('MY_YOTPO_OS_FINISHED', json_encode([Configuration::get('PS_OS_DELIVERED')]));

    $module->registerHook('displayBackOfficeHeader');

    return $module;
}
