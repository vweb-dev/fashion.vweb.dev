# VWD Fashion Commerce

Initial Laravel 13 concept scaffold. Not production-ready. Requires PHP 8.3+ (verify actual framework requirement), Composer and MySQL for future catalog work.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Serve only `public/` in production. Initial visual placeholders are CSS gradients, not product photos. No checkout or admin yet. Tailwind, Alpine, Vite and motion libraries are planned, not installed. Composer dependency resolution and runtime smoke tests remain pending.
