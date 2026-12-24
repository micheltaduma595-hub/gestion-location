const siteHost = 'gestion-location-th4b.onrender.com';

enum SiteNavigationAction { internal, apkDownload, external, blocked }

SiteNavigationAction classifySiteNavigation(Uri uri) {
  if (uri.scheme == 'https' && uri.host == siteHost) {
    return uri.path.toLowerCase().endsWith('.apk')
        ? SiteNavigationAction.apkDownload
        : SiteNavigationAction.internal;
  }

  if (uri.scheme == 'https' || uri.scheme == 'mailto' || uri.scheme == 'tel') {
    return SiteNavigationAction.external;
  }

  return SiteNavigationAction.blocked;
}
