# CIPRIANI SIZE MANAGER — CHECKPOINT SESSIONE
## Aggiornato al 05/06/2026

> **Protocollo sessioni future**: invia questo file a Claude Code all'inizio
> della sessione. Contiene tutto il contesto necessario per riprendere.

---

## 1. DESCRIZIONE PROGETTO

App Flutter **100% offline** per la gestione personale delle taglie di abbigliamento.
Brand: **Cipriani Leather** (pelletteria/sartoria di lusso).
Distribuzione: gratuita (Free) + versione Pro a pagamento (attivazione in-app).
Piattaforme target: **Android + iOS** (iOS richiede Mac con Xcode).
Stato: **sviluppo attivo — nessun utente reale con dati salvati**.

**Stack:**
- Flutter / Dart
- sembast (DB locale NoSQL)
- 7 categorie, 29 tipi di capo
- Multilingua: IT, EN, FR, ES, DE, JP

---

## 2. STRATEGIA FREE vs PRO

| Funzione | Free | Pro |
|----------|------|-----|
| Taglie salvate per capo | ✅ | ✅ |
| Misure dettagliate | ✅ | ✅ |
| 1 profilo (io) | ✅ | ✅ |
| Guida video e descrizioni admin | ✅ | ✅ |
| Profili multipli (moglie, regalo…) | ❌ | ✅ |
| Storico misure nel tempo | ❌ | ✅ |
| Esportazione PDF scheda misure | ❌ | ✅ |
| Guida visiva interattiva (SVG per misura) | ❌ | ✅ |

**Meccanismo sblocco Pro:** acquisto in-app una tantum (no abbonamento) —
coerente con brand di lusso. Alternativa: codice attivazione da dare ai clienti Cipriani.

**Guida visiva interattiva:** l'admin carica SVG illustrativi per ogni singola misura
(es. dove mettere il metro per "collo", "spalle", ecc.) dalla pagina admin — stessa
logica delle icone categorie già implementata.

---

## 3. AMBIENTE DI SVILUPPO (Windows)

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
- Su nuovo PC: eseguire `flutter pub get` prima di `flutter analyze`

---

## 4. STRUTTURA FILE

```
lib/
├── main.dart
├── app.dart                          # ✅ BUG FIXATO: navigatorKey per Admin button
├── models/                           # ← UNICA fonte di verità per i modelli
│   ├── category.dart
│   ├── size_type.dart
│   ├── saved_size.dart               # ⚠️ NON CANCELLARE — serve per migrazione v1→v2
│   ├── saved_item.dart               # v2 — contiene anche enum Fit
│   ├── measurement.dart              # v2
│   ├── measurement_field.dart        # v2 — contiene MeasurementFieldSets + validate()
│   ├── admin_config.dart
│   └── app_settings.dart            # ⚠️ adminPass presente ma NON usata per auth
├── database/
│   ├── database_helper.dart          # ✅ import corretti, DB name, migrazione atomica
│   └── seed_data.dart
├── data/
│   ├── size_conversions.dart         # ✅ bug cinture corretto, range estesi
│   ├── measurement_fields.dart       # ⚠️ FILE LEGACY — non usato, da eliminare
│   ├── datasources/
│   │   └── size_datasource.dart      # ✅ import corretti → lib/models/
│   ├── models/                       # ⚠️ CARTELLA LEGACY — non usata, da eliminare
│   │   ├── measurement.dart
│   │   ├── measurement_field.dart
│   │   └── saved_item.dart
│   └── repositories/
│       └── size_repository_impl.dart # ✅ import corretti → lib/models/
├── domain/
│   └── repositories/
│       └── size_repository.dart      # ✅ import corretti → lib/models/
├── services/
│   └── admin_auth_service.dart       # ✅ rimosso fallback cipriani2024
├── providers/
│   └── theme_provider.dart
├── l10n/
│   └── localization.dart             # IT+EN completi; FR/ES/DE/JP mancano chiavi v2
├── pages/
│   ├── home_page.dart
│   ├── category_page.dart
│   ├── size_guide_page.dart          # ✅ import corretti, usa MeasurementFieldSets
│   ├── saved_sizes_page.dart         # ✅ import corretti, usa MeasurementFieldSets
│   └── admin_page.dart               # ⚠️ 4 issue flutter analyze da correggere
└── widgets/
    └── category_card.dart
```

---

## 5. STATO FLUTTER ANALYZE (05/06/2026)

```
flutter analyze → 4 issues found (0 errori, 1 warning, 3 info)

warning - unused_local_variable       admin_page.dart:304
info    - use_build_context_synchronously  admin_page.dart:221
info    - deprecated_member_use (value→initialValue)  admin_page.dart:465
info    - deprecated_member_use (value→initialValue)  admin_page.dart:600
```

Tutti e 4 in `admin_page.dart` — fix rapido stimato ~15 min.

---

## 6. BUG FIXATI (storico completo)

### ✅ Sessione 04/06/2026
- **Import paths**: corretti da `data/models/` a `models/` in 5 file
- **Doppia definizione modelli**: eliminata — `lib/models/` è ora l'unica fonte
- **enum Fit**: aggiunto a `saved_item.dart` (era `String fit`)
- **validate() + validationError()**: aggiunti a `MeasurementField`
- **getter `all`**: aggiunto a `MeasurementFieldSets`
- **4 labelKey sbagliati**: `field_neck`→`field_neck_circ`, `field_drop_length`→`field_earring_drop`, `field_head`→`field_head_circ`, `field_palm`→`field_palm_circ`
- **field_pants_waist**: aggiunta a localizzazione IT + EN
- **Bug cinture**: colonne GB/US ora mostrano lunghezza/2.54 (non girovita) per righe 75–105
- **Tabelle conversione**: cinture 75–150, camicie con 40, pantaloni 38–66, giacche 42–66, scarpe 34–48, anelli 6–30, lettere XXS–5XL

### ✅ Sessioni precedenti
- Admin button non rispondeva → `navigatorKey` in `app.dart`
- Password default `cipriani2024` hardcoded → rimosso fallback
- Schermata primo accesso admin → aggiunta
- Password minima da 4 a 8 chars + almeno un numero
- `deleteItem` ora cancella a cascata le misure
- Migrazione v1→v2 atomica con check anti-duplicati
- Misure false per taglie non numeriche → Measurement solo se valore numerico

---

## 7. TASK APERTI

### 🔴 P0 — Flutter analyze (tutti in admin_page.dart, ~15 min)
- [ ] Riga 221: `BuildContext` usato dopo gap async → aggiungere `mounted` check
- [ ] Riga 304: variabile `error` non usata → rimuovere
- [ ] Riga 465: `value` → `initialValue` (deprecato)
- [ ] Riga 600: `value` → `initialValue` (deprecato)

### 🟠 P1 — Free stabile (~5h totali)
- [ ] `app.dart`: aggiungere `GlobalCupertinoLocalizations.delegate` in localizationsDelegates
- [ ] Validazione `isInRange()` su ogni input misura nella UI di salvataggio
- [ ] Sicurezza: sanifica URL video (solo https + youtube.com/youtu.be) — già in `admin_auth_service.dart`, verificare che venga chiamato prima del lancio
- [ ] Sicurezza: valida SVG admin (formato + max 50KB) — già in `admin_auth_service.dart`, verificare che venga chiamato al caricamento
- [ ] Performance: lazy loading liste con `.builder` (GridView/ListView)
- [ ] Performance: cache parsing SVG icone
- [ ] Traduzioni FR/ES/DE/JP per ~30 chiavi campi misura v2
- [ ] Eliminare file legacy: `lib/data/models/` e `lib/data/measurement_fields.dart`

### 🔒 Pro — Versione a pagamento (~14–18h totali)
- [ ] Sistema attivazione Pro: campo `isPro` in `AppSettings`, schermata sblocco, lucchetto UI (~2h)
- [ ] Profili multipli: nuovo store DB `profiles`, UI selezione profilo (~4–6h)
- [ ] Storico misure nel tempo: store con timestamp, grafici trend (~4–6h)
- [ ] Esportazione PDF scheda misure: layout pulito con logo Cipriani (~3–4h)
- [ ] Guida visiva interattiva: SVG per ogni MeasurementField, caricabili da admin (~2–3h)

### 🟡 P2 — Futuro / da valutare
- [ ] Test migrazione v1→v2 con DB reale (obbligatorio prima del rilascio)
- [ ] Nome DB `cipriani_sizes.db` — confermare che corrisponda alla v1 (nessun git history disponibile)

---

## 8. ARCHITETTURA DATABASE

```
_meta          → versione DB {version: 2}
categories     → 7 categorie
size_types     → 29 tipi di capo
saved_sizes    → VECCHIO store v1 (NON cancellare — backup migrazione)
saved_items    → NUOVO store v2 (SavedItem)
measurements   → NUOVO store v2 (Measurement)
admin_config   → configurazioni admin per tipo/lingua (video, descrizioni, SVG)
app_settings   → impostazioni app (logo, colori, font, isPro)
```

Relazione: `SizeType (1) ──< SavedItem (N) ──< Measurement (N)`

**Da aggiungere per Pro:**
```
profiles       → profili multipli (nome, avatar, isPrimary)
measure_history → storico misure con timestamp
```

---

## 9. PRINCIPI DA NON VIOLARE

1. App 100% offline — nessuna chiamata di rete
2. `saved_size.dart` NON va cancellato (serve migrazione)
3. `lib/models/` è l'unica fonte di verità per i modelli (non `lib/data/models/`)
4. Nessuna perdita di dati utente
5. Codice e commenti in inglese, UI multilingua
6. Mai "fatto" senza output reale di `flutter analyze`
7. Mostrare diff prima di salvare modifiche

---

## 10. COMANDI UTILI

```powershell
# Su nuovo PC — prima cosa da fare
cd "C:\projects\PJ-ciprianileather.com\APP_cipriani_size_manager"
flutter pub get

# Avvia emulatore (da Android Studio → Virtual Device Manager → ▶️ Pixel 8)

# Avvia app sull'emulatore
flutter run -d emulator-5554

# Analisi errori
flutter analyze

# Build APK per Android
flutter build apk

# Build per iOS (solo su Mac)
flutter build ios
```

---

## 11. DIPENDENZE ATTUALI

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

**Da aggiungere per Pro:**
| Pacchetto | Scopo |
|---|---|
| pdf + printing | Esportazione PDF scheda misure |
| fl_chart | Grafici storico misure |
| in_app_purchase | Acquisto in-app (opzionale) |

---

*Checkpoint aggiornato il 05/06/2026*
