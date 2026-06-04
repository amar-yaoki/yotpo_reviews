import 'package:flutter/material.dart';
import '../database/database_helper.dart';
import '../models/category.dart';
import '../l10n/localization.dart';
import 'size_guide_page.dart';

class CategoryPage extends StatefulWidget {
  final Category category;
  const CategoryPage({super.key, required this.category});

  @override
  State<CategoryPage> createState() => _CategoryPageState();
}

class _CategoryPageState extends State<CategoryPage> {
  final _db = DatabaseHelper.instance;
  List? _sizeTypes;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    final st = await _db.getSizeTypes(widget.category.id!);
    setState(() => _sizeTypes = st);
  }

  @override
  Widget build(BuildContext context) {
    final t = AppLocalizations.of(context);
    return Scaffold(
      backgroundColor: const Color(0xFF121212),
      appBar: AppBar(
        backgroundColor: const Color(0xFF1E1E1E),
        title: Text(t.tr(widget.category.nameKey),
            style: const TextStyle(color: Colors.white)),
        iconTheme: const IconThemeData(color: Color(0xFFf47D39)),
      ),
      body: _sizeTypes == null
          ? const Center(child: CircularProgressIndicator())
          : ListView.separated(
              padding: const EdgeInsets.all(16),
              itemCount: _sizeTypes!.length,
              separatorBuilder: (_, __) => const SizedBox(height: 8),
              itemBuilder: (_, i) {
                final st = _sizeTypes![i];
                return Card(
                  color: const Color(0xFF1E1E1E),
                  shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12)),
                  child: ListTile(
                    leading: const Icon(Icons.straighten,
                        color: Color(0xFFf47D39)),
                    title: Text(t.tr(st.nameKey),
                        style: const TextStyle(
                            color: Colors.white,
                            fontWeight: FontWeight.w600)),
                    subtitle: Text(
                      t.tr(st.descriptionKey ?? ''),
                      style: TextStyle(color: Colors.grey[400], fontSize: 13),
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                    ),
                    trailing: const Icon(Icons.chevron_right,
                        color: Color(0xFFf47D39)),
                    onTap: () => Navigator.push(
                      context,
                      MaterialPageRoute(
                          builder: (_) =>
                              SizeGuidePage(sizeType: st)),
                    ),
                  ),
                );
              },
            ),
    );
  }
}
