# Release gate

A green CI run is necessary but not sufficient for production release.

- [ ] Verify the exact main commit and successful CI including dependency audits, migration tests, Blade compilation and PHPUnit.
- [ ] Retrieve matching frontend artifact and resolved dependency lockfiles from that CI run. Review and commit lockfiles before declaring builds reproducible. Do not overwrite production .env.
- [ ] Back up database, uploads and server configuration outside webroot; verify recovery.
- [ ] Confirm Laravel public-only document root. Do not deploy the entire repository into a publicly served directory.
- [ ] Confirm Hostinger auto-deployment cannot remove persistent environment or media files; disable unsafe automatic deployment before restructuring.
- [ ] Verify PHP and database compatibility, deploy compiled assets, run forward-only migrations and rebuild caches.
- [ ] Verify HTTPS, public routes, admin authentication, media, and private-path denial against origin and CDN.
- [ ] Verify mobile, keyboard, reduced motion, actual editorial assets and checkout concurrency. Keep checkout disabled until verified.
- [ ] Record deployed SHA, backup location, test evidence and rollback procedure.

Never regenerate APP_KEY, overwrite .env, reset the database or delete existing media. See PRODUCTION-DATA-POLICY.md.

Current limitations: dependency audits and release metadata are CI gates, not a complete security audit. Lockfile artifacts are not yet committed lockfiles. Hostinger 403, document-root isolation, media completeness and browser verification remain unresolved.
