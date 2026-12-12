# Demo catalog
Run `php artisan fashion:demo-catalog` for a read-only plan. On an isolated non-production database only, run `php artisan fashion:demo-catalog --apply`.
Creates up to six collections, twelve products and thirty-six variants. New records are inactive with zero stock. Sample prices are PKR 12,500 and 15,000. Existing records are not updated; conflicting product/SKU ownership aborts the transaction. Never change APP_ENV on a live server to bypass the production guard. Review and publish only in an isolated demo environment. No imagery is included.
