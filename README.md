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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## Génération des bulletins, livrets et tableaux d’honneur

Les bulletins et les livrets sont traités dans la queue database pour éviter de garder la requête web ouverte pendant tout le calcul. En production, définir `QUEUE_CONNECTION=database` et `DB_QUEUE_RETRY_AFTER=1860`.

Les tableaux d’honneur sont générés directement dans la requête web, sans worker ni tâche cron. Le nombre d’élèves éligibles (moyenne minimale de 12/20) est calculé avant l’envoi; seuls ces élèves sont rendus en A4 portrait, deux certificats par page.

En local, `composer run dev` démarre le serveur Laravel sur le port 8000, le worker des documents et Vite sur le port 5173. Ces ports sont distincts de ceux de PERSEVERANCE (8100 et 5174), ce qui permet d’exécuter les deux applications en même temps. Utilisez soit `composer run dev`, soit les processus séparés, sans lancer deux serveurs Vite pour la même application. Pail n’est pas inclus car il nécessite l’extension `pcntl`, indisponible sous Windows. Pour suivre le journal sous Windows, utilisez `Get-Content .\storage\logs\laravel.log -Wait`; lancez `php artisan pail` uniquement dans un environnement où `pcntl` est installée.

Configurez un processus persistant avec :

```bash
php artisan queue:work database --queue=documents,default --sleep=2 --tries=1 --timeout=1800
```

Si l’hébergement ne permet pas de processus persistants, planifiez cette commande avec `--stop-when-empty` au moyen d’une tâche cron. Sans worker, les tâches restent en attente; la page de suivi l’indique.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
