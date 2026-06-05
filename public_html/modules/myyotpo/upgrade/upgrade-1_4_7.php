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
 * Upgrade to v1.4.7: set default values for new configuration keys
 * introduced in this version (API version selector, schema toggles).
 * Fix H8: upgrade scripts were empty — new config keys not initialised
 * for users upgrading from older versions.
 */
function upgrade_module_1_4_7($module)
{
    // API version selector (default: v1 for backward compatibility)
    if (false === Configuration::get('MY_YOTPO_API_VERSION')) {
        Configuration::updateValue('MY_YOTPO_API_VERSION', 'v1');
    }

    // Schema markup toggles
    if (false === Configuration::get('MY_YOTPO_PRODUCT_SCHEMA')) {
        Configuration::updateValue('MY_YOTPO_PRODUCT_SCHEMA', false);
    }

    if (false === Configuration::get('MY_YOTPO_STORE_SCHEMA')) {
        Configuration::updateValue('MY_YOTPO_STORE_SCHEMA', false);
    }

    // Community Q&A
    if (false === Configuration::get('MY_YOTPO_COMMUNITY_QA')) {
        Configuration::updateValue('MY_YOTPO_COMMUNITY_QA', false);
    }

    // Display widgets
    if (false === Configuration::get('MY_YOTPO_REVIEWS_WIDGET')) {
        Configuration::updateValue('MY_YOTPO_REVIEWS_WIDGET', true);
    }
    if (false === Configuration::get('MY_YOTPO_REVIEWS_TAB')) {
        Configuration::updateValue('MY_YOTPO_REVIEWS_TAB', true);
    }
    if (false === Configuration::get('MY_YOTPO_EMBEDDED_TOP_PRODUCTS')) {
        Configuration::updateValue('MY_YOTPO_EMBEDDED_TOP_PRODUCTS', false);
    }
    if (false === Configuration::get('MY_YOTPO_EMBEDDED_RECENT_REVIEWS')) {
        Configuration::updateValue('MY_YOTPO_EMBEDDED_RECENT_REVIEWS', false);
    }
    if (false === Configuration::get('MY_YOTPO_STAR_RATING')) {
        Configuration::updateValue('MY_YOTPO_STAR_RATING', true);
    }
    if (false === Configuration::get('MY_YOTPO_STAR_RATING_LIST')) {
        Configuration::updateValue('MY_YOTPO_STAR_RATING_LIST', true);
    }
    if (false === Configuration::get('MY_YOTPO_BADGES')) {
        Configuration::updateValue('MY_YOTPO_BADGES', true);
    }

    return $module;
}
