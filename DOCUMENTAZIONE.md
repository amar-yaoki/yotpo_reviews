# Cipriani Leather — Progetto

## Panoramica

E-commerce pelletteria di lusso su PrestaShop 1.7+. Produzione artigianale italiana dal 1948.
Materiali: coccodrillo, struzzo, pitone, squalo, vitello.

- **5 lingue:** IT, EN, FR, ES, DE (URL con prefisso locale)
- **Prodotti:** ~235 per lingua (~1175 URL totali)
- **Modello:** Made-to-order / artigianale

## SEO Audit

File: `ciprianileather-seo-audit-claude-30_04_2026.pdf`
Score: **49/100**

### Critici (da risolvere)
- Zero schema markup sitewide (JSON-LD Organization, Product, BreadcrumbList assenti)
- Hreflang mancanti nonostante 5 lingue
- No canonical tags (rischio contenuto duplicato)
- Sitemap a percorso non standard `/1_index_sitemap.xml`
- Immagini prive di width/height (CLS)
- Meta description assenti su pagine prodotto
- Nessun indirizzo fisico/telefono (E-E-A-T)

### Secondari
- No AI bot rules in robots.txt
- No llms.txt

## Moduli Installati

| Modulo | Versione | Descrizione |
|--------|----------|-------------|
| myyotpo | 1.4.7 | Integrazione Yotpo (recensioni, stelline, badge, mail post-acquisto) |

## Note

Artifact parziale: contiene solo audit SEO + modulo myyotpo. Core PrestaShop, tema e altri moduli non presenti in questo archivio.
