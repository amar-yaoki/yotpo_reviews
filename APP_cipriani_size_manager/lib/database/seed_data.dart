import 'package:sqflite/sqflite.dart';

class SeedData {
  static Future<void> populate(Database db) async {
    /* ===== Categories ===== */
    await db.insert('categories', {
      'name_key': 'cat_accessories',
      'icon': 'watch',
      'sort_order': 1,
    });
    await db.insert('categories', {
      'name_key': 'cat_clothing',
      'icon': 'checkroom',
      'sort_order': 2,
    });
    await db.insert('categories', {
      'name_key': 'cat_shoes',
      'icon': 'footwear',
      'sort_order': 3,
    });

    /* ===== Accessori ===== */
    await db.insert('size_types', {
      'category_id': 1,
      'name_key': 'size_belt',
      'description_key': 'desc_belt',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 1,
    });
    await db.insert('size_types', {
      'category_id': 1,
      'name_key': 'size_wrist',
      'description_key': 'desc_wrist',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 2,
    });
    await db.insert('size_types', {
      'category_id': 1,
      'name_key': 'size_ring',
      'description_key': 'desc_ring',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 3,
    });
    await db.insert('size_types', {
      'category_id': 1,
      'name_key': 'size_necklace',
      'description_key': 'desc_necklace',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 4,
    });
    await db.insert('size_types', {
      'category_id': 1,
      'name_key': 'size_hat',
      'description_key': 'desc_hat',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 5,
    });

    /* ===== Abbigliamento ===== */
    await db.insert('size_types', {
      'category_id': 2,
      'name_key': 'size_pants',
      'description_key': 'desc_pants',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 1,
    });
    await db.insert('size_types', {
      'category_id': 2,
      'name_key': 'size_shirt',
      'description_key': 'desc_shirt',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 2,
    });
    await db.insert('size_types', {
      'category_id': 2,
      'name_key': 'size_tshirt',
      'description_key': 'desc_tshirt',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 3,
    });
    await db.insert('size_types', {
      'category_id': 2,
      'name_key': 'size_suit',
      'description_key': 'desc_suit',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 4,
    });

    /* ===== Scarpe ===== */
    await db.insert('size_types', {
      'category_id': 3,
      'name_key': 'size_shoe',
      'description_key': 'desc_shoe',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 1,
    });
    await db.insert('size_types', {
      'category_id': 3,
      'name_key': 'size_custom_shoe',
      'description_key': 'desc_custom_shoe',
      'video_url': null,
      'video_language': null,
      'has_cm': 1,
      'has_inch': 1,
      'sort_order': 2,
    });
  }
}
