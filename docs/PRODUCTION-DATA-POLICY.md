# Mandatory production data preservation

Applies to fashion.vwebdev.app and all future deployments of this repository. Read this policy before modifying deployment automation.

- Never track, upload, replace, delete or regenerate the production .env, APP_KEY, database credentials or admin password hash. .env.example contains placeholders only.
- Never run git clean -x, destructive database resets, or recursive deletion of the live application. Preserve storage/app/public, public/storage, and server-specific configuration. Back up database and media outside the document root before changes; verify restore procedures.
- Existing Hostinger Git integration deploys to public_html. A server-local root .htaccess currently routes requests into public/. Do not introduce a tracked root .htaccess over that local file or assume automatic deployment preserves untracked files. Verify preservation before changing deployment settings.
- Target architecture: application outside the HTTP document root, only Laravel public files served. Current rewrite workaround is temporary, not proof of complete isolation. Do not expose configuration caches, logs, source files or Git metadata. Verify against origin and CDN.
- Before deploying, confirm backup, current commit, PHP compatibility, CI result, and preservation of environment and uploads. Use forward-compatible migrations only; destructive migrations require explicit approval and a recovery plan.
- After deploying, verify homepage, shop, cart, wishlist, admin login, sitemap, robots, actual media serving and blocked private paths. Do not report successful deployment without evidence.
- Keep checkout disabled until transactional tests and live admin verification pass.

Current baseline: server operator reported HTTP 200 for seven routes and five successful migrations at commit 863db54. Permanent webroot isolation and automated deployment preservation remain unverified.
