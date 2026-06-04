import 'dart:typed_data';

class AppSettings {
  final int? id;
  final String logoMime;
  final Uint8List? logoBytes;
  final String? logoPath;
  final int primaryColor;
  final int accentColor;
  final int bgColor;
  final int surfaceColor;
  final String fontFamily;
  final String adminUser;
  final String adminPass;

  AppSettings({
    this.id,
    this.logoMime = 'image/png',
    this.logoBytes,
    this.logoPath,
    this.primaryColor = 0xFF1E1E1E,
    this.accentColor = 0xFFf47D39,
    this.bgColor = 0xFF121212,
    this.surfaceColor = 0xFF1E1E1E,
    this.fontFamily = 'System',
    this.adminUser = 'admin',
    this.adminPass = 'cipriani2024',
  });

  Map<String, dynamic> toMap() => {
        'id': id,
        'logo_mime': logoMime,
        'logo_data': logoBytes,
        'logo_path': logoPath,
        'primary_color': primaryColor,
        'accent_color': accentColor,
        'bg_color': bgColor,
        'surface_color': surfaceColor,
        'font_family': fontFamily,
        'admin_user': adminUser,
        'admin_pass': adminPass,
      };

  static AppSettings fromMap(Map<String, dynamic> m) => AppSettings(
        id: m['id'] as int? ?? 1,
        logoMime: m['logo_mime'] as String? ?? 'image/png',
        logoBytes: m['logo_data'] as Uint8List?,
        logoPath: m['logo_path'] as String?,
        primaryColor: m['primary_color'] as int? ?? 0xFF1E1E1E,
        accentColor: m['accent_color'] as int? ?? 0xFFf47D39,
        bgColor: m['bg_color'] as int? ?? 0xFF121212,
        surfaceColor: m['surface_color'] as int? ?? 0xFF1E1E1E,
        fontFamily: m['font_family'] as String? ?? 'System',
        adminUser: m['admin_user'] as String? ?? 'admin',
        adminPass: m['admin_pass'] as String? ?? 'cipriani2024',
      );

  AppSettings copyWith({
    String? logoMime,
    Uint8List? logoBytes,
    String? logoPath,
    int? primaryColor,
    int? accentColor,
    int? bgColor,
    int? surfaceColor,
    String? fontFamily,
    String? adminUser,
    String? adminPass,
  }) =>
      AppSettings(
        id: id,
        logoMime: logoMime ?? this.logoMime,
        logoBytes: logoBytes ?? this.logoBytes,
        logoPath: logoPath ?? this.logoPath,
        primaryColor: primaryColor ?? this.primaryColor,
        accentColor: accentColor ?? this.accentColor,
        bgColor: bgColor ?? this.bgColor,
        surfaceColor: surfaceColor ?? this.surfaceColor,
        fontFamily: fontFamily ?? this.fontFamily,
        adminUser: adminUser ?? this.adminUser,
        adminPass: adminPass ?? this.adminPass,
      );
}
