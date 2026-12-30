## Workflow

- Specs, product docs and this package's standards live in `docs/agent/`; read the matching standards before changing code.
- Done means `composer test` passes. When work must break a standard, add a row to `docs/agent/standards-feedback.md`.
- Keep this checkout on `main`: other packages build against it. Never switch branches, commit or stash here; make every change in a worktree beside the package: `git worktree add ../<Package>--<slug> -b <branch> origin/main`, removed once it is merged.
