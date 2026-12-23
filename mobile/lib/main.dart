import 'package:flutter/material.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'config.dart';
import 'l10n/l10n.dart';
import 'services/api.dart';
import 'screens/login_screen.dart';
import 'screens/home_screen.dart';
import 'theme.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await AppLanguage.instance.load();
  await Config.load(); // server address saved in the app, if any
  await Api.loadToken(); // a signed-in guest goes straight to the app
  runApp(const SmartStayApp());
}

class SmartStayApp extends StatelessWidget {
  const SmartStayApp({super.key});

  @override
  Widget build(BuildContext context) {
    // Changing the language rebuilds the app in place: screens keep their
    // state, texts switch, and Arabic/Persian flip to right-to-left.
    return ValueListenableBuilder<String>(
      valueListenable: AppLanguage.instance,
      builder: (context, lang, _) => MaterialApp(
        title: 'Smart Stay',
        debugShowCheckedModeBanner: false,
        locale: Locale(lang),
        supportedLocales: [for (final code in kLanguages) Locale(code)],
        localizationsDelegates: const [
          GlobalMaterialLocalizations.delegate,
          GlobalWidgetsLocalizations.delegate,
          GlobalCupertinoLocalizations.delegate,
        ],
        theme: buildTheme(lang),
        home: Api.isLoggedIn ? const HomeScreen() : const LoginScreen(),
      ),
    );
  }
}
