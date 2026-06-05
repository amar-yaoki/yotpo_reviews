# CHECKPOINT COMPLETO — 03 Giugno 2026
# Progetto: Cipriani Leather

> **Scopo di questo file:** Contiene lo storico completo del progetto, l'analisi SEO, i problemi critici, i moduli installati. Basta leggere questo file per ripartire esattamente da dove ci siamo fermati.

---

## 1. IDENTITÀ DEL PROGETTO

| Campo | Valore |
|-------|--------|
| **Sito** | https://www.ciprianileather.com |
| **Tipo** | E-commerce pelletteria di lusso |
| **Materiali** | Coccodrillo, struzzo, pitone, squalo, vitello |
| **Fondazione** | 1948 — Produzione artigianale italiana |
| **Stack** | PrestaShop 1.7+ |
| **Lingue** | 5: IT, EN, FR, ES, DE (URL con prefisso locale) |
| **Prodotti** | ~235 per lingua (~1175 URL totali indicizzabili) |
| **Modello** | Made-to-order / artigianale |
| **Stato attuale** | Solo audit SEO eseguito. Nessuna modifica al codice. |
| **Cartella root** | `PJ-ciprianileather.com/` |
| **Ultima sessione** | 03 Giugno 2026 |

---

## 2. FILE NEL PROGETTO

```
PJ-ciprianileather.com/
├── CHECKPOINT-03_06_2026.md                          ← QUESTO FILE
├── DOCUMENTAZIONE.md                                 ← Documentazione + audit (38 righe)
├── opencode.json                                     ← Config progetto
├── ciprianileather-seo-audit-claude-30_04_2026.pdf   ← Audit SEO completo
├── ciprianileather-seo-audit.html                    ← Audit in HTML
└── public_html/                                      ← (non presente, referenza)
```

**Nota:** Artifact parziale. Core PrestaShop, tema e moduli non presenti in archivio. Solo audit SEO + modulo myyotpo documentato.

---

## 3. MODULI INSTALLATI

| Modulo | Versione | Descrizione |
|--------|----------|-------------|
| myyotpo | 1.4.7 | Integrazione Yotpo: recensioni clienti, stelline prodotto, badge fiducia, email post-acquisto |

---

## 4. SEO AUDIT (30 Aprile 2026)

**Score: 49/100**

### 🔴 Problemi critici (da risolvere ASSOLUTAMENTE):

| Problema | Dettaglio | Impatto |
|----------|-----------|---------|
| **Zero schema markup sitewide** | Nessun JSON-LD Organization, Product, BreadcrumbList, LocalBusiness | Google non capisce chi sei, che prodotti vendi, dove sei. CRITICO per E-E-A-T e rich snippet |
| **Hreflang mancanti** | 5 lingue (IT, EN, FR, ES, DE) ma nessun tag hreflang | Google vede contenuti simili in lingue diverse come duplicati. Ogni lingua dovrebbe puntare alle altre 4 |
| **No canonical tags** | Nessuna pagina ha `<link rel="canonical">` | Rischio contenuto duplicato altissimo (stesso prodotto in 5 lingue senza canonical) |
| **Sitemap non standard** | Percorso: `/1_index_sitemap.xml` (non `/sitemap.xml`) | Crawler potrebbero non trovarla; va standardizzata o referenziata in robots.txt |
| **Immagini senza width/height** | Nessuna immagine prodotto ha attributi width/height | Cumulative Layout Shift (CLS) alto → penalità Core Web Vitals |
| **Meta description assenti** | Pagine prodotto senza meta description | CTR organico basso, Google sceglie snippet a caso dal contenuto |
| **Nessun indirizzo fisico/telefono** | Sul sito non sono presenti dati NAP (Nome, Indirizzo, Telefono) | E-E-A-T danneggiato: un'azienda artigiana dal 1948 senza indirizzo è un segnale negativo |

### 🟠 Problemi secondari:

| Problema | Dettaglio |
|----------|-----------|
| No AI bot rules in robots.txt | Crawler AI (GPTBot, CCBot, ecc.) non hanno restrizioni |
| No llms.txt | File che dice ai modelli AI quali contenuti possono usare per training |

---

## 5. STRATEGIA DI INTERVENTO PROPOSTA

### Schema Markup JSON-LD (priorità massima)
```json
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Cipriani",
  "foundingDate": "1948",
  "description": "Produzione artigianale di pelletteria di lusso",
  "address": {},
  "contactPoint": {},
  "sameAs": ["social links"]
}
```
Da fare per: Organization, Product (su ogni pagina prodotto), BreadcrumbList, LocalBusiness

### Hreflang (5 lingue)
Su ogni pagina: `<link rel="alternate" hreflang="it" href="https://www.ciprianileather.com/it/prodotto-x">` e analogo per EN, FR, ES, DE, x-default.

### Canonical
`<link rel="canonical" href="URL_CORRENTE">` su ogni pagina.

### Immagini
Aggiungere width/height a tutte le immagini prodotto nel tema PrestaShop.

### NAP
Aggiungere indirizzo e telefono nel footer + pagina Contatti.

---

## 6. COSA FARE ORA (NEXT STEPS)

### 🔴 Immediato:
- [ ] Decidere se e quando iniziare a implementare le correzioni SEO
- [ ] Ottenere accesso al PrestaShop (admin + FTP) per modificare i file

### 🟠 Implementazione:
- [ ] Aggiungere JSON-LD Organization al tema globale
- [ ] Aggiungere JSON-LD Product nel template prodotto (product.tpl o .html)
- [ ] Aggiungere JSON-LD BreadcrumbList
- [ ] Aggiungere hreflang a tutte le pagine
- [ ] Aggiungere canonical a tutte le pagine
- [ ] Fixare sitemap (rinominare o aggiungere redirect)
- [ ] Aggiungere width/height alle immagini prodotto
- [ ] Aggiungere meta description ai prodotti
- [ ] Aggiungere NAP (indirizzo + telefono) nel footer

### 🟡 Secondario:
- [ ] Aggiungere AI bot rules in robots.txt
- [ ] Creare llms.txt

---

## 7. MODIFICHE EFFETTUATE (03 Giugno 2026 — Sessione 2)

### Fix: Mail After Purchase (MAP) non funzionante

**Problema:** Il modulo myyotpo v1.4.7 non inviava le richieste di review al cambio stato ordine.

**Root cause 1 — OAuth content-type errato (`HttpClient.php:55-101`):**
L'endpoint `/oauth/token` di Yotpo richiede `application/x-www-form-urlencoded`, ma il modulo inviava JSON. L'access token non veniva mai ottenuto → tutte le API call fallivano.

**Fix:** Curl separato per OAuth con `http_build_query()` e `Content-Type: application/x-www-form-urlencoded`.

**Root cause 2 — API deprecata (`YotpoOrder.php`):**
Il modulo chiamava l'endpoint v1 deprecato `POST /apps/{key}/purchases`. Yotpo ha migrato al Core API v3.

**Fix:** Migrato a `POST /core/v3/stores/{store_id}/orders` con:
- `Authorization: Bearer {token}` (header, non più `?utoken=` in query)
- Payload nel formato Core API v3 (external_id, order_date, customer, line_items)
- `MyYotpoService.php`: aggiunti `firstname`/`lastname` separati per il nuovo payload
- `myyotpo.php`: try-catch nella hook per non bloccare il cambio stato ordine
- Gestiti codici risposta 200, 201, 202

### File modificati:
| File | Modifica |
|------|----------|
| `classes/HttpClient.php` | Fix OAuth content-type |
| `classes/YotpoOrder.php` | Migrazione a Core API v3 |
| `classes/MyYotpoService.php` | Aggiunti firstname/lastname |
| `myyotpo.php` | Fix response code check + try-catch |

### Stato attuale:
- OAuth content-type fixato (form-urlencoded)
- API v1 ripristinata (non Core API v3 — account non abilitato)
- `x-api-key` aggiunto come metodo alternativo ma non usato
- Bottomline fixato (curl diretto, no log rumore)
- **DA TESTARE:** uploadare `YotpoOrder.php` + `HttpClient.php`, cambiare ordine a Review Reminder (13), controllare log e mail

### Da testare:
- [ ] Uploadare `classes/YotpoOrder.php` e `classes/HttpClient.php`
- [ ] Portare un ordine a "Delivered" (5) o "Review Reminder" (13) e verificare che la mail Yotpo arrivi
- [ ] Controllare i log PrestaShop in `Advanced Parameters > Logs` per messaggi "Yotpo"

---

## 8. COMANDI DI RIPRESA

In una nuova sessione, dimmi:
- **"riprendi Cipriani"** → riparto da questo checkpoint
- **"Cipriani codice"** → iniziamo a implementare le correzioni SEO
- **"Cipriani audit"** → rivediamo i dettagli dell'audit PDF
- **"Cipriani MAP"** → testiamo o fixiamo la Mail After Purchase

---

## 9. REFERENZE

- `DOCUMENTAZIONE.md` — Riepilogo progetto + audit (38 righe)
- `ciprianileather-seo-audit-claude-30_04_2026.pdf` — Audit SEO completo
- `ciprianileather-seo-audit.html` — Audit in formato HTML
- `opencode.json` — Configurazione

---

*Fine CHECKPOINT Cipriani Leather — 03 Giugno 2026*
