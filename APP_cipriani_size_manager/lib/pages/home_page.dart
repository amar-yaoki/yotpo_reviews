import 'package:flutter/material.dart';
import '../database/database_helper.dart';
import '../l10n/localization.dart';
import '../widgets/category_card.dart';
import 'category_page.dart';

class HomePage extends StatefulWidget {
  final VoidCallback onOpenAdmin;
  const HomePage({super.key, required this.onOpenAdmin});

  @override
  State<HomePage> createState() => _HomePageState();
}

class _HomePageState extends State<HomePage> {
  final _db = DatabaseHelper.instance;
  List? _categories;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    final cats = await _db.getCategories();
    setState(() => _categories = cats);
  }

  @override
  Widget build(BuildContext context) {
    final t = AppLocalizations.of(context);
    final accent = Theme.of(context).colorScheme.primary;
    return Scaffold(
      backgroundColor: Theme.of(context).scaffoldBackgroundColor,
      appBar: AppBar(
        title: Text(t.tr('app_title'),
            style: const TextStyle(color: Colors.white)),
        actions: [
          IconButton(
            icon: Icon(Icons.straighten, color: accent),
            onPressed: () =>
                Navigator.pushNamed(context, '/saved-sizes'),
            tooltip: t.tr('my_sizes'),
          ),
          IconButton(
            icon: Icon(Icons.settings, color: accent),
            onPressed: widget.onOpenAdmin,
            tooltip: 'Admin',
          ),
        ],
      ),
      body: _categories == null
          ? const Center(child: CircularProgressIndicator())
          : Padding(
              padding: const EdgeInsets.all(16),
              child: GridView.builder(
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 2,
                  crossAxisSpacing: 16,
                  mainAxisSpacing: 16,
                  childAspectRatio: 1,
                ),
                itemCount: _categories!.length,
                itemBuilder: (_, i) => CategoryCard(
                  category: _categories![i],
                  onTap: () => Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (_) =>
                          CategoryPage(category: _categories![i]),
                    ),
                  ),
                ),
              ),
            ),
    );
  }
}
