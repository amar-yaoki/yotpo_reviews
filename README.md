# myyotpo — Yotpo Reviews Module for PrestaShop

[![Version](https://img.shields.io/badge/version-1.4.7-blue)](https://github.com/amar-yaoki/yotpo_reviews)
[![PrestaShop](https://img.shields.io/badge/PrestaShop-1.7%20%7C%208-orange)](https://www.prestashop.com)
[![License](https://img.shields.io/badge/license-Non--Commercial-red)](LICENSE-NC.md)

Yotpo reviews integration module for PrestaShop 1.7 and 8.  
Supports Yotpo API **v1 (Legacy)** and **v3 (Core API)**, selectable from the module settings.

---

## Features

- ⭐ **Star ratings** on product pages and category/search listings
- 📧 **Mail After Purchase (MAP)** — automatic review invitation emails on order status change
- 🔢 **Past orders** — send review invitations for orders placed before module installation
- 💬 **Community Q&A** — questions and answers on product pages
- 🏅 **Yotpo site badge** in footer
- 📊 **Product & Store Schema** — structured data for Google (AggregateRating, LocalBusiness)
- 🌍 **Multi-language** — 30+ languages supported
- 🔀 **API v1 / v3 selector** — switch between Legacy API and Core API from settings
- 🛠 **Admin KPI panel** — site reviews score and product reviews overview

---

## Requirements

| PrestaShop | PHP |
|------------|-----|
| 1.7.x | 7.1 — 7.4 |
| 8.0.x | 8.0 — 8.1 |
| 8.1.x | 8.1 — 8.2 |
| 8.2.x | 8.1 — 8.3 |

- PHP **cURL** extension enabled
- Yotpo account with App Key and Secret Token

---

## Installation

1. Copy the `myyotpo/` folder to `/modules/` on your PrestaShop installation via FTP
2. Go to **Back Office → Modules → Module Manager**
3. Search for **My Yotpo** and click **Install**
4. Enter your **API Key** and **API Secret** from your [Yotpo account](https://settings.yotpo.com/#/general_settings)
5. Select API version: **v1** (PS 1.7+) or **v3** (PS 8+ with Core API enabled)
6. Configure display options and Mail After Purchase trigger statuses
7. Save

---

## Configuration

| Setting | Description |
|---------|-------------|
| API Key | Your Yotpo App Key |
| API Secret | Your Yotpo Secret Token |
| API Version | v1 (Legacy, all PS versions) / v3 (Core API, PS 8+) |
| Default Language | Fallback language for Yotpo widget |
| MAP Trigger | Order statuses that trigger review invitation email |
| Reviews Widget | Main review widget on product page |
| Star Rating | Stars on product detail page |
| Star Rating List | Stars on category and search pages |
| Community Q&A | Questions & answers on product pages |
| Product Schema | Structured data for product reviews |
| Store Schema | Structured data for store reviews |
| Site Badge | Yotpo badge in footer |

---

## Hooks Registered

- `displayFooterProduct` — main reviews widget
- `displayReassurance` — star rating on product page
- `displayProductListReviews` — star rating on product lists
- `displayFooter` — site badge and store score
- `displayLeftColumn` / `displayLeftColumnProduct` — sidebar widgets
- `displayHeader` — JS and CSS assets
- `displayOrderConfirmation` — conversion tracking
- `actionOrderStatusPostUpdate` — MAP trigger
- `displayBackOfficeHeader` — admin assets

---

## Changelog

### v1.4.7 — Bug fix release
**25 bugs fixed (4 critical, 10 high, 11 medium)**

#### Critical
- `YotpoSignUp`: `$accessToken()` called as function → Fatal Error fixed
- `YotpoSignUp`: guard against `false` API response before array access
- `myyotpo`: `$response` undefined in past orders error handler
- `AdminYotpoMap`: division by zero in KPI panel when no reviews

#### High
- `AdminYotpoMap`: bulk delete used `deletePurchase()` instead of `deletePurchases()`
- `myyotpo`: `MY_YOTPO_BADGE` typo — footer badge was never shown
- `widget.tpl`: XSS vulnerability — all `data-*` attributes now escaped
- `MyYotpoLanguage`: wrong ISO codes `fl`→`fi` (Finnish), `vl`→`vi` (Vietnamese)
- `HttpClient`: `curl_error()` now captured and logged
- `HttpClient`: DELETE/PUT requests now include request body
- `HttpClient`: response body included in error log for debugging
- `YotpoOrder`: `makePastOrdersRequest` now routes to v3 endpoint when API=v3
- `YotpoReview`: `getAverageScore` now supports v3 Core API
- `upgrade-1_4_7`: all new config keys initialized for upgrading users

#### Medium
- `myyotpo`: `{$$hook}` typo fixed in install log
- `myyotpo`: `Media::addJsDef()` compatibility for PS 8.1+
- `myyotpo`: CSRF token check added to AJAX hook installer
- `myyotpo`: duplicate email validation removed
- `MyYotpoService`: `pSQL()` replaced with `(int)` for numeric SQL values
- `widget.tpl`: duplicate HTML IDs made unique
- `widget.tpl`: schema `telephone` was showing shop name instead of phone
- `widget.js`: null pointer guard on `.yotpo.testimonials`
- `translations/es.php`: 3 strings translated from English to Spanish

---

## Author

**Amar Amoretti**  
[yaoki.academy](https://yaoki.academy) — amar@yaoki.academy

---

## License

Non-Commercial — see [LICENSE-NC.md](LICENSE-NC.md)
