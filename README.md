# Yotpo Reviews — PrestaShop Module

Integrates Yotpo product reviews, star ratings, trust badge, and post-purchase review request emails into PrestaShop.

Built and used in production for [ciprianileather.com](https://ciprianileather.com).  
Developed by [Amar Amoretti](https://yaoki.academy) — yaoki.academy

---

## Features

- Star ratings widget on product pages
- Trust badge on cart / footer
- Post-purchase review request emails on "Delivered" / "Shipped" order status
- Supports **Yotpo API v1** (legacy — works on all accounts) and **Core API v3** (requires activation by Yotpo support)
- API version selectable from the back-office — no code changes needed
- Compatible with PrestaShop 1.7.x through 8.x

---

## Requirements

- PrestaShop 1.7.0 or higher
- PHP 7.4+ (8.x recommended)
- cURL extension enabled
- A Yotpo account with API credentials

---

## Installation

1. Download the zip from the [releases page](https://github.com/amar-yaoki/yotpo_reviews/releases) or click **Code → Download ZIP**
2. Go to **Back-Office → Modules → Module Manager → Upload a module**
3. Upload the zip
4. Go to the module configuration:
   - Enter your **App Key** and **Secret** (found in Yotpo Admin → Settings → API Keys)
   - Enter your **Store ID** (required for API v3 only)
   - Select **API Version** (v1 or v3)
5. Click Save — the module tests the connection and confirms success

---

## Configuration

| Setting | Required | Notes |
|---|---|---|
| App Key | Yes | Yotpo Admin → Settings → API Keys |
| Secret | Yes | Yotpo API secret |
| Store ID | API v3 only | Yotpo Admin → Settings |
| API Version | Yes | v1 (default) or v3 (contact Yotpo to enable) |

---

## Hooks

| Hook | Purpose |
|---|---|
| `displayHeader` | Loads Yotpo widget CSS + JS |
| `displayProductAdditionalInfo` | Star rating widget on product pages |
| `displayReassurance` | Trust badge |
| `actionOrderStatusPostUpdate` | Submits order for review email on Delivered/Shipped |

---

## API Compatibility

### API v1 (default)
Works on all Yotpo accounts. No special activation required.
```
POST https://api.yotpo.com/apps/{key}/purchases
```

### Core API v3
Requires Core API access enabled by Yotpo support (contact them to activate).
```
POST https://api.yotpo.com/core/v3/stores/{store_id}/orders
```

---

## Disclaimer

This module was built and tested in a specific production environment. It has not been tested across every PrestaShop configuration or hosting setup. It is released to the community as-is in the hope that it can be useful and improved. Bug reports, feedback, and pull requests are welcome.

---

## License

**Non-Commercial License** — free to use, modify, and distribute for personal, educational, and non-commercial purposes only.

Commercial use (client projects, bundling in paid products, resale) requires a separate commercial license.  
Contact: [amar@yaoki.academy](mailto:amar@yaoki.academy)

See `LICENSE` for full terms.

---

## Changelog

### 1.0.0
- Initial public release
- API v1 and v3 support
- Star rating widget, trust badge, post-purchase review emails
- Compatible with PrestaShop 1.7.x – 8.x

---

*Developed by [Amar Amoretti](https://yaoki.academy) — yaoki.academy*