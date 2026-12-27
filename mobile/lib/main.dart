import 'package:flutter/material.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'config.dart';
import 'l10n/l10n.dart';
import 'l10n/web_dict.dart';
import 'services/api.dart';
import 'services/hotel.dart';
import 'screens/shell_screen.dart';
import 'theme.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  await AppLanguage.instance.load();
  await Config.load(); // server address saved in the app, if any
  await Api.loadToken(); // a signed-in guest stays signed in
  runApp(const SmartStayApp());

  // Texts and hotel details come from the website, in the chosen language.
  refreshServerData(AppLanguage.instance.value);
  AppLanguage.instance.addListener(() => refreshServerData(AppLanguage.instance.value));
}

class SmartStayApp extends StatelessWidget {
  const SmartStayApp({super.key});

  @override
  Widget build(BuildContext context) {
    // Changing the language rebuilds the app in place: screens keep their
    // state, texts switch, and Arabic/Persian flip to right-to-left.
    return ListenableBuilder(
      listenable: AppLanguage.instance,
      builder: (context, _) {
        final lang = AppLanguage.instance.value;
        return MaterialApp(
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
          // Website texts (shared dictionary) refresh every screen when they arrive.
          builder: (context, child) => WebDictScope(child: child!),
          // Visitors can browse like on the website; signing in is asked for when needed.
          home: const ShellScreen(),
        );
      },
    );
  }
}
