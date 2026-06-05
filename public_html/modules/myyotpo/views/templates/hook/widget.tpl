{**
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
 *}

<section class="my-yotpo {$yotpo.hookName} p-2{if 'displayFooter' == $yotpo.hookName} col-lg-3{/if} hidden-print">
  {*include file="display-reasurrance.tpl"}
  {include file="display-product-list-reviews.tpl"}
  {include file="display-footer-product.tpl"}
  {include file="display-left-column.tpl"}
  {include file="display-footer.tpl"*}
  {if 'displayReassurance' == $yotpo.hookName}
    {if 'product' == $page.page_name}
    <!-- Product Page -->
      {if $yotpo.settings.MY_YOTPO_STAR_RATING}
      	<div
          class="yotpo bottomLine"
          data-appkey="{$yotpo.yotpoAppkey}"
          data-domain="{$yotpo.yotpoDomain}"
          data-product-id="{$yotpo.yotpoProductId|intval}"
          data-product-models="{$yotpo.yotpoProductModel}"
          data-name="{$yotpo.yotpoProductName}"
          data-url="{$yotpo.yotpoProductLink|escape:'url':'UTF-8'}"
          data-image-url="{$yotpo.yotpoProductImageUrl|escape:'url':'UTF-8'}"
          data-description="{$yotpo.yotpoProductDescription}"
          data-bread-crumbs="{$yotpo.yotpoProductBreadCrumbs}"
          data-lang="{$yotpo.yotpoLanguage}"
        ></div>
      {/if}

      {if $yotpo.settings.MY_YOTPO_COMMUNITY_QA}
        <!-- Questions & Answers -->
      	<div
          class='yotpo QABottomLine'
          data-appkey='{$yotpo.yotpoAppkey}'
          data-product-id='{$yotpo.yotpoProductId|intval}'
        ></div>
        <!-- END Questions & Answers -->
      {/if}
    <!-- Checkout Page -->
    {elseif 'checkout' == $page.page_name || 'cart' == $page.page_name}
      <!-- Yotpo badges -->
    	{if $yotpo.settings.MY_YOTPO_BADGES}
    	<div
        id="y-badges"
        data-lang="{$yotpo.yotpoLanguage}"
        class="yotpo badge badge-init"
      ></div>
    	{/if}
      <!-- END Yotpo badges -->
    {/if}
  {/if}

  {if 'displayProductListReviews' == $yotpo.hookName}
    {if $yotpo.settings.MY_YOTPO_STAR_RATING_LIST && isset($yotpo.product)}
  		<div
        class="yotpo bottomLine"
        data-appkey="{$yotpo.yotpoAppkey}"
        data-domain="{$yotpo.yotpoDomain}"
        data-product-id="{$yotpo.product.id_product|intval}"
        data-product-models="{$yotpo.product.reference_to_display}"
        data-name="{$yotpo.product.name}"
        data-url="{$yotpo.product.link|escape:'url':'UTF-8'}"
        data-image-url="{$yotpo.product.cover.large.url|escape:'url':'UTF-8'}"
        data-description="{$yotpo.product.description_short|truncate:360:'...'}"
        data-lang="{$yotpo.yotpoLanguage}"
        data-bread-crumbs=""
      ></div>
    {/if}

    {if $yotpo.settings.MY_YOTPO_PRODUCT_SCHEMA}
    	{if isset($yotpo.product_score.average_score) && $yotpo.product_score.average_score}
      <!--div itemscope itemtype="http://schema.org/LocalBusiness"-->
      	<div itemprop="aggregateRating" itemscope itemtype="http://schema.org/AggregateRating">
      		<span itemprop="worstRating" content = "1"></span>
      		<span itemprop="ratingValue" content="{if isset($yotpo.product_score.average_score)}{$yotpo.product_score.average_score|round:1}{/if}"></span>
      		<span itemprop="bestRating" content = "5"></span>
      		<span itemprop="ratingCount" content="{if isset($yotpo.product_score.total_reviews)}{$yotpo.product_score.total_reviews|intval}{/if}"></span>
      	</div>
      <!--/div-->
    	{/if}
    {/if}
  {/if}

  {if 'displayFooterProduct' == $yotpo.hookName}
    {if $yotpo.settings.MY_YOTPO_REVIEWS_WIDGET && isset($yotpo.product)}
		<div
      class="yotpo yotpo-main-widget"
      data-product-id="{$yotpo.product.id_product|intval}"
      data-product-models="{$yotpo.product.reference_to_display}"
      data-name="{$yotpo.product.name}"
      data-url="{$yotpo.product.link|escape:'url':'UTF-8'}"
      data-image-url="{$yotpo.product.cover.large.url|escape:'url':'UTF-8'}"
      data-description="{$yotpo.product.meta_description|truncate:360:'...'}"
      data-lang="{$yotpo.yotpoLanguage}"
    ></div>
    {/if}

    {if $yotpo.settings.MY_YOTPO_PRODUCT_SCHEMA}
    	{if isset($yotpo.product_score.average_score) && $yotpo.product_score.average_score}
      <!--div itemscope itemtype="http://schema.org/LocalBusiness"-->
      	<div itemprop="aggregateRating" itemscope itemtype="http://schema.org/AggregateRating">
      		<span itemprop="worstRating" content = "1"></span>
      		<span itemprop="ratingValue" content="{if isset($yotpo.product_score.average_score)}{$yotpo.product_score.average_score|round:1}{/if}"></span>
      		<span itemprop="bestRating" content = "5"></span>
      		<span itemprop="ratingCount" content="{if isset($yotpo.product_score.total_reviews)}{$yotpo.product_score.total_reviews|intval}{/if}"></span>
      	</div>
      <!--/div-->
    	{/if}
    {/if}
  {/if}

  {if 'displayLeftColumn' == $yotpo.hookName}
  	{if $yotpo.settings.MY_YOTPO_EMBEDDED_TOP_PRODUCTS}
    	<!-- Yotpo embedded widget - top rated products -->
    	<div
        id="y-embedded-widget"
        class="yotpo embedded-widget"
        data-appkey="{$yotpo.yotpoAppkey}"
        data-product-id="top_rated_products"
        data-layout="pictures"
        data-width="100"
        data-reviews="5"
        data-header-text="{l s='Top Rated Products' mod='myyotpo'}"
        data-header-background-color="f6f6f6"
        data-body-background-color="FFFFFF"
        data-font-size="18"
        data-font-color="555454"
        data-lang="{$yotpo.yotpoLanguage}"
      ></div>
  	{/if}

  	{if $yotpo.settings.MY_YOTPO_EMBEDDED_RECENT_REVIEWS}
    	<!-- Yotpo embedded widget - last reviews -->
    	<div
        id="y-embedded-widget"
        class="yotpo embedded-widget"
        data-appkey="{$yotpo.yotpoAppkey}"
        data-product-id="yotpo_global_reviews"
        data-layout="pictures"
        data-width="100"
        data-reviews="5"
        data-header-text="{l s='Recent Reviews' mod='myyotpo'}"
        data-header-background-color="f6f6f6"
        data-body-background-color="FFFFFF"
        data-font-size="18"
        data-font-color="555454"
        data-lang="{$yotpo.yotpoLanguage}"
      ></div>
  	{/if}
  {/if}

  {if 'displayFooter' == $yotpo.hookName}
    <!-- Yotpo badges -->
  	{if $yotpo.settings.MY_YOTPO_BADGES && 'checkout' != $page.page_name}
  	<div
      id="y-badges"
      data-lang="{$yotpo.yotpoLanguage}"
      class="yotpo badge badge-init"
    ></div>
  	{/if}
    <!-- END Yotpo badges -->

    <!-- Shop Score -->
    {if $yotpo.settings.MY_YOTPO_STORE_SCHEMA && 'index' == $page.page_name}
    	{if isset($yotpo.store_rating.average_score) && $yotpo.store_rating.average_score}
      <div itemscope itemtype="http://schema.org/LocalBusiness">
        <span hidden itemprop="name" content="{$shop.name}"></span>
        <span hidden itemprop="telephone" content="{$shop.name}"></span>
        <div hidden itemprop="address" itemscope itemtype="http://schema.org/PostalAddress">
          <span hidden itemprop="streetAddress" content="{$shop.address.address1} {$shop.address.address2}"></span>
          <span hidden itemprop="addressLocality" content="{$shop.address.city}"></span>
          <span hidden itemprop="addressRegion" content="{$shop.address.state}"></span>
          <span hidden itemprop="postalCode" content="{$shop.address.postcode}"></span>
          <span hidden itemprop="addressCountry" content="{$shop.address.country}"></span>
        </div>
        <span hidden itemprop="logo" content="{$urls.shop_domain_url}{$shop.logo}"></span>
        <span hidden itemprop="image" content="{$urls.shop_domain_url}{$shop.logo}"></span>
        <span hidden itemprop="url" content="{$urls.base_url}"></span>
      	<div itemprop="aggregateRating" itemscope itemtype="http://schema.org/AggregateRating">
      		<meta itemprop="worstRating" content = "1" />
      		<meta itemprop="ratingValue" content = "{if isset($yotpo.store_rating.average_score)}{$yotpo.store_rating.average_score|round:1}{/if}" />
      		<meta itemprop="bestRating" content = "5" />
      		<meta itemprop="ratingCount" content="{if isset($yotpo.store_rating.total_reviews)}{$yotpo.store_rating.total_reviews|intval}{/if}" />
      	</div>
      </div>
    	{/if}
    {/if}
    <!-- END Shop Score -->
  {/if}

</section>
