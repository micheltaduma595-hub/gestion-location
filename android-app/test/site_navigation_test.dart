import 'package:flutter_test/flutter_test.dart';
import 'package:gestion_loyer_mobile/site_navigation.dart';

void main() {
  test('keeps secure site pages inside the app', () {
    expect(
      classifySiteNavigation(Uri.parse('https://$siteHost/services')),
      SiteNavigationAction.internal,
    );
  });

  test('opens the APK download outside the web view', () {
    expect(
      classifySiteNavigation(
        Uri.parse('https://$siteHost/downloads/gestion-loyer.apk'),
      ),
      SiteNavigationAction.apkDownload,
    );
  });

  test('opens external web, phone, and email links externally', () {
    expect(
      classifySiteNavigation(Uri.parse('https://example.com')),
      SiteNavigationAction.external,
    );
    expect(
      classifySiteNavigation(Uri.parse('tel:+243000000000')),
      SiteNavigationAction.external,
    );
    expect(
      classifySiteNavigation(Uri.parse('mailto:test@example.com')),
      SiteNavigationAction.external,
    );
  });

  test('blocks insecure and unsupported links', () {
    expect(
      classifySiteNavigation(Uri.parse('http://$siteHost/login')),
      SiteNavigationAction.blocked,
    );
    expect(
      classifySiteNavigation(Uri.parse('javascript:alert(1)')),
      SiteNavigationAction.blocked,
    );
  });
}
