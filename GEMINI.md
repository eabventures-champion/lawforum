---
description: Standing workflow rules for the Legals Forum repository.
---

# Legals Forum Workspace Rules

## Always Commit and Push After Completed Updates

- After completing and verifying a code update in this repository, automatically commit and push the changes without waiting to be asked.
- Stage only the files modified or created for the current update (never stage unrelated local changes, `.env`, or credentials).
- Run quick verification first (e.g., `php -l` on modified PHP files) before committing.
- Write a clear, concise commit message summarizing the update and push to the current branch's tracked remote (e.g., `git push origin main`).
- Never force-push; if `git push` fails due to a remote conflict or authentication error, stop and report the error to the user.
