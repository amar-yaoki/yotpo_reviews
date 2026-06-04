import 'package:sqflite/sqflite.dart';
import 'package:path/path.dart';
import '../models/category.dart';
import '../models/size_type.dart';
import '../models/saved_size.dart';
import '../models/admin_config.dart';
import '../models/app_settings.dart';
import 'seed_data.dart';

class DatabaseHelper {
  static Database? _db;
  static final DatabaseHelper instance = DatabaseHelper._();

  DatabaseHelper._();

  Future<Database> get database async {
    if (_db != null) return _db!;
    _db = await _init();
    return _db!;
  }

  Future<Database> _init() async {
    final dbPath = await getDatabasesPath();
    final path = join(dbPath, 'cipriani_sizes.db');

    return await openDatabase(
      path,
      version: 3,
      onCreate: _onCreate,
      onUpgrade: _onUpgrade,
    );
  }

  Future<void> _onCreate(Database db, int version) async {
    await db.execute('''
      CREATE TABLE categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name_key TEXT NOT NULL,
        icon TEXT NOT NULL,
        sort_order INTEGER DEFAULT 0
      )
    ''');
    await db.execute('''
      CREATE TABLE size_types (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        category_id INTEGER NOT NULL,
        name_key TEXT NOT NULL,
        description_key TEXT,
        video_url TEXT,
        video_language TEXT,
        has_cm INTEGER DEFAULT 1,
        has_inch INTEGER DEFAULT 1,
        sort_order INTEGER DEFAULT 0,
        FOREIGN KEY (category_id) REFERENCES categories(id)
      )
    ''');
    await db.execute('''
      CREATE TABLE saved_sizes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        size_type_id INTEGER NOT NULL,
        label TEXT NOT NULL,
        value TEXT NOT NULL,
        unit TEXT DEFAULT 'cm',
        created_at TEXT NOT NULL,
        FOREIGN KEY (size_type_id) REFERENCES size_types(id)
      )
    ''');
    await db.execute('''
      CREATE TABLE admin_config (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        size_type_id INTEGER NOT NULL,
        language TEXT NOT NULL,
        description TEXT,
        video_url TEXT,
        video_language TEXT,
        UNIQUE(size_type_id, language),
        FOREIGN KEY (size_type_id) REFERENCES size_types(id)
      )
    ''');
    await db.execute('''
      CREATE TABLE app_settings (
        id INTEGER PRIMARY KEY DEFAULT 1,
        logo_mime TEXT DEFAULT 'image/png',
        logo_data BLOB,
        logo_path TEXT,
        primary_color INTEGER DEFAULT 0xFF1E1E1E,
        accent_color INTEGER DEFAULT 0xFFf47D39,
        bg_color INTEGER DEFAULT 0xFF121212,
        surface_color INTEGER DEFAULT 0xFF1E1E1E,
        font_family TEXT DEFAULT 'System',
        admin_user TEXT DEFAULT 'admin',
        admin_pass TEXT DEFAULT 'cipriani2024'
      )
    ''');
    await db.insert('app_settings', AppSettings().toMap()..remove('id'));
    await SeedData.populate(db);
  }

  Future<void> _onUpgrade(Database db, int oldV, int newV) async {
    if (oldV < 2) {
      await db.execute('''
        CREATE TABLE IF NOT EXISTS admin_config (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          size_type_id INTEGER NOT NULL,
          language TEXT NOT NULL,
          description TEXT,
          video_url TEXT,
          video_language TEXT,
          UNIQUE(size_type_id, language),
          FOREIGN KEY (size_type_id) REFERENCES size_types(id)
        )
      ''');
    }
    if (oldV < 3) {
      await db.execute('''
        CREATE TABLE IF NOT EXISTS app_settings (
          id INTEGER PRIMARY KEY DEFAULT 1,
          logo_mime TEXT DEFAULT 'image/png',
          logo_data BLOB,
          logo_path TEXT,
          primary_color INTEGER DEFAULT 0xFF1E1E1E,
          accent_color INTEGER DEFAULT 0xFFf47D39,
          bg_color INTEGER DEFAULT 0xFF121212,
          surface_color INTEGER DEFAULT 0xFF1E1E1E,
          font_family TEXT DEFAULT 'System',
          admin_user TEXT DEFAULT 'admin',
          admin_pass TEXT DEFAULT 'cipriani2024'
        )
      ''');
      await db.insert('app_settings', AppSettings().toMap()..remove('id'));
    }
  }

  /* ===== Categories ===== */
  Future<List<Category>> getCategories() async {
    final db = await database;
    final rows = await db.query('categories', orderBy: 'sort_order');
    return rows.map((r) => Category.fromMap(r)).toList();
  }

  /* ===== Size Types ===== */
  Future<List<SizeType>> getSizeTypes(int categoryId) async {
    final db = await database;
    final rows = await db.query('size_types',
        where: 'category_id = ?',
        whereArgs: [categoryId],
        orderBy: 'sort_order');
    return rows.map((r) => SizeType.fromMap(r)).toList();
  }

  Future<SizeType?> getSizeType(int id) async {
    final db = await database;
    final rows = await db.query('size_types', where: 'id = ?', whereArgs: [id]);
    if (rows.isEmpty) return null;
    return SizeType.fromMap(rows.first);
  }

  Future<List<SizeType>> getAllSizeTypes() async {
    final db = await database;
    final rows = await db.query('size_types', orderBy: 'sort_order');
    return rows.map((r) => SizeType.fromMap(r)).toList();
  }

  /* ===== Admin Config ===== */
  Future<AdminConfig?> getConfig(int sizeTypeId, String lang) async {
    final db = await database;
    final rows = await db.query('admin_config',
        where: 'size_type_id = ? AND language = ?',
        whereArgs: [sizeTypeId, lang]);
    if (rows.isEmpty) return null;
    return AdminConfig.fromMap(rows.first);
  }

  Future<void> saveConfig(AdminConfig c) async {
    final db = await database;
    final existing = await getConfig(c.sizeTypeId, c.language);
    if (existing != null) {
      await db.update('admin_config', c.toMap(),
          where: 'id = ?', whereArgs: [existing.id]);
    } else {
      await db.insert('admin_config', c.toMap());
    }
  }

  /* ===== App Settings ===== */
  Future<AppSettings> getSettings() async {
    final db = await database;
    final rows = await db.query('app_settings', where: 'id = 1');
    if (rows.isEmpty) return AppSettings();
    return AppSettings.fromMap(rows.first);
  }

  Future<void> saveSettings(AppSettings s) async {
    final db = await database;
    await db.update('app_settings', s.toMap(), where: 'id = 1');
  }

  /* ===== Saved Sizes ===== */
  Future<List<SavedSize>> getSavedSizes(int sizeTypeId) async {
    final db = await database;
    final rows = await db.query('saved_sizes',
        where: 'size_type_id = ?',
        whereArgs: [sizeTypeId],
        orderBy: 'created_at DESC');
    return rows.map((r) => SavedSize.fromMap(r)).toList();
  }

  Future<int> saveSize(SavedSize s) async {
    final db = await database;
    final existing = await getSavedSizes(s.sizeTypeId);
    if (existing.length >= 2) {
      await db.delete('saved_sizes',
          where: 'id = ?', whereArgs: [existing.last.id]);
    }
    return await db.insert('saved_sizes', s.toMap());
  }

  Future<int> deleteSavedSize(int id) async {
    final db = await database;
    return await db.delete('saved_sizes', where: 'id = ?', whereArgs: [id]);
  }

  Future<List<SavedSize>> getAllSavedSizes() async {
    final db = await database;
    final rows = await db.query('saved_sizes', orderBy: 'created_at DESC');
    return rows.map((r) => SavedSize.fromMap(r)).toList();
  }
}
