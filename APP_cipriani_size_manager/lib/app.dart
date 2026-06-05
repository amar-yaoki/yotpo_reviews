import 'package:flutter/material.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'package:google_fonts/google_fonts.dart';
import 'l10n/localization.dart';
import 'providers/theme_provider.dart';
import 'database/database_helper.dart';
import 'pages/home_page.dart';
import 'pages/admin_page.dart';
import 'pages/saved_sizes_page.dart';

class SizeManagerApp extends StatefulWidget {
  const SizeManagerApp({super.key});

  @override
  State<SizeManagerApp> createState() => _SizeManagerAppState();
}

class _SizeManagerAppState extends State<SizeManagerApp> {
  final _theme = ThemeProvider();
  final _navigatorKey = GlobalKey<NavigatorState>();
  bool _ready = false;

  @override
  void initState() {
    super.initState();
    _init();
  }

  Future<void> _init() async {
    final settings = await DatabaseHelper.instance.getSettings();
    _theme.update(settings);
    setState(() => _ready = true);
  }

  @override
  Widget build(BuildContext context) {
    if (!_ready) {
      return MaterialApp(
        debugShowCheckedModeBanner: false,
        theme: ThemeData(
          brightness: Brightness.dark,
          scaffoldBackgroundColor: const Color(0xFF121212),
          colorSchemeSeed: const Color(0xFFf47D39),
        ),
        home: const Scaffold(
          body: Center(child: CircularProgressIndicator()),
        ),
      );
    }

    final textTheme = _theme.settings.fontFamily == 'System'
        ? null
        : _googleTextTheme();

    return MaterialApp(
      title: 'Cipriani Size Guide',
      debugShowCheckedModeBanner: false,
      navigatorKey: _navigatorKey,
      theme: ThemeData(
        brightness: Brightness.dark,
        scaffoldBackgroundColor: _theme.bg,
        colorScheme: ColorScheme.dark(
          primary: _theme.accent,
          secondary: _theme.accent,
          surface: _theme.surface,
        ),
        appBarTheme: AppBarTheme(
          backgroundColor: _theme.surface,
          foregroundColor: Colors.white,
          iconTheme: IconThemeData(color: _theme.accent),
        ),
        cardTheme: CardThemeData(
          color: _theme.surface,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
        ),
        dividerColor: const Color(0xFF333333),
        useMaterial3: true,
        textTheme: textTheme,
      ),
      localizationsDelegates: const [
        AppLocalizations.delegate,
        GlobalMaterialLocalizations.delegate,
        GlobalWidgetsLocalizations.delegate,
        GlobalCupertinoLocalizations.delegate,
      ],
      supportedLocales: const [
        Locale('it'),
        Locale('en'),
        Locale('fr'),
        Locale('es'),
        Locale('de'),
      ],
      locale: const Locale('it'),
      home: HomePage(onOpenAdmin: () {
        _navigatorKey.currentState?.push(
          MaterialPageRoute(
            builder: (_) => AdminPage(
              themeProvider: _theme,
            ),
          ),
        );
      }),
      routes: {
        '/saved-sizes': (_) => const SavedSizesPage(),
      },
    );
  }

  TextTheme? _googleTextTheme() {
    switch (_theme.settings.fontFamily) {
      case 'PlayfairDisplay':
        return GoogleFonts.playfairDisplayTextTheme();
      case 'Montserrat':
        return GoogleFonts.montserratTextTheme();
      case 'Lora':
        return GoogleFonts.loraTextTheme();
      case 'Roboto':
        return GoogleFonts.robotoTextTheme();
      default:
        return null;
    }
  }
}
