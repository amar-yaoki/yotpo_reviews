class Category {
  final int? id;
  final String nameKey;
  final String icon;
  final int sortOrder;

  Category({
    this.id,
    required this.nameKey,
    required this.icon,
    this.sortOrder = 0,
  });

  Map<String, dynamic> toMap() => {
        'id': id,
        'name_key': nameKey,
        'icon': icon,
        'sort_order': sortOrder,
      };

  static Category fromMap(Map<String, dynamic> m) => Category(
        id: m['id'] as int?,
        nameKey: m['name_key'] as String,
        icon: m['icon'] as String,
        sortOrder: m['sort_order'] as int? ?? 0,
      );
}
