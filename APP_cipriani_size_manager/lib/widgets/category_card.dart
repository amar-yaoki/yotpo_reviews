import 'package:flutter/material.dart';
import '../models/category.dart';
import '../l10n/localization.dart';

class CategoryCard extends StatelessWidget {
  final Category category;
  final VoidCallback onTap;

  const CategoryCard({super.key, required this.category, required this.onTap});

  @override
  Widget build(BuildContext context) {
    final t = AppLocalizations.of(context);
    return Card(
      elevation: 2,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      child: InkWell(
        borderRadius: BorderRadius.circular(16),
        onTap: onTap,
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(
              _iconFor(category.icon),
              size: 48,
              color: const Color(0xFFf47D39),
            ),
            const SizedBox(height: 12),
            Text(
              t.tr(category.nameKey),
              style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w600),
              textAlign: TextAlign.center,
            ),
          ],
        ),
      ),
    );
  }

  IconData _iconFor(String icon) {
    switch (icon) {
      case 'checkroom':
        return Icons.checkroom;
      case 'footwear':
        return Icons.directions_walk;
      default:
        return Icons.watch;
    }
  }
}
