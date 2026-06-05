import 'package:flutter/material.dart';
import 'package:url_launcher/url_launcher.dart';
import '../services/admin_auth_service.dart';
import '../database/database_helper.dart';
import '../models/size_type.dart';
import '../models/saved_size.dart';
import '../models/admin_config.dart';
import '../l10n/localization.dart';

class SizeGuidePage extends StatefulWidget {
  final SizeType sizeType;
  const SizeGuidePage({super.key, required this.sizeType});

  @override
  State<SizeGuidePage> createState() => _SizeGuidePageState();
}

class _SizeGuidePageState extends State<SizeGuidePage> {
  final _db = DatabaseHelper.instance;
  final _labelCtrl = TextEditingController();
  final _valueCtrl = TextEditingController();
  bool _useInch = false;
  List<SavedSize> _savedSizes = [];
  AdminConfig? _config;

  @override
  void initState() {
    super.initState();
    _load();
  }

  @override
  void dispose() {
    _labelCtrl.dispose();
    _valueCtrl.dispose();
    super.dispose();
  }

  Future<void> _load() async {
    final lang = AppLocalizations.of(context).locale.languageCode;
    final saved = await _db.getSavedSizes(widget.sizeType.id!);
    final config = await _db.getConfig(widget.sizeType.id!, lang);
    setState(() {
      _savedSizes = saved;
      _config = config;
    });
  }

  Future<void> _saveSize() async {
    final label = _labelCtrl.text.trim();
    final value = _valueCtrl.text.trim();
    if (label.isEmpty || value.isEmpty) return;
    await _db.saveSize(SavedSize(
      sizeTypeId: widget.sizeType.id!,
      label: label,
      value: value,
      unit: _useInch ? 'in' : 'cm',
    ));
    _labelCtrl.clear();
    _valueCtrl.clear();
    await _load();
  }

  Future<void> _deleteSaved(int id) async {
    await _db.deleteSavedSize(id);
    await _load();
  }

  void _openVideo(String url) async {
    if (!AdminAuthService.isValidUrl(url)) return;
    final uri = Uri.parse(url);
    if (await canLaunchUrl(uri)) {
      await launchUrl(uri, mode: LaunchMode.externalApplication);
    }
  }

  String get _description {
    if (_config?.description != null && _config!.description!.isNotEmpty) {
      return _config!.description!;
    }
    final t = AppLocalizations.of(context);
    final key = widget.sizeType.descriptionKey;
    return key != null ? t.tr(key) : '';
  }

  String? get _videoUrl {
    if (_config?.videoUrl != null && _config!.videoUrl!.isNotEmpty) {
      return _config!.videoUrl;
    }
    return widget.sizeType.videoUrl;
  }

  String? get _videoLang {
    if (_config?.videoLanguage != null && _config!.videoLanguage!.isNotEmpty) {
      return _config!.videoLanguage;
    }
    return widget.sizeType.videoLanguage;
  }

  @override
  Widget build(BuildContext context) {
    final t = AppLocalizations.of(context);
    final st = widget.sizeType;
    final desc = _description;
    final vid = _videoUrl;
    final vidLang = _videoLang;

    return Scaffold(
      backgroundColor: const Color(0xFF121212),
      appBar: AppBar(
        backgroundColor: const Color(0xFF1E1E1E),
        title: Text(t.tr(st.nameKey),
            style: const TextStyle(color: Colors.white)),
        iconTheme: const IconThemeData(color: Color(0xFFf47D39)),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            if (desc.isNotEmpty) ...[
              Text(t.tr('measure_description'),
                  style: const TextStyle(
                      color: Color(0xFFf47D39),
                      fontSize: 14,
                      fontWeight: FontWeight.w600)),
              const SizedBox(height: 8),
              Text(desc,
                  style: TextStyle(color: Colors.grey[300], fontSize: 15)),
              const SizedBox(height: 20),
            ],
            if (vid != null && vid.isNotEmpty) ...[
              Text(t.tr('video_guide'),
                  style: const TextStyle(
                      color: Color(0xFFf47D39),
                      fontSize: 14,
                      fontWeight: FontWeight.w600)),
              const SizedBox(height: 8),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  onPressed: () => _openVideo(vid),
                  icon: const Icon(Icons.play_circle_fill),
                  label: Text(t.tr('watch_video')),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFFf47D39),
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 14),
                    shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12)),
                  ),
                ),
              ),
              if (vidLang != null)
                Padding(
                  padding: const EdgeInsets.only(top: 4),
                  child: Text(
                    'Language: ${vidLang.toUpperCase()}',
                    style: TextStyle(color: Colors.grey[500], fontSize: 12),
                  ),
                ),
              const SizedBox(height: 20),
            ],
            Row(
              children: [
                Icon(Icons.straighten, color: Colors.grey[400], size: 20),
                const SizedBox(width: 8),
                Text(t.tr('chart'),
                    style: const TextStyle(
                        color: Color(0xFFf47D39),
                        fontSize: 14,
                        fontWeight: FontWeight.w600)),
                const Spacer(),
                if (st.hasCm && st.hasInch)
                  SegmentedButton<bool>(
                    segments: [
                      ButtonSegment(value: false, label: Text(t.tr('cm'))),
                      ButtonSegment(value: true, label: Text(t.tr('inch'))),
                    ],
                    selected: {_useInch},
                    onSelectionChanged: (v) =>
                        setState(() => _useInch = v.first),
                    style: SegmentedButton.styleFrom(
                      selectedBackgroundColor: const Color(0xFFf47D39),
                      selectedForegroundColor: Colors.white,
                    ),
                  ),
              ],
            ),
            const SizedBox(height: 12),
            Card(
              color: const Color(0xFF1E1E1E),
              shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(12)),
              child: Padding(
                padding: const EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    _conversionRow('XS', _useInch ? '28-30' : '71-76',
                        _useInch ? '30-32' : '76-81'),
                    const Divider(color: Color(0xFF333333)),
                    _conversionRow('S', _useInch ? '32-34' : '81-86',
                        _useInch ? '34-36' : '86-91'),
                    const Divider(color: Color(0xFF333333)),
                    _conversionRow('M', _useInch ? '34-36' : '86-91',
                        _useInch ? '36-38' : '91-96'),
                    const Divider(color: Color(0xFF333333)),
                    _conversionRow('L', _useInch ? '36-38' : '91-96',
                        _useInch ? '38-40' : '96-101'),
                    const Divider(color: Color(0xFF333333)),
                    _conversionRow('XL', _useInch ? '38-40' : '96-101',
                        _useInch ? '40-42' : '101-106'),
                    const Divider(color: Color(0xFF333333)),
                    _conversionRow('XXL', _useInch ? '40-42' : '101-106',
                        _useInch ? '42-44' : '106-111'),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),
            Text(t.tr('save_size'),
                style: const TextStyle(
                    color: Color(0xFFf47D39),
                    fontSize: 14,
                    fontWeight: FontWeight.w600)),
            const SizedBox(height: 12),
            TextField(
              controller: _labelCtrl,
              style: const TextStyle(color: Colors.white),
              decoration: InputDecoration(
                hintText: t.tr('label_hint'),
                hintStyle: TextStyle(color: Colors.grey[500]),
                filled: true,
                fillColor: const Color(0xFF1E1E1E),
                border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                    borderSide: BorderSide.none),
              ),
            ),
            const SizedBox(height: 8),
            Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: _valueCtrl,
                    keyboardType:
                        const TextInputType.numberWithOptions(decimal: true),
                    style: const TextStyle(color: Colors.white),
                    decoration: InputDecoration(
                      hintText: t.tr('value_hint'),
                      hintStyle: TextStyle(color: Colors.grey[500]),
                      suffixText: _useInch ? t.tr('inch') : t.tr('cm'),
                      suffixStyle: const TextStyle(color: Color(0xFFf47D39)),
                      filled: true,
                      fillColor: const Color(0xFF1E1E1E),
                      border: OutlineInputBorder(
                          borderRadius: BorderRadius.circular(12),
                          borderSide: BorderSide.none),
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                ElevatedButton(
                  onPressed: _saveSize,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: const Color(0xFFf47D39),
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(
                        horizontal: 20, vertical: 16),
                    shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12)),
                  ),
                  child: Text(t.tr('save_size')),
                ),
              ],
            ),
            const SizedBox(height: 24),
            if (_savedSizes.isNotEmpty) ...[
              Text(t.tr('my_sizes'),
                  style: const TextStyle(
                      color: Color(0xFFf47D39),
                      fontSize: 14,
                      fontWeight: FontWeight.w600)),
              const SizedBox(height: 8),
              ..._savedSizes.map((s) => Card(
                    color: const Color(0xFF1E1E1E),
                    shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12)),
                    child: ListTile(
                      title: Text(s.label,
                          style: const TextStyle(color: Colors.white)),
                      subtitle: Text('${s.value} ${s.unit}',
                          style: TextStyle(color: Colors.grey[400])),
                      trailing: IconButton(
                        icon: const Icon(Icons.delete_outline,
                            color: Colors.redAccent),
                        onPressed: () => _deleteSaved(s.id!),
                      ),
                    ),
                  )),
            ],
          ],
        ),
      ),
    );
  }

  Widget _conversionRow(String label, String cm, String inch) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 4),
      child: Row(
        children: [
          SizedBox(
            width: 48,
            child: Text(label,
                style: const TextStyle(
                    color: Color(0xFFf47D39),
                    fontWeight: FontWeight.bold,
                    fontSize: 15)),
          ),
          Text(_useInch ? inch : cm,
              style: const TextStyle(color: Colors.white, fontSize: 15)),
          Text(_useInch ? ' in' : ' cm',
              style: TextStyle(color: Colors.grey[500], fontSize: 13)),
        ],
      ),
    );
  }
}
