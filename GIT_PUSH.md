## Quick Git commands

Replace `your-branch-name` with a descriptive branch name (e.g., `ui/skeleton-and-tests`).

```bash
# create branch
git checkout -b your-branch-name

# stage changes
git add -A

# commit with suggested message file
git commit -F GIT_COMMIT_MESSAGE.txt

# push to remote
git push -u origin your-branch-name
```

If you want to open a PR from the command line (GitHub CLI):

```bash
# create PR with title from commit
gh pr create --fill
```
