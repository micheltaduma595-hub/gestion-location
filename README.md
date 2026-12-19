<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Configuration des e-mails

Le formulaire de contact enregistre les messages dans la base de données et envoie une notification à l’adresse `MAIL_CONTACT_ADDRESS`. L’application utilise le système mail de Laravel ; il n’est pas nécessaire de copier les fichiers PHPMailer.

Pour utiliser Gmail, configurez les variables suivantes dans votre fichier `.env` (ne publiez jamais ce fichier) :

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-adresse@gmail.com
MAIL_PASSWORD="votre-mot-de-passe-d-application"
MAIL_FROM_ADDRESS=votre-adresse@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
MAIL_CONTACT_ADDRESS=adresse-qui-recoit-les-messages@gmail.com
```

`MAIL_PASSWORD` doit être un mot de passe d’application Google, généré après activation de la validation en deux étapes, et non le mot de passe habituel du compte. L’adresse `MAIL_FROM_ADDRESS` doit correspondre au compte Gmail authentifié. Après modification du `.env`, exécutez `php artisan config:clear`. En local, le réglage `MAIL_MAILER=log` écrit les e-mails dans `storage/logs/laravel.log` au lieu de les envoyer.

## Déploiement de démonstration gratuit sur Render

Le dépôt contient un Blueprint Render (`render.yaml`) et un Dockerfile pour déployer l’application avec PostgreSQL.

1. Dans Render, choisissez **New + > Blueprint**, puis connectez le dépôt `micheltaduma595-hub/gestion-location` et la branche `main`.
2. Vérifiez que le service web et PostgreSQL utilisent le plan **Free** avant de créer les ressources.
3. Renseignez les valeurs demandées dans Render pour `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_CONTACT_ADDRESS`, `RENDER_ADMIN_NAME`, `RENDER_ADMIN_EMAIL` et `RENDER_ADMIN_PASSWORD`. Ne mettez jamais ces valeurs dans Git ou dans le chat. Le mot de passe administrateur doit contenir au moins 12 caractères.
4. Lancez le déploiement. Render génère `APP_KEY`, relie PostgreSQL, exécute les migrations et crée le compte administrateur initial.

Cette configuration est destinée à une démonstration : le service gratuit s’endort après 15 minutes d’inactivité, les fichiers téléversés peuvent être perdus au redémarrage, et la base PostgreSQL gratuite expire après 30 jours. Les données existantes ne sont pas importées.

## Assistant locatif

L’assistant public répond aux questions générales sur la recherche et la gestion locative. Il ne consulte pas les données des locataires, les paiements ou la disponibilité des maisons. Il envoie la question saisie à l’API OpenAI ; ne partagez donc pas de données personnelles ou bancaires.

Pour l’activer, créez une clé API OpenAI et ajoutez `OPENAI_API_KEY` dans les variables d’environnement de Render. Vous pouvez aussi définir `OPENAI_MODEL` (par défaut `gpt-4o-mini`). Ne placez jamais la clé dans Git ou dans le navigateur. Les appels sont limités à cinq par minute et par adresse IP ; l’utilisation de l’API peut entraîner des frais selon le compte OpenAI.

Cet assistant n’empêche pas Render Free d’endormir le service après 15 minutes sans trafic. Pour que le site reste disponible sans délai de réveil, il faut utiliser un service Render payant qui ne s’endort pas.
