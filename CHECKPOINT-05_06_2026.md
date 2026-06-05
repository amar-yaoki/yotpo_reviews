# CHECKPOINT — 05 Giugno 2026 (aggiornato sessione sera)
# Progetto: myyotpo — Yotpo Module for PrestaShop

## Identità

| Campo | Valore |
|-------|-------|
| **Modulo** | myyotpo v1.4.7 |
| **Stack** | PrestaShop 1.7+, PHP 7.1+ (PS 1.7) / PHP 8.0+ (PS 8) |
| **Autore** | Amar Amoretti — https://yaoki.academy |
| **Email** | amar@yaoki.academy |
| **Licenza** | Non-Commercial (LICENSE-NC.md) |
| **Cartella** | `C:\projects\PJ-ciprianileather.com-yotpo-module\public_html\modules\myyotpo\` |
| **GitHub** | https://github.com/amar-yaoki/yotpo_reviews |

---

## Stato attuale

- ✅ **25 bug corretti** (4 critici, 10 high, 11 medium) — analisi incrociata Claude + OpenCode
- ✅ **Sintassi PHP**: 0 errori su tutti i file
- ✅ **Commit git**: `70d3e97` + `452c215` + `b31db1b` pushati su GitHub
- ✅ **README.md** completo su GitHub
- ⏳ **Da testare su live**: upload FTP + test MAP con ordine reale

---

## Bug corretti in questa sessione

### 🔴 Critici
| # | File | Fix |
|---|------|-----|
| C1 | YotpoSignUp.php:77 | `$accessToken()` → `$accessToken` (Fatal Error) |
| C2 | YotpoSignUp.php:195 | Guard `!is_array()` prima di accesso array su false |
| C3 | myyotpo.php:390 | `$response` undefined → `$lastErrorResponse` + guard su return |
| C4 | AdminYotpoMap.php:225 | Divisione per zero → guard `$count > 0` |

### 🟠 High
| # | File | Fix |
|---|------|-----|
| H1 | AdminYotpoMap.php:292 | `deletePurchase()` → `deletePurchases()` per bulk |
| H2 | myyotpo.php:664 | `MY_YOTPO_BADGE` → `MY_YOTPO_BADGES` |
| H3 | widget.tpl | XSS: tutti i `data-*` ora escapati con `\|escape:'html':'UTF-8'` |
| H4 | MyYotpoLanguage.php | ISO `fl`→`fi` (Finnish), `vl`→`vi` (Vietnamese) |
| H5 | HttpClient.php | `curl_error()` catturato e loggato |
| H6 | HttpClient.php | DELETE/PUT ora includono body della request |
| H7 | HttpClient.php | Response body incluso nel log errore API |
| H8 | YotpoOrder.php | `makePastOrdersRequest` ora supporta API v3 |
| H9 | YotpoReview.php | `getAverageScore` ora supporta API v3 con risposta normalizzata |
| H10 | upgrade-1_4_7.php | Tutti i nuovi config keys inizializzati per chi fa upgrade |

### 🟡 Medium
| # | File | Fix |
|---|------|-----|
| M1 | MyYotpoService.php | `pSQL()` → `(int)` per valori SQL numerici |
| M2 | myyotpo.php:213 | `Media::addJsDef()` con compat check PS 8.1+ |
| M3 | myyotpo.php:742 | CSRF token check su AJAX endpoint |
| M4 | myyotpo.php:88 | `{$$hook}` → `{$hook}` (typo variabile variabile) |
| M5 | translations/es.php | 3 stringhe tradotte in spagnolo |
| M6 | myyotpo.php:390 | Guard `!empty($pastOrders)` + deduplicazione |
| M7 | widget.tpl | ID HTML unici: `y-badges-checkout`, `y-badges-footer`, `y-embedded-widget-top/recent` |
| M8 | widget.tpl | Schema `telephone` mostrava `shop.name` → ora `shop.phone` |
| M9 | widget.js | Null pointer guard su `.yotpo.testimonials` |
| M10 | myyotpo.php:259 | Validazione email duplicata rimossa |
| M11 | YotpoSignUp.php:173 | Tipo `string $success` → `bool $success` in `response()` |

---

## Architettura API

```
API v1 (Legacy — default):
  Auth:   POST /oauth/token (form-urlencoded)
  MAP:    POST /apps/{key}/purchases
  Past:   POST /apps/{key}/purchases/mass_create
  Score:  GET  /products/{key}/{sku}/bottomline

API v3 (Core API — PS 8+ con account abilitato):
  Auth:   POST /core/v3/stores/{key}/access_tokens (Bearer)
  MAP:    POST /core/v3/stores/{key}/orders
  Past:   POST /core/v3/stores/{key}/orders/mass_create
  Score:  GET  /core/v3/stores/{key}/reviews/stats
```

---

## Config keys PrestaShop

```
MY_YOTPO_API_KEY           → App Key Yotpo
MY_YOTPO_API_SECRET        → Secret Token Yotpo
MY_YOTPO_ACCOUNT_ID        → Account ID (opzionale)
MY_YOTPO_API_VERSION       → 'v1' | 'v3' (default: v1)
MY_YOTPO_DEFAULT_LANGUAGE  → Lingua fallback widget
MY_YOTPO_OS_FINISHED       → JSON array ID stati ordine trigger MAP
MY_YOTPO_REVIEWS_WIDGET    → bool
MY_YOTPO_REVIEWS_TAB       → bool
MY_YOTPO_STAR_RATING       → bool
MY_YOTPO_STAR_RATING_LIST  → bool
MY_YOTPO_EMBEDDED_TOP_PRODUCTS → bool
MY_YOTPO_EMBEDDED_RECENT_REVIEWS → bool
MY_YOTPO_BADGES            → bool
MY_YOTPO_PRODUCT_SCHEMA    → bool
MY_YOTPO_STORE_SCHEMA      → bool
MY_YOTPO_COMMUNITY_QA      → bool
MY_YOTPO_PAST_ORDERS_DAYS_BACK → int (default 90)
MY_YOTPO_PAST_ORDERS_LIMIT     → int (default 90)
MY_YOTPO_PAST_ORDERS_BULK_SIZE → int (default 30)
```

---

## Prossimi passi

### ⏳ Da fare subito
1. **Backup DB** — esporta tabella `ps_configuration` da phpMyAdmin
2. **Upload FTP** — sovrascrivere i file modificati sul live (NON disinstallare)
3. **Test MAP** — spostare un ordine allo stato trigger e verificare log PS
4. **Verifica v3** — se account Yotpo è abilitato per Core API, testare con API v3

### File da caricare sul live
```
classes/HttpClient.php
classes/YotpoOrder.php
classes/YotpoReview.php
classes/YotpoSignUp.php
classes/MyYotpoLanguage.php
classes/MyYotpoService.php
controllers/admin/AdminYotpoMap.php
myyotpo.php
upgrade/upgrade-1_4_7.php
views/templates/hook/widget.tpl
views/js/widget.js
translations/es.php
```

### 🔜 Prossima sessione
- Creare repo GitHub per **SAF** (PJ-amar-security-admin-framework)
- Verificare fix OpenCode su SAF (S1-S10) e committare
- Testare MAP su live dopo upload

---

*Checkpoint aggiornato — 05/06/2026 sessione sera*
