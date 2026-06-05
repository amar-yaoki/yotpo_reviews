# CHECKPOINT — June 05, 2026
# Project: myyotpo — Yotpo Module for PrestaShop

## Identity

| Field | Value |
|-------|-------|
| **Module** | myyotpo v1.4.7 |
| **Stack** | PrestaShop 1.7+, PHP 8.2+ |
| **Author** | Amar Amoretti — https://yaoki.academy |
| **Email** | amar@yaoki.academy |
| **Tel** | +39 344 4077052 |
| **License** | Non-Commercial (LICENSE-NC.md) |
| **Folder** | `public_html/modules/myyotpo/` |

## Current status

- ✅ Module working
- ✅ MAP fixed: OAuth content-type corrected (form-urlencoded)
- ✅ API version selector (⚙️ Dati Sito → API Version): v1 (Legacy) for PS 1.7+, v3 (Core API) for PS 8+
- ✅ Non-Commercial license applied
- ⏳ **NEEDS TESTING on live hosting**: upload YotpoOrder.php + HttpClient.php

## Bugs fixed (June 03, 2026)

### OAuth content-type error (HttpClient.php)
- Was sending JSON → Yotpo requires `application/x-www-form-urlencoded`
- Fixed: separate curl with `http_build_query()` and correct header

### Deprecated API (YotpoOrder.php)
- Was calling deprecated v1 endpoint
- Migration to Core API v3 attempted, then restored to v1 (account not enabled for v3)

## New feature (June 05, 2026)

### API version selector (v1 / v3)
- New config `MY_YOTPO_API_VERSION` (default: `v1`)
- Select field in module settings → Configure Yotpo section
- **v1 (Legacy)**: uses OAuth `/oauth/token` + `/apps/{key}/purchases` — works with all PS 1.7+
- **v3 (Core API)**: uses `/core/v3/stores/{id}/access_tokens` + `/core/v3/stores/{id}/orders` with Bearer token — requires PS 8+ and Yotpo account enabled for v3
- `HttpClient.php`: `getApiVersion()` reads from Configuration; `accessToken()` routes to v1 or v3 auth; `executeApi()` accepts `$extraHeaders` for Bearer token
- `YotpoOrder.php`: `makeMapRequest()` branches on API version

### Files modified
- `classes/HttpClient.php` — v1/v3 auth, extra headers param in executeApi
- `classes/YotpoOrder.php` — v3 MAP (single order) via Core API /orders endpoint
- `myyotpo.php` — install/uninstall/postProcess/postValidation for `MY_YOTPO_API_VERSION`
- `classes/FormBuilder.php` — select field for API version

### Admin UI + i18n refresh
- `views/css/admin.css` — header card, feature grid, status badges
- `views/templates/admin/modal.tpl` — cleaner layout, badges, inline JS with closest()
- `views/templates/admin/help.tpl` — header card + icon grid
- `classes/FormBuilder.php` — tabs reordered (API, Content, Display, Schema, Past Orders), better labels/descriptions
- `translations/it.php` — **new** full Italian translation (156 strings)
- `translations/es.php` — regenerated, old entries preserved + new English placeholders
- `translations/cb.php` — deleted (codice custom obsoleto)

## File structure

```
public_html/modules/myyotpo/
├── myyotpo.php                       ← Module entry point
├── config.xml                        ← PrestaShop config
├── LICENSE-NC.md                     ← Non-Commercial License
├── classes/
│   ├── HttpClient.php                ← API client (v1/v3 auth)
│   ├── YotpoOrder.php                ← Orders (v1/v3 MAP)
│   ├── MyYotpoService.php            ← Service (firstname/lastname)
│   ├── YotpoReview.php               ← Reviews
│   ├── YotpoSignUp.php               ← Registration
│   ├── YotpoHelper.php               ← Utilities
│   ├── FormBuilder.php               ← Admin forms (API version select)
│   ├── MyYotpoInstall.php            ← Installation
│   └── MyYotpoLanguage.php           ← Multi-language
├── controllers/
│   ├── admin/AdminYotpoMap.php       ← Admin MAP
│   └── front/testimonials.php        ← Frontend
├── views/                            ← Templates + CSS + JS
├── upgrade/                          ← Upgrade scripts v1.4.0→1.4.7
└── translations/                     ← Translations (CB, ES)
```

## Next steps

- [ ] Upload to live hosting and test MAP
- [ ] Move an order to "Delivered" or "Review Reminder"
- [ ] Check PrestaShop logs for "Yotpo" messages
- [ ] Switch to v3 and test on PS 8+ (once account is enabled for Core API v3)
