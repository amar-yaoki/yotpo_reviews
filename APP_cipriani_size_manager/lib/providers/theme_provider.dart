import 'package:flutter/material.dart';
import '../models/app_settings.dart';

class ThemeProvider extends ChangeNotifier {
  AppSettings _settings = AppSettings();

  AppSettings get settings => _settings;
  Color get primary => Color(_settings.primaryColor);
  Color get accent => Color(_settings.accentColor);
  Color get bg => Color(_settings.bgColor);
  Color get surface => Color(_settings.surfaceColor);

  void update(AppSettings s) {
    _settings = s;
    notifyListeners();
  }

  ThemeData get theme => ThemeData(
        brightness: Brightness.dark,
        scaffoldBackgroundColor: bg,
        colorScheme: ColorScheme.dark(
          primary: accent,
          secondary: accent,
          surface: surface,
        ),
        appBarTheme: AppBarTheme(
          backgroundColor: surface,
          foregroundColor: Colors.white,
          iconTheme: IconThemeData(color: accent),
        ),
        cardTheme: CardThemeData(
          color: surface,
          shape:
              RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
        ),
        dividerColor: const Color(0xFF333333),
        useMaterial3: true,
      );
}
