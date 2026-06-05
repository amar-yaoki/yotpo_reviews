{**
 * myyotpo -- Yotpo Integration Module for PrestaShop
 *
 * @author    Amar Amoretti <amar@yaoki.academy>
 * @copyright 2026 Amar Amoretti -- https://yaoki.academy
 * @license   Non-Commercial (see LICENSE-NC.md)
 *
 * @version   1.4.7
 *}

{extends file='customer/page.tpl'}

{block name='page_title'}
  {l s='Customers Testimonials' d='Modules.MyYopto' mod='myyotpo'}
{/block}

{block name='page_content_container'}
  <section id="content" class="page-content">
    <div id='yotpo-testimonials-custom-tab'></div>
  </section>
{/block}