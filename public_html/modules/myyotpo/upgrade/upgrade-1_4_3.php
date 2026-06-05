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
function upgrade_module_1_4_3($module)
{
    /*
     * Do everything you want right there,
     * You could add a column in one of your module's tables
     */

    $installableHooks = MyYotpoInstall::getInstallableHooks();

    foreach ($installableHooks as $hook) {
        if (!$module->registerHook($hook)) {
            PrestaShopLogger::addLog("Yotpo module {$$hook} installation failed");

            return false;
        }
    }

    return $module;
}
