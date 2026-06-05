import 'dart:typed_data';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import '../database/database_helper.dart';
import '../models/size_type.dart';
import '../models/admin_config.dart';
import '../models/app_settings.dart';
import '../l10n/localization.dart';
import '../providers/theme_provider.dart';
import '../services/admin_auth_service.dart';

class AdminPage extends StatefulWidget {
  final ThemeProvider themeProvider;
  const AdminPage({super.key, required this.themeProvider});

  @override
  State<AdminPage> createState() => _AdminPageState();
}

class _AdminPageState extends State<AdminPage> {
  final _db = DatabaseHelper.instance;
  final _picker = ImagePicker();
  bool _loggedIn = false;
  bool _loginCheckDone = false;
  bool _bioAvailable = false;
  bool _isFirstAccess = false; // true = nessuna password impostata, mostra setup
  final _loginUserCtrl = TextEditingController();
  final _loginPassCtrl = TextEditingController();
  String? _loginError;

  /* guide tab */
  List<SizeType> _types = [];
  SizeType? _selected;
  String _lang = 'it';
  final _descCtrl = TextEditingController();
  final _videoCtrl = TextEditingController();
  final _videoLangCtrl = TextEditingController();
  static const _langs = ['it', 'en', 'fr', 'es', 'de'];

  /* look & feel */
  AppSettings _settings = AppSettings();
  Color _accentColor = const Color(0xFFf47D39);
  Color _bgColor = const Color(0xFF121212);
  Color _surfaceColor = const Color(0xFF1E1E1E);
  String _font = 'System';
  Uint8List? _logoBytes;
  String _logoMime = 'image/png';
  final _userCtrl = TextEditingController();
  final _passCtrl = TextEditingController();

  @override
  void initState() {
    super.initState();
    _checkLogin();
  }

  @override
  void dispose() {
    _descCtrl.dispose();
    _videoCtrl.dispose();
    _videoLangCtrl.dispose();
    _userCtrl.dispose();
    _passCtrl.dispose();
    _loginUserCtrl.dispose();
    _loginPassCtrl.dispose();
    super.dispose();
  }

  Future<void> _checkLogin() async {
    try {
      final logged = await AdminAuthService.isLoggedIn();
      if (logged) {
        setState(() { _loggedIn = true; _loginCheckDone = true; });
        _load();
        return;
      }
      // Check if this is the first access (no password ever set)
      final hasPw = await AdminAuthService.hasPassword();
      if (!hasPw) {
        setState(() { _isFirstAccess = true; _loginCheckDone = true; });
        return;
      }
      _bioAvailable = await AdminAuthService.canUseBiometric();
    } catch (_) {}
    try { _settings = await _db.getSettings(); } catch (_) {}
    setState(() => _loginCheckDone = true);
  }

  Future<void> _doLogin() async {
    try {
      final ok = await AdminAuthService.checkPassword(_loginPassCtrl.text);
      if (ok) {
        await AdminAuthService.setLoggedIn();
        setState(() { _loggedIn = true; _loginError = null; });
        _load();
      } else {
        setState(() => _loginError = 'Password errata');
      }
    } catch (e) {
      setState(() => _loginError = 'Errore: $e');
    }
  }

  Future<void> _bioLogin() async {
    final ok = await AdminAuthService.authenticateBiometric();
    if (ok) {
      await AdminAuthService.setLoggedIn();
      setState(() { _loggedIn = true; _loginError = null; });
      _load();
    }
  }

  Future<void> _load() async {
    try {
      final types = await _db.getAllSizeTypes();
      final settings = await _db.getSettings();
      setState(() {
        _types = types;
        _settings = settings;
        _accentColor = Color(settings.accentColor);
        _bgColor = Color(settings.bgColor);
        _surfaceColor = Color(settings.surfaceColor);
        _font = settings.fontFamily;
        _logoBytes = settings.logoBytes;
        _logoMime = settings.logoMime;
        _userCtrl.text = settings.adminUser;
        _passCtrl.clear();
      });
      if (_selected != null) {
        _selected = types.firstWhere(
          (t) => t.id == _selected!.id,
          orElse: () => types.first,
        );
      }
      await _loadConfig();
    } catch (_) {}
  }

  Future<void> _loadConfig() async {
    if (_selected == null) return;
    try {
      final c = await _db.getConfig(_selected!.id!, _lang);
      setState(() {
        _descCtrl.text = c?.description ?? '';
        _videoCtrl.text = c?.videoUrl ?? '';
        _videoLangCtrl.text = c?.videoLanguage ?? '';
      });
    } catch (_) {}
  }

  Future<void> _saveGuide() async {
    if (_selected == null) return;
    final videoUrl = _videoCtrl.text.trim();
    if (!AdminAuthService.isValidUrl(videoUrl)) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Text('URL non valido: usa solo https://youtube.com o https://youtu.be'),
        ),
      );
      return;
    }
    try {
      await _db.saveConfig(AdminConfig(
        sizeTypeId: _selected!.id!,
        language: _lang,
        description: _descCtrl.text.trim(),
        videoUrl: videoUrl,
        videoLanguage: _videoLangCtrl.text.trim(),
      ));
      if (!mounted) return;
      ScaffoldMessenger.of(context)
          .showSnackBar(const SnackBar(content: Text('Guida salvata!')));
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context)
          .showSnackBar(SnackBar(content: Text('Errore: $e')));
    }
  }

  Future<void> _pickLogo() async {
    try {
      final x = await _picker.pickImage(
        source: ImageSource.gallery,
        maxWidth: 512,
        maxHeight: 512,
      );
      if (x == null) return;
      final bytes = await x.readAsBytes();
      final ext = x.path.toLowerCase().endsWith('png') ? 'image/png' : 'image/jpeg';
      setState(() { _logoBytes = bytes; _logoMime = ext; });
    } catch (_) {}
  }

  void _pickColor(Color current, ValueChanged<Color> onPick) {
    showDialog(
      context: context,
      builder: (_) => AlertDialog(
        backgroundColor: const Color(0xFF1E1E1E),
        title: const Text('Scegli colore', style: TextStyle(color: Colors.white)),
        content: SizedBox(
          width: 300, height: 200,
          child: _ColorPicker(initial: current, onChanged: onPick),
        ),
      ),
    );
  }

  Future<void> _saveLook() async {
    final user = _userCtrl.text.trim();
    final pass = _passCtrl.text.trim();
    if (user.isEmpty) {
      ScaffoldMessenger.of(context)
          .showSnackBar(const SnackBar(content: Text('Inserisci username')));
      return;
    }
    try {
      final updated = _settings.copyWith(
        accentColor: _accentColor.toARGB32(),
        bgColor: _bgColor.toARGB32(),
        surfaceColor: _surfaceColor.toARGB32(),
        fontFamily: _font,
        logoBytes: _logoBytes,
        logoMime: _logoMime,
        adminUser: user,
        adminPass: pass,
      );
      await _db.saveSettings(updated);
      if (pass.isNotEmpty) {
        if (!AdminAuthService.isPasswordStrong(pass)) {
          if (!mounted) return;
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Password: min 8 caratteri e almeno un numero')),
          );
          return;
        }
        await AdminAuthService.setPassword(pass);
      }
      widget.themeProvider.update(updated);
      setState(() => _settings = updated);
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Salvato! Riavvia per vedere i cambiamenti')),
      );
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context)
          .showSnackBar(SnackBar(content: Text('Errore: $e')));
    }
  }

  Future<void> _resetLogo() async {
    setState(() { _logoBytes = null; _logoMime = 'image/png'; });
  }

  Future<void> _logout() async {
    await AdminAuthService.logout();
    setState(() { _loggedIn = false; _loginUserCtrl.clear(); _loginPassCtrl.clear(); });
  }

  @override
  Widget build(BuildContext context) {
    if (!_loginCheckDone) {
      return Scaffold(
        backgroundColor: const Color(0xFF121212),
        body: const Center(child: CircularProgressIndicator()),
      );
    }
    if (_isFirstAccess) return _buildFirstAccessSetup();
    if (!_loggedIn) return _buildLogin();
    final accent = widget.themeProvider.accent;
    return DefaultTabController(
      length: 2,
      child: Scaffold(
        backgroundColor: widget.themeProvider.bg,
        appBar: AppBar(
          title: const Text('Admin', style: TextStyle(color: Colors.white)),
          bottom: TabBar(
            indicatorColor: accent,
            labelColor: accent,
            unselectedLabelColor: Colors.grey,
            tabs: const [
              Tab(icon: Icon(Icons.edit), text: 'Guide'),
              Tab(icon: Icon(Icons.palette), text: 'Look & Feel'),
            ],
          ),
          actions: [
            IconButton(
              icon: Icon(Icons.logout, color: accent),
              onPressed: _logout,
              tooltip: 'Logout',
            ),
          ],
        ),
        body: TabBarView(
          children: [_buildGuideTab(), _buildLookTab()],
        ),
      ),
    );
  }

  // Shown only on first ever access — forces creation of a strong password
  Widget _buildFirstAccessSetup() {
    final accent = widget.themeProvider.accent;
    final bg = widget.themeProvider.bg;
    final surface = widget.themeProvider.surface;
    final confirmCtrl = TextEditingController();
    return Scaffold(
      backgroundColor: bg,
      body: Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(32),
          child: StatefulBuilder(
            builder: (context, setLocal) {
              return Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(Icons.admin_panel_settings, size: 64, color: accent),
                  const SizedBox(height: 16),
                  Text('Primo accesso', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: accent)),
                  const SizedBox(height: 8),
                  Text(
                    'Crea la password admin.\nMin 8 caratteri e almeno un numero.',
                    textAlign: TextAlign.center,
                    style: TextStyle(color: Colors.grey[400]),
                  ),
                  const SizedBox(height: 32),
                  TextField(
                    controller: _loginPassCtrl,
                    obscureText: true,
                    style: const TextStyle(color: Colors.white),
                    decoration: InputDecoration(
                      hintText: 'Nuova password',
                      hintStyle: TextStyle(color: Colors.grey[500]),
                      filled: true, fillColor: surface,
                      border: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
                    ),
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: confirmCtrl,
                    obscureText: true,
                    style: const TextStyle(color: Colors.white),
                    decoration: InputDecoration(
                      hintText: 'Conferma password',
                      hintStyle: TextStyle(color: Colors.grey[500]),
                      filled: true, fillColor: surface,
                      border: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
                    ),
                  ),
                  if (_loginError != null)
                    Padding(
                      padding: const EdgeInsets.only(top: 12),
                      child: Text(_loginError!, style: const TextStyle(color: Colors.redAccent)),
                    ),
                  const SizedBox(height: 20),
                  SizedBox(
                    width: double.infinity,
                    child: ElevatedButton(
                      onPressed: () async {
                        final pw = _loginPassCtrl.text;
                        if (!AdminAuthService.isPasswordStrong(pw)) {
                          setState(() => _loginError = 'Min 8 caratteri e almeno un numero');
                          return;
                        }
                        if (pw != confirmCtrl.text) {
                          setState(() => _loginError = 'Le password non coincidono');
                          return;
                        }
                        await AdminAuthService.setPassword(pw);
                        await AdminAuthService.setLoggedIn();
                        setState(() { _isFirstAccess = false; _loggedIn = true; _loginError = null; });
                        _load();
                      },
                      style: ElevatedButton.styleFrom(
                        backgroundColor: accent, foregroundColor: Colors.white,
                        padding: const EdgeInsets.symmetric(vertical: 16),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                      ),
                      child: const Text('Crea password e accedi', style: TextStyle(fontSize: 16)),
                    ),
                  ),
                ],
              );
            },
          ),
        ),
      ),
    );
  }

  Widget _buildLogin() {
    final accent = widget.themeProvider.accent;
    final bg = widget.themeProvider.bg;
    final surface = widget.themeProvider.surface;
    return Scaffold(
      backgroundColor: bg,
      body: Center(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(32),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Icon(Icons.lock_outline, size: 64, color: accent),
              const SizedBox(height: 24),
              Text('Admin Access', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: accent)),
              const SizedBox(height: 32),
              TextField(
                controller: _loginPassCtrl,
                obscureText: true,
                style: const TextStyle(color: Colors.white),
                decoration: InputDecoration(
                  hintText: 'Password',
                  hintStyle: TextStyle(color: Colors.grey[500]),
                  filled: true,
                  fillColor: surface,
                  border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
                ),
                onSubmitted: (_) => _doLogin(),
              ),
              if (_loginError != null)
                Padding(
                  padding: const EdgeInsets.only(top: 12),
                  child: Text(_loginError!, style: const TextStyle(color: Colors.redAccent)),
                ),
              const SizedBox(height: 16),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: _doLogin,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: accent,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  ),
                  child: const Text('Entra', style: TextStyle(fontSize: 16)),
                ),
              ),
              if (_bioAvailable) ...[
                const SizedBox(height: 12),
                SizedBox(
                  width: double.infinity,
                  child: OutlinedButton.icon(
                    onPressed: _bioLogin,
                    icon: const Icon(Icons.fingerprint),
                    label: const Text('Impronta / Face ID'),
                    style: OutlinedButton.styleFrom(
                      foregroundColor: accent,
                      side: BorderSide(color: accent),
                      padding: const EdgeInsets.symmetric(vertical: 16),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    ),
                  ),
                ),
              ],
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildGuideTab() {
    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        const Text('1. Scegli il tipo misura',
            style: TextStyle(color: Color(0xFFf47D39), fontWeight: FontWeight.w600)),
        const SizedBox(height: 8),
        DropdownButtonFormField<int>(
          initialValue: _selected?.id,
          dropdownColor: const Color(0xFF1E1E1E),
          style: const TextStyle(color: Colors.white),
          decoration: InputDecoration(
            filled: true, fillColor: const Color(0xFF1E1E1E),
            border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
          ),
          items: _types.map((st) => DropdownMenuItem(
                value: st.id,
                child: Text(AppLocalizations.of(context).tr(st.nameKey)),
              )).toList(),
          onChanged: (id) {
            setState(() => _selected = _types.firstWhere((t) => t.id == id));
            _loadConfig();
          },
        ),
        const SizedBox(height: 20),
        const Text('2. Scegli la lingua',
            style: TextStyle(color: Color(0xFFf47D39), fontWeight: FontWeight.w600)),
        const SizedBox(height: 8),
        SegmentedButton<String>(
          segments: _langs.map((l) => ButtonSegment(value: l, label: Text(l.toUpperCase()))).toList(),
          selected: {_lang},
          onSelectionChanged: (v) { setState(() => _lang = v.first); _loadConfig(); },
          style: SegmentedButton.styleFrom(
              selectedBackgroundColor: const Color(0xFFf47D39), selectedForegroundColor: Colors.white),
        ),
        const SizedBox(height: 20),
        const Text('3. Testo guida',
            style: TextStyle(color: Color(0xFFf47D39), fontWeight: FontWeight.w600)),
        const SizedBox(height: 8),
        TextField(
          controller: _descCtrl, maxLines: 4,
          style: const TextStyle(color: Colors.white),
          decoration: InputDecoration(
            hintText: 'Scrivi la guida in ${_lang.toUpperCase()}...',
            hintStyle: TextStyle(color: Colors.grey[500]), filled: true,
            fillColor: const Color(0xFF1E1E1E),
            border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
          ),
        ),
        const SizedBox(height: 20),
        const Text('4. URL video YouTube',
            style: TextStyle(color: Color(0xFFf47D39), fontWeight: FontWeight.w600)),
        const SizedBox(height: 8),
        TextField(
          controller: _videoCtrl,
          style: const TextStyle(color: Colors.white),
          decoration: InputDecoration(
            hintText: 'https://youtube.com/watch?v=...',
            hintStyle: TextStyle(color: Colors.grey[500]), filled: true,
            fillColor: const Color(0xFF1E1E1E),
            border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
          ),
        ),
        const SizedBox(height: 8),
        TextField(
          controller: _videoLangCtrl,
          style: const TextStyle(color: Colors.white),
          decoration: InputDecoration(
            hintText: 'Lingua video (it, en, fr, es, de)',
            hintStyle: TextStyle(color: Colors.grey[500]), filled: true,
            fillColor: const Color(0xFF1E1E1E),
            border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
          ),
        ),
        const SizedBox(height: 24),
        SizedBox(
          width: double.infinity,
          child: ElevatedButton(
            onPressed: _saveGuide,
            style: ElevatedButton.styleFrom(
              backgroundColor: const Color(0xFFf47D39), foregroundColor: Colors.white,
              padding: const EdgeInsets.symmetric(vertical: 16),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            ),
            child: const Text('Salva Guida', style: TextStyle(fontSize: 16)),
          ),
        ),
      ]),
    );
  }

  Widget _buildLookTab() {
    final accent = widget.themeProvider.accent;
    final surface = widget.themeProvider.surface;
    return SingleChildScrollView(
      padding: const EdgeInsets.all(16),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        const Text('Logo', style: TextStyle(color: Color(0xFFf47D39), fontWeight: FontWeight.w600, fontSize: 16)),
        const SizedBox(height: 12),
        Center(
          child: GestureDetector(
            onTap: _pickLogo,
            child: Container(
              width: 140, height: 140,
              decoration: BoxDecoration(
                color: surface,
                borderRadius: BorderRadius.circular(16),
                border: Border.all(color: accent, width: 2),
              ),
              child: _logoBytes != null
                  ? ClipRRect(
                      borderRadius: BorderRadius.circular(14),
                      child: Image.memory(_logoBytes!, fit: BoxFit.contain))
                  : Column(mainAxisAlignment: MainAxisAlignment.center, children: [
                      Icon(Icons.add_photo_alternate, size: 40, color: accent),
                      const SizedBox(height: 8),
                      Text('Tocca per caricare', style: TextStyle(color: Colors.grey[400])),
                      Text('max 512px', style: TextStyle(color: Colors.grey[500], fontSize: 12)),
                    ]),
            ),
          ),
        ),
        if (_logoBytes != null)
          Center(
            child: TextButton(
              onPressed: _resetLogo,
              child: const Text('Rimuovi logo', style: TextStyle(color: Colors.redAccent)),
            ),
          ),
        const SizedBox(height: 24),
        const Text('Colori', style: TextStyle(color: Color(0xFFf47D39), fontWeight: FontWeight.w600, fontSize: 16)),
        const SizedBox(height: 12),
        _colorRow('Accento', _accentColor, (c) => setState(() => _accentColor = c)),
        _colorRow('Sfondo', _bgColor, (c) => setState(() => _bgColor = c)),
        _colorRow('Card', _surfaceColor, (c) => setState(() => _surfaceColor = c)),
        const SizedBox(height: 24),
        const Text('Font', style: TextStyle(color: Color(0xFFf47D39), fontWeight: FontWeight.w600, fontSize: 16)),
        const SizedBox(height: 8),
        DropdownButtonFormField<String>(
          initialValue: _font,
          dropdownColor: const Color(0xFF1E1E1E),
          style: const TextStyle(color: Colors.white),
          decoration: InputDecoration(
            filled: true, fillColor: const Color(0xFF1E1E1E),
            border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
          ),
          items: const [
            DropdownMenuItem(value: 'System', child: Text('System (Default)')),
            DropdownMenuItem(value: 'PlayfairDisplay', child: Text('Playfair Display')),
            DropdownMenuItem(value: 'Montserrat', child: Text('Montserrat')),
            DropdownMenuItem(value: 'Lora', child: Text('Lora')),
            DropdownMenuItem(value: 'Roboto', child: Text('Roboto')),
          ],
          onChanged: (v) => setState(() => _font = v!),
        ),
        const SizedBox(height: 24),
        const Text('Credenziali Admin',
            style: TextStyle(color: Color(0xFFf47D39), fontWeight: FontWeight.w600, fontSize: 16)),
        const SizedBox(height: 8),
        TextField(
          controller: _userCtrl,
          style: const TextStyle(color: Colors.white),
          decoration: InputDecoration(
            hintText: 'Username', hintStyle: TextStyle(color: Colors.grey[500]),
            filled: true, fillColor: const Color(0xFF1E1E1E),
            border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
          ),
        ),
        const SizedBox(height: 8),
        TextField(
          controller: _passCtrl, obscureText: true,
          style: const TextStyle(color: Colors.white),
          decoration: InputDecoration(
            hintText: 'Nuova password (min 8 caratteri + un numero, lascia vuoto per non cambiare)',
            hintStyle: TextStyle(color: Colors.grey[500]),
            filled: true, fillColor: const Color(0xFF1E1E1E),
            border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(12), borderSide: BorderSide.none),
          ),
        ),
        const SizedBox(height: 24),
        SizedBox(
          width: double.infinity,
          child: ElevatedButton(
            onPressed: _saveLook,
            style: ElevatedButton.styleFrom(
              backgroundColor: _accentColor, foregroundColor: Colors.white,
              padding: const EdgeInsets.symmetric(vertical: 16),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            ),
            child: const Text('Salva Look & Credenziali', style: TextStyle(fontSize: 16)),
          ),
        ),
      ]),
    );
  }

  Widget _colorRow(String label, Color color, ValueChanged<Color> onChanged) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8),
      child: Row(children: [
        Text(label, style: const TextStyle(color: Colors.white)),
        const Spacer(),
        GestureDetector(
          onTap: () => _pickColor(color, onChanged),
          child: Container(
            width: 40, height: 40,
            decoration: BoxDecoration(
              color: color,
              borderRadius: BorderRadius.circular(8),
              border: Border.all(color: Colors.grey, width: 1),
            ),
          ),
        ),
        const SizedBox(width: 8),
        Text('#${color.toARGB32().toRadixString(16).substring(2).toUpperCase()}',
            style: TextStyle(color: Colors.grey[400], fontSize: 12)),
      ]),
    );
  }
}

class _ColorPicker extends StatefulWidget {
  final Color initial;
  final ValueChanged<Color> onChanged;
  const _ColorPicker({required this.initial, required this.onChanged});

  @override
  State<_ColorPicker> createState() => _ColorPickerState();
}

class _ColorPickerState extends State<_ColorPicker> {
  late double _hue;
  late double _sat;
  late double _val;

  @override
  void initState() {
    super.initState();
    final hsv = HSVColor.fromColor(widget.initial);
    _hue = hsv.hue;
    _sat = hsv.saturation;
    _val = hsv.value;
  }

  @override
  Widget build(BuildContext context) {
    final col = HSVColor.fromAHSV(1, _hue, _sat, _val).toColor();
    return Column(children: [
      Container(height: 30, decoration: BoxDecoration(color: col, borderRadius: BorderRadius.circular(8))),
      const SizedBox(height: 16),
      _slider('Tonalità', _hue, 360, (v) => setState(() => _hue = v)),
      _slider('Saturazione', _sat, 1, (v) => setState(() => _sat = v)),
      _slider('Luminosità', _val, 1, (v) => setState(() => _val = v)),
      const SizedBox(height: 16),
      ElevatedButton(
        onPressed: () { widget.onChanged(col); Navigator.pop(context); },
        style: ElevatedButton.styleFrom(backgroundColor: col),
        child: const Text('Ok', style: TextStyle(color: Colors.white)),
      ),
    ]);
  }

  Widget _slider(String label, double v, double max, ValueChanged<double> onChanged) {
    return Row(children: [
      SizedBox(width: 80, child: Text(label, style: const TextStyle(color: Colors.white, fontSize: 12))),
      Expanded(child: Slider(value: v, min: 0, max: max, onChanged: onChanged, activeColor: const Color(0xFFf47D39))),
    ]);
  }
}
