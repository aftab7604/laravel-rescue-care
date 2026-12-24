# Working rules

- Never commit directly to `main`. Every change goes on a feature branch
  (`feature/...`, `fix/...`) and lands through a pull request.
- Tests must pass before merge: `php artisan test`.
- No client data, secrets or tokens in the repo. Demo data only.
