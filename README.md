# Yotpo Reviews — PrestaShop Module

Integrates Yotpo product reviews, star ratings (widget), trust badge, and post-purchase email requests.

**Compatible:** PrestaShop 1.7.x — 8.x
**License:** MIT
**Author:** [Amar Amoretti](https://yaoki.academy)

## Features

- Star ratings on product pages (Yotpo widget)
- Trust badge on cart / footer
- Post-purchase review email requests on "Delivered" / "Shipped" status
- Supports both **Yotpo API v1** (legacy) and **Core API v3**
- API version selectable from back-office — no code changes

## Requirements

- PrestaShop 1.7.0 or higher
- PHP 7.4+ (8.x recommended)
- cURL extension enabled
- A Yotpo account with API credentials

## Installation

1. Download the latest release from [releases page](https://github.com/ciprianileather/yotpo_reviews/releases)
2. Upload via Back-Office → Modules → Module Manager → Upload a module
3. Configure: enter your **App Key**, **Secret**, optional **Store ID**, and select **API Version**
4. Click Save — the module tests the connection and confirms success

## Configuration

| Setting | Required | Notes |
|---------|----------|-------|
| App Key | Yes | Found in Yotpo Admin → Settings → API Keys |
| Secret | Yes | Your Yotpo API secret |
| Store ID | For API v3 | Found in Yotpo Admin → Settings |
| API Version | Yes | v1 (legacy, works on all accounts) or v3 (Core API, contact Yotpo) |

## Hooks Used

| Hook | Purpose |
|------|---------|
| `displayHeader` | Loads Yotpo widget CSS + JS |
| `displayProductAdditionalInfo` | Star rating widget on product pages |
| `displayReassurance` | Trust badge |
| `actionOrderStatusPostUpdate` | Submits order for review email on Delivered/Shipped |

## API Compatibility

### API v1 (default)
```
POST https://api.yotpo.com/apps/{key}/purchases
```
Works on all Yotpo accounts. Uses `utoken` in query parameter.

### Core API v3
```
POST https://api.yotpo.com/core/v3/stores/{store_id}/orders
```
Requires Core API access enabled by Yotpo support. Uses Bearer token authorization.

## Changelog

### 1.0.0
- Initial release
- OAuth with correct `application/x-www-form-urlencoded` content type
- API v1 and v3 support
- Star rating widget, trust badge, post-purchase emails
- Compatible PrestaShop 1.7.x — 8.x
