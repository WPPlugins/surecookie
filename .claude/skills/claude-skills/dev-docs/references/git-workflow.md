# Git Workflow for Documentation Changes

> Comprehensive git workflow for safe, isolated documentation work
> For use with the dev-docs skill

## Overview

**This workflow is required for all changes made by the dev-docs skill.**

When this skill involves changes to code, documentation, build scripts, or repository files, follow this parallel safe git workflow to ensure work happens in isolation and doesn't interfere with ongoing development.

**Why worktrees?**
- Keeps main working directory untouched
- Allows ongoing development to continue in parallel
- Isolates documentation work from active code changes
- Easy to clean up after merge

---

## Worktree Setup and Branch Rules

### Step 1: Fetch Latest Changes

```bash
git fetch origin
```

**Purpose:** Ensure you have the latest commits from remote

### Step 2: Identify the Correct Base Branch

**Preferred branch order:**
1. `dev` (if exists) - Most projects use dev for active development
2. `main` - Fallback if no dev branch
3. `master` - Legacy naming convention

**Check available branches:**
```bash
git branch -a
```

### Step 3: Create a Dedicated Branch

**Branch prefix conventions:**
- `chore/...` - For documentation, maintenance, and non-code changes
- `fix/...` - For bug fixes or security vulnerability fixes
- `feat/...` - For new features or enhancements

**Branch naming examples:**
- `chore/internal-docs-update` - Fresh documentation creation
- `chore/update-architecture-docs` - Update specific docs
- `chore/refresh-stale-docs` - Comprehensive refresh
- `fix/security-docs-corrections` - Fix documentation errors

**Branch naming format:**
```
<type>/<description-with-hyphens>
```

### Step 4: Create Worktree in Sibling Folder

```bash
# Determine repo name and task name
REPO_NAME=$(basename $(git rev-parse --show-toplevel))
TASK_NAME="descriptive-task-name"  # e.g., "internal-docs-update"

# Create worktree
git worktree add ../${REPO_NAME}-${TASK_NAME} -b <branch-name>

# Navigate to worktree
cd ../${REPO_NAME}-${TASK_NAME}
```

**Example:**

If working in `/Users/sujay/Studio/my-plugin/` on documentation:
```bash
REPO_NAME="my-plugin"
TASK_NAME="internal-docs"

git worktree add ../my-plugin-internal-docs -b chore/internal-docs-update
cd ../my-plugin-internal-docs
```

**Verify worktree:**
```bash
# List all worktrees
git worktree list

# Verify current branch
git branch --show-current
```

### Step 5: Do All Work Inside the Worktree Only

**Critical rules:**
- The primary working directory remains untouched
- Ongoing development can continue in parallel
- All edits, builds, and commits happen in the worktree
- Never switch branches in the main directory while working

**Verify you're in the worktree:**
```bash
pwd
# Should show: ../my-plugin-internal-docs
```

---

## Commit and PR Best Practices

### 1. Keep Commits Small and Focused

**Each commit should address one logical change:**
- ✅ Good: "Add architecture documentation"
- ✅ Good: "Update API reference with new endpoints"
- ❌ Bad: "Add docs, fix typos, update build scripts, and refactor"

**Make commits reviewable:**
- Avoid massive diffs (>500 lines)
- Break large changes into multiple commits
- Each commit should compile/work independently

### 2. Write Descriptive Commit Messages

**Format:**
```
<type>: <short description>

<body explaining what changed and why>
```

**Types:**
- `docs` - Documentation only changes
- `chore` - Maintenance tasks, build scripts
- `fix` - Bug fixes
- `feat` - New features
- `refactor` - Code restructuring
- `test` - Adding tests
- `style` - Formatting changes

**Example commit message:**
```
docs: add comprehensive internal documentation

Created 9 core documentation files covering architecture,
APIs, coding standards, and onboarding paths. Configured
build exclusions to prevent docs from shipping in releases.

- Added internal-docs/ with 9 markdown files
- Updated .distignore and .gitattributes
- Created automation script for doc updates

Co-Authored-By: Claude Sonnet 4.5 <noreply@anthropic.com>
```

**Short commit example:**
```
chore: update internal docs after API refactor

Updated apis.md and architecture.md to reflect new REST
endpoint structure introduced in PR #123.
```

### 3. Create Focused Commits (Recommended Structure)

**For documentation generation, use 2-3 commits:**

**Commit 1: Documentation content**
```bash
git add internal-docs/
git commit -m "docs(internal): add comprehensive internal documentation

- Add 13 core documentation files
- Cover product vision, architecture, APIs, coding standards
- Include onboarding paths, AI agent guide, troubleshooting, FAQ
- Optimize for developer and AI consumption

Co-Authored-By: Claude Sonnet 4.5 <noreply@anthropic.com>"
```

**Commit 2: Release exclusions**
```bash
git add .distignore .gitattributes Gruntfile.js  # or whatever changed
git commit -m "build: exclude internal-docs from release artifacts

- Add internal-docs/ to .distignore
- Add export-ignore to .gitattributes
- Update build scripts to skip internal-docs/
- Verify docs excluded from production builds

Co-Authored-By: Claude Sonnet 4.5 <noreply@anthropic.com>"
```

**Commit 3: Automation script** (optional)
```bash
git add scripts/update-internal-docs.sh
git commit -m "chore: add internal docs update script

- Create automation script for doc updates
- Accept commit range parameter
- Output summary of changes

Co-Authored-By: Claude Sonnet 4.5 <noreply@anthropic.com>"
```

### 4. Push the Branch

```bash
# Push to remote
git push -u origin <branch-name>

# Example
git push -u origin chore/internal-docs-update
```

**If push fails:**
```bash
# Check remote configuration
git remote -v

# Verify branch name
git branch --show-current

# Try force push (only if you're sure)
git push -u origin <branch-name> --force  # Use with caution!
```

### 5. Open a Pull Request

**Use GitHub CLI (recommended):**
```bash
gh pr create \
  --base dev \
  --title "Internal docs: generate comprehensive documentation system" \
  --body "$(cat <<'EOF'
## Summary

Creates a comprehensive internal documentation system to help developers understand the codebase and assist AI agents in working effectively with the code.

### Documentation Added

- **README.md**: Project overview and quick start
- **product-vision.md**: Product goals, user personas, competitive landscape
- **architecture.md**: High-level architecture and module breakdown
- **codebase-map.md**: Folder-by-folder guide with file purposes
- **apis.md**: REST endpoints, AJAX actions, hooks, filters
- **coding-standards.md**: PHP/JS conventions and security patterns
- **ui-and-copy.md**: User journeys and microcopy principles
- **onboarding.md**: 1-hour, 1-day, 1-week developer paths
- **ai-agent-guide.md**: How AI agents should work with this codebase
- **troubleshooting.md**: Common problems and solutions
- **faq.md**: Frequently asked questions
- **glossary.md**: Technical terms and acronyms
- **maintenance.md**: How to keep docs updated

### Build System Updates

- Added `internal-docs/` to `.distignore` for WordPress.org releases
- Added `export-ignore` to `.gitattributes` for git archives
- Updated build scripts to exclude internal docs from artifacts
- Verified internal docs do not appear in release builds

### Automation

- Created `scripts/update-internal-docs.sh` for reproducible updates
- Script accepts commit range to focus updates on changed areas

## Verification

To verify internal docs are excluded from releases:

\`\`\`bash
# Build release artifact
npm run build  # or your build command

# Check artifact
unzip -l path/to/artifact.zip | grep internal-docs
# Should return nothing
\`\`\`

## Testing

- ✅ All 13 documentation files created
- ✅ Content derived from actual code
- ✅ No secrets or sensitive data included
- ✅ Internal docs excluded from release builds
- ✅ Automation script tested and working

Generated with dev-docs skill
EOF
)"
```

**Or via web interface:**
1. Go to GitHub repository
2. Click "Pull requests" → "New pull request"
3. Select base branch (dev) and compare branch (your branch)
4. Fill in title and description (use template above)
5. Request reviewers
6. Create pull request

**PR Title Format:**
```
Internal docs: <brief description>
```

**Examples:**
- "Internal docs: generate comprehensive documentation system"
- "Internal docs: update after API refactor"
- "Internal docs: refresh stale architecture docs"

**PR Description Must Include:**
1. **What changed and why** - Summary of changes and motivation
2. **What was added/updated** - List of files or sections
3. **How to verify** - Testing instructions
4. **Build verification** - Confirm exclusions work
5. **Any follow-ups** - Future work or known issues

---

## Cleanup

### After PR is Opened

**Document the worktree location:**
```
Worktree created at: /Users/sujay/Studio/<repo-name>-<task-name>
Branch: <branch-name>
PR: #<number>
```

**Do NOT remove the worktree yet:**
- User may want to test locally
- May need to push additional commits
- Keep until PR is merged or closed

### When Ready to Clean Up (User-Initiated)

**After PR is merged:**

```bash
# 1. Return to main working directory
cd /path/to/original/working/directory

# 2. Update main directory
git checkout dev  # or main
git pull origin dev

# 3. Remove worktree
git worktree remove ../REPO_NAME-TASK_NAME

# Example:
git worktree remove ../my-plugin-internal-docs

# 4. Prune stale worktrees (cleanup)
git worktree prune

# 5. Delete local branch (already deleted on remote via PR merge)
git branch -d chore/internal-docs-update

# 6. Verify cleanup
git worktree list
# Should only show main working directory
```

**If worktree removal fails:**
```bash
# Force remove
git worktree remove --force ../REPO_NAME-TASK_NAME

# Or manually delete directory
rm -rf ../REPO_NAME-TASK_NAME

# Then prune
git worktree prune
```

---

## Safety Rules

### Critical Rules (MUST Follow)

1. **NEVER use destructive git commands without explicit user approval:**
   - `git reset --hard`
   - `git push --force` to main/dev
   - `git checkout .` (discards all changes)
   - `git clean -f` (deletes files)
   - `git branch -D` (force delete)

2. **ALWAYS work in worktree, never main directory:**
   - Verify with `pwd` before making changes
   - Never switch branches in main directory during documentation work

3. **ALWAYS verify exclusions before committing:**
   ```bash
   # Build release artifact
   npm run build

   # Verify exclusion
   unzip -l path/to/artifact.zip | grep internal-docs
   # Should return nothing
   ```

4. **ALWAYS commit in focused chunks:**
   - Separate docs content, exclusions, scripts
   - Makes PRs reviewable
   - Easier to revert if needed

5. **NEVER skip hooks without user approval:**
   - Don't use `--no-verify`
   - Don't use `--no-gpg-sign`
   - Hooks exist for good reasons (linting, tests, security)

### Common Pitfalls to Avoid

**Pitfall 1: Working in wrong directory**
```bash
# ❌ BAD: Making changes in main directory
cd /Users/sujay/Studio/my-plugin
vim internal-docs/README.md  # WRONG!

# ✅ GOOD: Making changes in worktree
cd /Users/sujay/Studio/my-plugin-internal-docs
vim internal-docs/README.md  # Correct
```

**Pitfall 2: Forgetting to push**
```bash
# ❌ BAD: Committing but not pushing
git commit -m "docs: add internal docs"
# PR creation fails because branch doesn't exist remotely

# ✅ GOOD: Commit and push
git commit -m "docs: add internal docs"
git push -u origin chore/internal-docs-update
```

**Pitfall 3: Not verifying exclusions**
```bash
# ❌ BAD: Assuming exclusions work
echo "internal-docs/" >> .distignore
git commit -m "build: exclude docs"
# Docs still ship in release!

# ✅ GOOD: Verify exclusions work
echo "internal-docs/" >> .distignore
npm run build
unzip -l releases/plugin.zip | grep internal-docs
# Confirms exclusion before committing
```

---

## Troubleshooting

### Issue: "fatal: 'worktree' is not a git command"

**Cause:** Old Git version (< 2.5)

**Solution:** Update Git
```bash
git --version
# If < 2.5, update via package manager
```

### Issue: "fatal: invalid reference: chore/branch-name"

**Cause:** Branch name contains invalid characters

**Solution:** Use only alphanumeric, hyphens, underscores
```bash
# ❌ BAD
git worktree add ../my-plugin-docs -b "chore/docs (update)"

# ✅ GOOD
git worktree add ../my-plugin-docs -b chore/docs-update
```

### Issue: "fatal: '/path' already exists"

**Cause:** Worktree directory already exists

**Solution:** Choose different path or remove existing
```bash
# Check existing worktrees
git worktree list

# Remove stale worktree
git worktree remove ../my-plugin-docs

# Or use different path
git worktree add ../my-plugin-docs-v2 -b chore/docs-update
```

### Issue: "error: cannot lock ref 'refs/heads/branch-name'"

**Cause:** Branch already exists

**Solution:** Use different branch name or delete old one
```bash
# Check if branch exists
git branch -a | grep branch-name

# Delete local branch
git branch -d old-branch-name

# Or use different name
git worktree add ../my-plugin-docs -b chore/docs-update-v2
```

---

## Quick Reference

### Essential Commands

```bash
# Create worktree
git worktree add ../<REPO>-<TASK> -b <branch-name>

# List worktrees
git worktree list

# Remove worktree
git worktree remove ../<REPO>-<TASK>

# Prune stale worktrees
git worktree prune

# Check current branch
git branch --show-current

# Push with upstream
git push -u origin <branch-name>

# Create PR (GitHub CLI)
gh pr create --base dev --title "Title" --body "Description"
```

### Workflow Checklist

- [ ] Fetched latest from origin
- [ ] Identified base branch (dev/main)
- [ ] Created worktree in sibling folder
- [ ] Verified working in worktree (`pwd`)
- [ ] Made changes and committed in focused chunks
- [ ] Verified exclusions work (built and checked artifact)
- [ ] Pushed branch to remote
- [ ] Created pull request with detailed description
- [ ] Documented worktree location
- [ ] Waiting for PR merge before cleanup

---

## Additional Resources

- [Git Worktree Documentation](https://git-scm.com/docs/git-worktree)
- [GitHub CLI Documentation](https://cli.github.com/)
- [Conventional Commits](https://www.conventionalcommits.org/)
- [Writing Good Commit Messages](https://chris.beams.io/posts/git-commit/)
