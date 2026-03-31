# Pre-Flight Validation Checks

> Comprehensive validation procedures to run before starting documentation work
> For use with the dev-docs skill

## Purpose

Pre-flight checks catch common issues early, before investing time in documentation work. Running these checks ensures a smooth workflow and prevents avoidable problems.

## When to Run

Run pre-flight checks at the very beginning of Phase 0, before gathering user requirements or setting up worktrees.

---

## Check 1: Git Repository Verification

**Verify we're in a git repository:**

```bash
git rev-parse --git-dir
```

**Expected result:** Returns `.git` directory path (e.g., `.git` or `/path/to/repo/.git`)

**If check fails:**
- ❌ **Critical failure** - Cannot proceed with worktree workflow
- Error message: "Not a git repository. This skill requires a git repository to create worktrees."
- Resolution: Initialize git (`git init`) or navigate to correct directory

---

## Check 2: Working Directory Status

**Check for uncommitted changes:**

```bash
git status --porcelain
```

**Expected result:** Empty output (clean working directory)

**If check fails:**
- ⚠️  **Warning** - Uncommitted work may complicate workflow
- Recommendation: Commit or stash changes before proceeding
- User decision: "You have uncommitted changes. Proceed anyway? (y/n)"
- If user declines: Stop and ask them to clean up first

---

## Check 3: Remote Repository Configuration

**Verify remote exists:**

```bash
git remote -v
```

**Expected result:** At least one remote configured (typically `origin`)

**If check fails:**
- ⚠️  **Warning** - PRs will need to be created manually
- Ask user: "No git remote configured. Create PR via web interface? (y/n)"
- If user confirms: Continue with local-only workflow
- If user declines: Help configure remote first

---

## Check 4: Target Branch Availability

**List all branches:**

```bash
git branch -a
```

**Identify target branch:**
1. Look for `dev` branch (preferred)
2. Fallback to `main` branch
3. Fallback to `master` branch

**Expected result:** At least one of dev/main/master exists

**If check fails:**
- ❌ **Critical failure** - Need target branch for PR
- Ask user: "No dev/main/master branch found. Which branch should PRs target?"
- Use user-specified branch name
- Verify branch exists before proceeding

---

## Check 5: Tool Availability

**Check for GitHub CLI:**

```bash
which gh || echo "not found"
```

**Expected result:** Path to gh binary (e.g., `/usr/local/bin/gh`)

**If check fails:**
- ⚠️  **Warning** - PR creation will use web interface
- Not critical, skill can proceed without gh CLI
- Note in output: "GitHub CLI not found. PR will be created via web interface."

---

## Check 6: Worktree Permission

**Ask user for explicit permission:**

"This skill creates a separate git worktree at `../<repo-name>-internal-docs/`. This keeps your main working directory clean while allowing parallel development. Proceed?"

**Options:**
- Yes: Continue with worktree workflow
- No: Stop immediately (critical requirement)

**Why this matters:**
- Worktrees create sibling directories
- User may not understand what worktrees are
- Explicit consent avoids surprises

---

## Validation Output Template

**Success case:**
```
✅ Git repository detected
✅ Working directory clean
✅ Remote 'origin' configured (https://github.com/user/repo.git)
✅ Target branch 'dev' exists
⚠️  GitHub CLI not found (PR creation will use web interface)
✅ User approved worktree creation

All critical pre-flight checks passed. Ready to proceed.
```

**Failure case:**
```
✅ Git repository detected
❌ Target branch not found
✅ Remote 'origin' configured
✅ Working directory clean
⚠️  GitHub CLI not found

Critical check failed. Cannot proceed without target branch.
Please specify which branch PRs should target.
```

---

## Implementation Guidelines

### For AI Agents

**Tool usage:**
- Use **Bash** tool for all git commands (git status, git branch, etc.)
- Use **Bash** tool for which/command checks (which gh)
- Use **AskUserQuestion** tool for user decisions

**Error handling:**
- Always capture command exit codes
- Display clear, actionable error messages
- Never proceed past critical failures
- Always inform user of validation status

### Exit Conditions

**Must stop if:**
- Not a git repository (no .git directory)
- No target branch exists and user doesn't specify one
- User denies worktree creation permission

**Can continue with warnings if:**
- Working directory has uncommitted changes (user approved)
- No remote configured (local-only workflow)
- GitHub CLI not available (use web interface)

---

## Troubleshooting

### Issue: "Not a git repository"

**Symptoms:** `git rev-parse --git-dir` fails

**Solutions:**
1. Navigate to correct directory: `cd /path/to/your/project`
2. Initialize git if this is a new project: `git init`
3. Clone repository if working with remote: `git clone <url>`

### Issue: "No remote configured"

**Symptoms:** `git remote -v` returns empty

**Solutions:**
1. Add remote: `git remote add origin <url>`
2. Continue with local-only workflow (no PRs)
3. Create PR manually via web interface after push

### Issue: "Target branch not found"

**Symptoms:** No dev/main/master branch in `git branch -a`

**Solutions:**
1. Create target branch: `git checkout -b dev`
2. Specify different target branch
3. Push current branch and use as target

### Issue: "Uncommitted changes"

**Symptoms:** `git status --porcelain` shows modified files

**Solutions:**
1. Commit changes: `git add -A && git commit -m "WIP"`
2. Stash changes: `git stash`
3. Proceed with warning (changes remain in working directory)

---

## Testing Pre-Flight Checks

**To test validation logic:**

```bash
# Test 1: Clean repository (should pass all checks)
cd /path/to/clean/repo
# Run pre-flight checks

# Test 2: Dirty repository (should warn)
echo "test" >> README.md
# Run pre-flight checks

# Test 3: No remote (should warn but continue)
git remote remove origin
# Run pre-flight checks

# Test 4: Not a git repo (should fail)
cd /tmp
mkdir not-a-repo
cd not-a-repo
# Run pre-flight checks - should fail critical check
```

---

## Automation Considerations

Pre-flight checks can be automated as part of the skill workflow:

```bash
#!/usr/bin/env bash
# pre-flight.sh - Automated validation

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check 1: Git repository
if git rev-parse --git-dir > /dev/null 2>&1; then
  echo -e "${GREEN}✅${NC} Git repository detected"
else
  echo -e "${RED}❌${NC} Not a git repository"
  exit 1
fi

# Check 2: Working directory status
if [ -z "$(git status --porcelain)" ]; then
  echo -e "${GREEN}✅${NC} Working directory clean"
else
  echo -e "${YELLOW}⚠️${NC}  Working directory has uncommitted changes"
fi

# ... (additional checks)

echo ""
echo "Pre-flight checks complete."
```

---

## Related Documentation

- [Git Workflow](git-workflow.md) - Full worktree workflow details
- [SKILL.md](../SKILL.md) - Main skill definition
- [Troubleshooting](troubleshooting.md) - Common issues and solutions
