# CIPRIANI SIZE MANAGER — CHECKPOINT SESSIONE
## Aggiornato al 04/06/2026

> **Protocollo sessioni future**: invia questo file a Claude Code all'inizio
> della sessione. Contiene tutto il contesto necessario per riprendere.

---

## 1. DESCRIZIONE PROGETTO

App Flutter **100% offline** per la gestione personale delle taglie di abbigliamento.
Brand: **Cipriani Leather** (pelletteria/sartoria di lusso).
Distribuzione: gratuita, nessun backend, nessuna rete, DB locale sul dispositivo.
Piattaforme target: **Android + iOS** (iOS richiede Mac con Xcode).
Stato: **sviluppo attivo — nessun utente reale con dati salvati**.

**Stack:**
- Flutter / Dart
- sembast (DB locale NoSQL)
- 7 categorie, 29 tipi di capo
- Multilingua: IT, EN, FR, ES, DE, JP

---

## 2. AMBIENTE DI SVILUPPO (Windows)

| Tool | Percorso / Note |
|---|---|
| Flutter | `C:\dev\flutter\bin` — aggiunto al PATH utente |
| Android Studio | Installato — Virtual Device Manager disponibile |
| Emulatore | Pixel 8 API 37 — avviare da Android Studio → Virtual Device Manager |
| JAVA_HOME | `C:\Program Files\Android\Android Studio\jbr` |
| ANDROID_HOME | `C:\Users\amard\AppData\Local\Android\Sdk` |
| Comando run | `flutter run -d emulator-5554` dalla cartella progetto |

**Note importanti:**
- Non chiudere mai l'emulatore tra una sessione e l'altra — ci vuole molto a riavviarlo
- Prima compilazione lenta (~45s), le successive ~20s
- Test iOS: non possibile su Windows — l'amico testa su iPhone fisico

---

## 3. STRUTTURA FILE

```
lib/
├── main.dart
├── app.dart                          # ✅ BUG FIXATO: navigatorKey per Admin button
├── models/
│   ├── category.dart
│   ├── size_type.dart
│   ├── saved_size.dart               # ⚠️ NON CANCELLARE — serve per migrazione v1→v2
│   ├── saved_item.dart               # NUOVO v2
│   ├── measurement.dart              # NUOVO v2
│   ├── measurement_field.dart        # NUOVO v2
│   ├── admin_config.dart
│   └── app_settings.dart            # ⚠️ adminPass ancora presente ma non usato per auth
├── database/
│   ├── database_helper.dart          # ✅ CORRETTO — import paths, DB name, migrazione atomica
│   └── seed_data.dart
├── services/
│   └── admin_auth_service.dart       # ✅ BUG FIXATO: rimosso fallback cipriani2024
├── providers/
│   └── theme_provider.dart
├── l10n/
│   └── localization.dart
├── pages/
│   ├── home_page.dart
│   ├── category_page.dart
│   ├── size_guide_page.dart
│   ├── saved_sizes_page.dart
│   └── admin_page.dart               # ✅ BUG FIXATO: schermata primo accesso + password min 8 chars
└── widgets/
    └── category_card.dart
```

---

## 4. BUG FIXATI IN QUESTA SESSIONE

### ✅ 4.1 Admin button non rispondeva
**File:** `lib/app.dart`
**Causa:** `Navigator.push(context, ...)` usava il context di `_SizeManagerAppState`
che è sopra il `MaterialApp` nell'albero — il Navigator non era raggiungibile.
**Fix:** aggiunto `GlobalKey<NavigatorState> _navigatorKey` e usato
`_navigatorKey.currentState?.push(...)`.

### ✅ 4.2 Password default hardcoded `cipriani2024`
**File:** `lib/services/admin_auth_service.dart`
**Causa:** fallback `if (hash == null) return pw == 'cipriani2024'`
**Fix:** rimosso fallback — se nessuna password è impostata, accesso negato.
Aggiunto metodo `isPasswordStrong()` (min 8 chars + almeno un numero).

### ✅ 4.3 Nessuna schermata primo accesso
**File:** `lib/pages/admin_page.dart`
**Fix:** aggiunta schermata `_buildFirstAccessSetup()` mostrata quando
`AdminAuthService.hasPassword()` restituisce false. Forza creazione
password forte prima di accedere all'admin.

### ✅ 4.4 Minimo password troppo basso
**File:** `lib/pages/admin_page.dart`
**Fix:** da 4 a 8 caratteri + almeno un numero. Validazione tramite
`AdminAuthService.isPasswordStrong()` sia nel primo accesso che nel cambio password.

---

## 5. BUG CORRETTI IN SESSIONI PRECEDENTI

### ✅ 5.1 Import paths sbagliati in database_helper.dart
Corretti da `'../data/models/'` a `'../models/'`

### ✅ 5.2 Nome file DB con suffisso _v2
Corretto da `cipriani_sizes_v2.db` a `cipriani_sizes.db`

### ✅ 5.3 deleteItem non cancellava le misure
Fix: transazione che cancella prima le misure poi il capo

### ✅ 5.4 Migrazione non atomica
Fix: tutta la migrazione in `db.transaction()` con check anti-duplicati

### ✅ 5.5 Misure false per taglie non numeriche
Fix: Measurement creata SOLO se il valore è numerico

---

## 6. COSA RESTA DA FARE

### 🔴 P0 — Critico (prossima sessione)

- [ ] **`flutter analyze`** — girare e riportare output, deve essere 0 errori
- [ ] **CupertinoLocalizations mancante** — aggiungere `GlobalCupertinoLocalizations.delegate`
  in `localizationsDelegates` dentro `app.dart` (1 riga, fix facile)
- [ ] **Null check operator on null value** — investigare, appare al runtime dopo avvio app
- [ ] **Verificare che i 3 nuovi modelli** (`saved_item.dart`, `measurement.dart`,
  `measurement_field.dart`) siano effettivamente usati dalla UI
- [ ] **Tabelle conversione** — estendere come da Sezione 7
- [ ] **Bug conversione cinture** — vedere Sezione 7

### 🟠 P1 — Importante

- [ ] Schermata salvataggio capo con:
  - Campo etichetta (es. "Camicia papà")
  - Selettore vestibilità: slim / regular / relaxed / oversize
  - Toggle Modalità rapida ⇄ Modalità dettagliata
  - Note generali
- [ ] Validazione `isInRange()` su ogni input misura
- [ ] Sicurezza: URL video sanificati (solo https, domini youtube.com / youtu.be)
- [ ] Sicurezza: SVG admin — validazione formato + limite 50KB
- [ ] Performance: lazy loading liste con `.builder`
- [ ] Performance: cache parsing SVG

### 🟡 P2 — Futuro

- [ ] Esportazione scheda misure in PDF
- [ ] Profili multipli (io, moglie, regalo)
- [ ] Guida visiva per ogni misura (dove misurare sul corpo)

---

## 7. TABELLE CONVERSIONE — DA ESTENDERE

File da trovare: `size_conversions.dart` o equivalente.

| Categoria | Problema | Fix richiesto |
|---|---|---|
| Cinture | Bug: usa waist size invece di lunghezza fisica in pollici | Lunghezza pollici = cm / 2.54. Separare le due misure |
| Camicie colletto | Manca il 40 (range era 36-47) | Range 35-50 passi da 1 |
| Pantaloni IT | Range 44-58 troppo stretto | Estendere a 38-66 |
| Giacche/Completi IT | Range 44-58 troppo stretto | Estendere a 42-66 |
| Scarpe EU | Mancano 34, 47, 48 | Range 34-48 |
| Anelli IT | Scala incompleta | Range 6-30 |
| Lettere | Solo XS-XXL | Estendere a XXS→5XL |

⚠️ **Importante:** la tabella lettere (S/M/L) NON va usata come fallback
per anelli, occhiali, orecchini — per questi mostrare solo valore numerico.

---

## 8. ARCHITETTURA DATABASE

```
_meta          → versione DB {version: 2}
categories     → 7 categorie
size_types     → 29 tipi di capo
saved_sizes    → VECCHIO store v1 (NON cancellare)
saved_items    → NUOVO store v2 (SavedItem)
measurements   → NUOVO store v2 (Measurement)
admin_config   → configurazioni admin per tipo/lingua
app_settings   → impostazioni app (logo, colori, password)
```

Relazione: `SizeType (1) ──< SavedItem (N) ──< Measurement (N)`

---

## 9. PRINCIPI DA NON VIOLARE

1. App 100% offline — nessuna chiamata di rete
2. `saved_size.dart` NON va cancellato
3. Nessuna perdita di dati utente
4. Codice e commenti in inglese, UI multilingua
5. Mai "fatto" senza output reale di `flutter analyze`

---

## 10. COMANDI UTILI

```powershell
# Avvia emulatore (da Android Studio → Virtual Device Manager → ▶️ Pixel 8)

# Avvia app sull'emulatore
cd "C:\projects\PJ-ciprianileather.com\APP_cipriani_size_manager"
flutter run -d emulator-5554

# Analisi errori
flutter analyze

# Build APK per Android
flutter build apk

# Build per iOS (solo su Mac)
flutter build ios
```

---

## 11. DIPENDENZE

| Pacchetto | Versione | Scopo |
|---|---|---|
| sembast | attivo | Database locale NoSQL |
| flutter_secure_storage | ^9.2.4 | Password/token crittografati |
| crypto | ^3.0.6 | SHA-256 hashing |
| local_auth | ^2.3.0 | Impronta / Face ID |
| image_picker | ^1.1.2 | Caricamento logo |
| google_fonts | ^6.2.1 | Font da Google |
| url_launcher | ^6.3.1 | Apertura video YouTube |
| flutter_svg | ^2.0.17 | Supporto SVG |

---

*Checkpoint creato il 04/06/2026 — inviare questo file a Claude Code all'inizio della prossima sessione*
