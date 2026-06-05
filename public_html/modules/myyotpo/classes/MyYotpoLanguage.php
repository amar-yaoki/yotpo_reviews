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

class MyYotpoLanguage
{
    /** @var Module */
    protected $module;

    public function __construct()
    {
        $this->module = Module::getInstanceByName('myyotpo');

        if (!Validate::isLoadedObject($this->module) || !$this->module->active) {
            throw new PrestaShopException('Module not found');
        }
    }

    protected function l($string, $specific = false, $locale = null)
    {
        return $this->module->l($string, $specific, $locale);
    }

    public function getValidLanguages()
    {
        return [
            'ar' => $this->l('Arabic'),
            'bg' => $this->l('Bulgarian'),
            'hr' => $this->l('Croatian'),
            'cs' => $this->l('Czech'),
            'da' => $this->l('Danish'),
            'nl' => $this->l('Dutch'),
            'en' => $this->l('English'),
            'et-EE' => $this->l('Estonian-estonia'),
            'fl' => $this->l('Finnish'),
            'fr' => $this->l('French'),
            'de' => $this->l('German'),
            'el' => $this->l('Greek'),
            'hu' => $this->l('Hungarian'),
            'it' => $this->l('Italian'),
            'ja' => $this->l('Japanese'),
            'lt' => $this->l('Lithuanian'),
            'no' => $this->l('Norwegian'),
            'nb' => $this->l('Norwegian-bokmal'),
            'pl' => $this->l('Polish'),
            'pt' => $this->l('Portuguese'),
            'pt-PT' => $this->l('Portuguese-Portugal'),
            'ro' => $this->l('Romanian'),
            'ru' => $this->l('Russian'),
            'sh' => $this->l('Serbian-latin'),
            'sk' => $this->l('Slovak'),
            'sl' => $this->l('Slovenian'),
            'es' => $this->l('Spanish'),
            'sv' => $this->l('Swedish'),
            'zh-TW' => $this->l('Taiwanese-Mandarin'),
            'th' => $this->l('Thai'),
            'tr' => $this->l('Turkish'),
            'vl' => $this->l('Vietnamese'),
        ];
    }

    public function getLanguage()
    {
        $language = Context::getContext()->language->iso_code;

        if (array_key_exists($language, $this->getValidLanguages())) {
            return $language;
        }

        return Configuration::get('MY_YOTPO_DEFAULT_LANGUAGE');
    }
}
