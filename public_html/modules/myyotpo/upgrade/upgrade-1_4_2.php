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
