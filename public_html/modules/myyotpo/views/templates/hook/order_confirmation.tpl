{**
 * myyotpo -- Yotpo Integration Module for PrestaShop
 *
 * @author    Amar Amoretti <amar@yaoki.academy>
 * @copyright 2026 Amar Amoretti -- https://yaoki.academy
 * @license   Non-Commercial (see LICENSE-NC.md)
 *
 * @version   1.4.7
 *}

<script>
  yotpoTrackConversionData = {
    orderId: "{$yotpo.order_id}", orderAmount: "{$yotpo.order_amount}", orderCurrency: "{$yotpo.order_currency}"
  }
</script>
<noscript>
  <img src="{$yotpoConversionUrl}" width="1" height="1">
</noscript>