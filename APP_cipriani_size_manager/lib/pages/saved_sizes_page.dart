import 'package:flutter/material.dart';
import '../database/database_helper.dart';
import '../models/size_type.dart';
import '../l10n/localization.dart';

class SavedSizesPage extends StatefulWidget {
  const SavedSizesPage({super.key});

  @override
  State<SavedSizesPage> createState() => _SavedSizesPageState();
}

class _SavedSizesPageState extends State<SavedSizesPage> {
  final _db = DatabaseHelper.instance;
  List? _saved;
  Map<int, SizeType> _typeCache = {};

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    final saved = await _db.getAllSavedSizes();
    final types = <int, SizeType>{};
    for (final s in saved) {
      if (!types.containsKey(s.sizeTypeId)) {
        final t = await _db.getSizeType(s.sizeTypeId);
        if (t != null) types[s.sizeTypeId] = t;
      }
    }
    setState(() {
      _saved = saved;
      _typeCache = types;
    });
  }

  Future<void> _delete(int id) async {
    await _db.deleteSavedSize(id);
    await _load();
  }

  @override
  Widget build(BuildContext context) {
    final t = AppLocalizations.of(context);
    return Scaffold(
      backgroundColor: const Color(0xFF121212),
      appBar: AppBar(
        backgroundColor: const Color(0xFF1E1E1E),
        title: Text(t.tr('my_sizes'),
            style: const TextStyle(color: Colors.white)),
        iconTheme: const IconThemeData(color: Color(0xFFf47D39)),
      ),
      body: _saved == null
          ? const Center(child: CircularProgressIndicator())
          : _saved!.isEmpty
              ? Center(
                  child: Text(
                    'Nessuna taglia salvata',
                    style: TextStyle(color: Colors.grey[500], fontSize: 16),
                  ),
                )
              : ListView.builder(
                  padding: const EdgeInsets.all(16),
                  itemCount: _saved!.length,
                  itemBuilder: (_, i) {
                    final s = _saved![i];
                    final type = _typeCache[s.sizeTypeId];
                    return Card(
                      color: const Color(0xFF1E1E1E),
                      shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(12)),
                      child: ListTile(
                        leading: const Icon(Icons.straighten,
                            color: Color(0xFFf47D39)),
                        title: Text(s.label,
                            style: const TextStyle(color: Colors.white)),
                        subtitle: Text(
                          '${s.value} ${s.unit} — ${type != null ? t.tr(type.nameKey) : ''}',
                          style: TextStyle(color: Colors.grey[400]),
                        ),
                        trailing: IconButton(
                          icon: const Icon(Icons.delete_outline,
                              color: Colors.redAccent),
                          onPressed: () => _delete(s.id!),
                        ),
                      ),
                    );
                  },
                ),
    );
  }
}
