import 'package:flutter/services.dart';
import 'package:material_ui/material_ui.dart';
import 'package:url_launcher/url_launcher.dart';
import 'package:webview_flutter/webview_flutter.dart';

import 'site_navigation.dart';

const _siteUrl = 'https://gestion-location-th4b.onrender.com';
const _brandBlue = Color(0xFF0B1C3C);

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  runApp(const GestionLoyerApp());
}

class GestionLoyerApp extends StatelessWidget {
  const GestionLoyerApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Gestion Loyer',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: _brandBlue),
        useMaterial3: true,
      ),
      home: const SiteScreen(),
    );
  }
}

class SiteScreen extends StatefulWidget {
  const SiteScreen({super.key});

  @override
  State<SiteScreen> createState() => _SiteScreenState();
}

class _SiteScreenState extends State<SiteScreen> {
  late final WebViewController _controller;
  int _progress = 0;
  bool _canGoBack = false;
  String? _loadError;

  @override
  void initState() {
    super.initState();
    SystemChrome.setSystemUIOverlayStyle(
      const SystemUiOverlayStyle(
        statusBarColor: _brandBlue,
        statusBarIconBrightness: Brightness.light,
        systemNavigationBarColor: _brandBlue,
        systemNavigationBarIconBrightness: Brightness.light,
      ),
    );

    _controller = WebViewController()
      ..setJavaScriptMode(JavaScriptMode.unrestricted)
      ..setBackgroundColor(_brandBlue)
      ..setNavigationDelegate(
        NavigationDelegate(
          onProgress: (progress) {
            if (mounted) {
              setState(() => _progress = progress);
            }
          },
          onPageStarted: (_) {
            if (mounted) {
              setState(() {
                _loadError = null;
                _progress = 0;
              });
            }
          },
          onPageFinished: (_) {
            if (mounted) {
              setState(() => _progress = 100);
            }
            _refreshBackNavigation();
          },
          onWebResourceError: (error) {
            if (error.isForMainFrame == true && mounted) {
              debugPrint(
                'WebView error ${error.errorCode}: ${error.description}',
              );
              setState(() {
                _loadError = 'Impossible de charger le site. Vérifiez votre connexion Internet.';
              });
            }
          },
          onNavigationRequest: _handleNavigationRequest,
        ),
      )
      ..loadRequest(Uri.parse(_siteUrl));
  }

  Future<NavigationDecision> _handleNavigationRequest(
    NavigationRequest request,
  ) async {
    final uri = Uri.tryParse(request.url);
    if (uri == null) {
      return NavigationDecision.prevent;
    }

    switch (classifySiteNavigation(uri)) {
      case SiteNavigationAction.internal:
        return NavigationDecision.navigate;
      case SiteNavigationAction.apkDownload:
        await _openExternalUri(uri);
        return NavigationDecision.prevent;
      case SiteNavigationAction.external:
        await _openExternalUri(uri);
        return NavigationDecision.prevent;
      case SiteNavigationAction.blocked:
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(
            const SnackBar(content: Text('Ce lien non sécurisé a été bloqué.')),
          );
        }
        return NavigationDecision.prevent;
    }
  }

  Future<void> _openExternalUri(Uri uri) async {
    final opened = await launchUrl(uri, mode: LaunchMode.externalApplication);

    if (!opened && mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Impossible d’ouvrir ce lien.')),
      );
    }
  }

  Future<void> _refreshBackNavigation() async {
    final canGoBack = await _controller.canGoBack();
    if (mounted && canGoBack != _canGoBack) {
      setState(() => _canGoBack = canGoBack);
    }
  }

  Future<void> _handleBack() async {
    if (await _controller.canGoBack()) {
      await _controller.goBack();
      await _refreshBackNavigation();
    }
  }

  Future<void> _retry() async {
    setState(() {
      _loadError = null;
      _progress = 0;
    });
    await _controller.loadRequest(Uri.parse(_siteUrl));
  }

  @override
  Widget build(BuildContext context) {
    return PopScope<void>(
      canPop: !_canGoBack,
      onPopInvokedWithResult: (didPop, _) {
        if (!didPop) {
          _handleBack();
        }
      },
      child: Scaffold(
        backgroundColor: _brandBlue,
        body: SafeArea(
          child: _loadError == null
              ? Stack(
                  children: [
                    WebViewWidget(controller: _controller),
                    if (_progress < 100)
                      Align(
                        alignment: Alignment.topCenter,
                        child: LinearProgressIndicator(
                          value: _progress == 0 ? null : _progress / 100,
                          color: const Color(0xFF08C9E8),
                          backgroundColor: Colors.white24,
                        ),
                      ),
                  ],
                )
              : _buildErrorScreen(),
        ),
      ),
    );
  }

  Widget _buildErrorScreen() {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            const Icon(Icons.wifi_off, size: 52, color: Colors.white70),
            const SizedBox(height: 16),
            Text(
              _loadError!,
              textAlign: TextAlign.center,
              style: const TextStyle(color: Colors.white, fontSize: 16),
            ),
            const SizedBox(height: 20),
            FilledButton.icon(
              onPressed: _retry,
              icon: const Icon(Icons.refresh),
              label: const Text('Réessayer'),
            ),
          ],
        ),
      ),
    );
  }
}
