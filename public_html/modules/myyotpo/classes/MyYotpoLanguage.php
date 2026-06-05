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
            'fi' => $this->l('Finnish'),  // Fix H4: was 'fl' (wrong ISO code)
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
            'vi' => $this->l('Vietnamese'),  // Fix H4: was 'vl' (wrong ISO code)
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
