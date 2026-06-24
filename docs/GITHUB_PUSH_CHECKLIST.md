# MACHO APP GitHub Push Checklist

Run this before publishing a branch or creating a repository.

## Preflight

- [ ] Run `php artisan test`.
- [ ] Run `npm run build`.
- [ ] Run `php artisan macho:check` and `php artisan macho:scanner-check`.
- [ ] Run `git status --short` and review every changed/untracked file.
- [ ] Confirm `.env`, `vendor/`, `node_modules/`, runtime logs, caches, and build output are ignored.
- [ ] Confirm no real MikroTik hosts, credentials, customer data, private keys, API keys, or production passwords are tracked.
- [ ] Confirm demo credentials are labelled local/demo-only in public copy and docs.

## Publish deliberately

- [ ] Use a concise commit message, for example `chore: production deployment prep`.
- [ ] Create a private GitHub repository when the source or operational documentation should not be public.
- [ ] Add the remote: `git remote add origin https://github.com/OWNER/REPOSITORY.git`.
- [ ] Push the intended branch: `git push -u origin master` (or `main`, if that is the chosen default branch).
- [ ] Inspect the GitHub file list after push and confirm `.env` and secrets are absent.

Never push a production `.env`, customer export, scanner log, or credential-bearing file.
