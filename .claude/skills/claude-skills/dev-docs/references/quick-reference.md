# dev-docs Skill Quick Reference Card

> One-page cheat sheet for the dev-docs skill
> Print or keep open during documentation work

---

## 📋 Core Workflow (9 Phases)

| Phase | Task | Key Actions |
|-------|------|-------------|
| 0 | **Pre-Flight** | Validate git repo, target branch, worktree permission |
| 1 | **Prerequisites** | Ask user: structure, build process, git info, update vs. fresh |
| 2 | **Worktree Setup** | `git worktree add ../REPO-TASK -b chore/branch-name` |
| 3 | **Discovery** | Glob/Grep/Read - scan codebase, APIs, patterns |
| 4 | **Documentation** | Write 13 core files in `/internal-docs/` |
| 5 | **Build Exclusion** | Update .distignore, .gitattributes, build scripts |
| 6 | **Automation** | Create `update-internal-docs.sh` script |
| 7 | **Commits** | 3 commits: docs content, exclusions, automation |
| 8 | **Pull Request** | Push branch, `gh pr create`, detailed description |
| 9 | **Cleanup** | After merge: remove worktree, delete branch |

---

## 📁 13 Core Documentation Files

| File | Purpose | When to Update |
|------|---------|----------------|
| README.md | Project overview, quick start | Setup changes, major features |
| product-vision.md | Goals, personas, competitive landscape | Strategic changes, roadmap updates |
| architecture.md | System design, data flow | Architectural changes, new components |
| codebase-map.md | Folder structure, file purposes | New directories, reorganization |
| apis.md | REST, AJAX, hooks, filters, CLI | New endpoints, hooks added |
| coding-standards.md | PHP/JS conventions, security | Style guide changes, new patterns |
| ui-and-copy.md | User journeys, microcopy | UI changes, new features |
| onboarding.md | 1-hour, 1-day, 1-week paths | Process changes, new setup steps |
| ai-agent-guide.md | AI safety protocols, patterns | New conventions, anti-patterns found |
| troubleshooting.md | Common problems, solutions | Bugs fixed, recurring issues |
| faq.md | Frequently asked questions | Common questions arise |
| glossary.md | Terms, acronyms | New terminology introduced |
| maintenance.md | How to keep docs updated | Doc process changes |

---

## 🛠️ Tool Usage Rules

**✅ ALWAYS use proper tools:**
- **Glob** - Find files by pattern (`**/*.php`)
- **Grep** - Search file content (`register_rest_route`)
- **Read** - Read file contents (any file)
- **Edit** - Modify existing files (exact string replacement)
- **Write** - Create new files
- **Bash** - Git, npm, composer, php ONLY

**❌ NEVER use bash for:**
- `find` → Use **Glob** instead
- `grep` / `rg` → Use **Grep** instead
- `cat` / `head` / `tail` → Use **Read** instead
- `sed` / `awk` → Use **Edit** instead
- `echo >` / `cat <<EOF` → Use **Write** instead

---

## 🔍 Discovery Patterns

**Parallelizable searches (run together):**
```
Core files: plugin.php, composer.json, package.json, README.md
REST API: register_rest_route
AJAX: wp_ajax_
Hooks: add_filter|add_action|apply_filters|do_action
CLI: WP_CLI::add_command
Security: sanitize_|esc_html|esc_attr|wp_verify_nonce|current_user_can
```

**Sequential operations (run after):**
```
Git history: git log --name-only --oneline -10
Pattern analysis: After reading code
```

---

## 🚨 Safety Protocols

**Critical: ALWAYS**
- ✅ Work in worktree, never main directory
- ✅ Verify build exclusions before committing
- ✅ Commit in focused chunks (docs, exclusions, scripts)
- ✅ Derive content from actual code, never guess

**Critical: NEVER**
- ❌ Use destructive git commands without approval (reset --hard, push --force)
- ❌ Commit secrets, API keys, passwords, tokens
- ❌ Skip sanitization, escaping, nonce verification
- ❌ Make breaking changes without asking user

---

## 🎯 Git Workflow Cheat Sheet

**Branch naming:**
- `chore/internal-docs-update` - Fresh docs
- `chore/refresh-architecture-docs` - Update specific docs
- `fix/security-docs-corrections` - Fix errors

**Commit message format:**
```
<type>: <short description>

<body explaining what and why>

Co-Authored-By: Claude Sonnet 4.5 <noreply@anthropic.com>
```

**Types:** docs, chore, fix, feat, refactor, test, style

**PR title format:**
```
Internal docs: <brief description>
```

---

## 📦 Build Exclusion Checklist

**Files to update:**
- [ ] `.distignore` - Add `internal-docs/`
- [ ] `.gitattributes` - Add `/internal-docs/ export-ignore`
- [ ] `Gruntfile.js` / `gulpfile.js` - Update exclude patterns
- [ ] `webpack.config.js` - Exclude from build
- [ ] `.github/workflows/` - Exclude from CI artifacts
- [ ] `composer.json` dist exclude (if using Composer dist)

**Verification:**
```bash
npm run build  # or your build command
unzip -l path/to/release.zip | grep internal-docs
# Should return nothing
```

---

## ⚡ Troubleshooting

| Issue | Solution |
|-------|----------|
| Not a git repository | `git init` or navigate to correct directory |
| No target branch | Create: `git checkout -b dev` or specify different branch |
| Worktree already exists | `git worktree remove ../REPO-TASK` or choose different path |
| Uncommitted changes warning | Commit/stash first: `git stash` or continue with warning |
| gh CLI not found | Create PR via web interface instead |
| Build exclusion not working | Check build script syntax, test with actual build |

---

## 📊 Time Expectations

| Task | Typical Duration |
|------|------------------|
| Pre-flight checks | 5 min |
| User prerequisites | 15-30 min |
| Worktree setup | 5 min |
| Codebase scanning | Varies by size (1-2.5 hrs) |
| Documentation writing | 1-3 hrs |
| Build exclusion setup | 15-30 min |
| Commits and PR | 15-30 min |
| **Total (first-time)** | **2-8 hrs depending on project size** |
| **Updates** | **30 min - 4 hrs** |

---

## 🔗 Quick Links

| Resource | Purpose |
|----------|---------|
| [SKILL.md](../SKILL.md) | Full workflow documentation |
| [git-workflow.md](git-workflow.md) | Detailed git worktree process |
| [doc-templates.md](doc-templates.md) | Templates for all 13 docs |
| [scanning-strategy.md](scanning-strategy.md) | How to discover codebase patterns |
| [pre-flight-checks.md](pre-flight-checks.md) | Validation procedures |
| [ci-cd-integration.md](ci-cd-integration.md) | Automate doc freshness checks |
| [00-index.md](00-index.md) | Complete navigation guide |

---

## 💡 Pro Tips

1. **Parallelize everything possible** - Run independent Glob/Grep calls together
2. **Read before writing** - Always check existing patterns first
3. **Small commits** - Easier to review and revert if needed
4. **Ask when unsure** - Better to ask than implement incorrectly
5. **Verify exclusions** - Build and check artifact before committing
6. **Update incrementally** - Don't wait months, update with each major change
7. **Use automation script** - `./scripts/update-internal-docs.sh` identifies what changed

---

## 🎓 Learning Resources

**First-time users:**
1. Read [SKILL.md](../SKILL.md) Overview (10 min)
2. Read [git-workflow.md](git-workflow.md) (15 min)
3. Browse [doc-templates.md](doc-templates.md) (10 min)
4. See [examples/sample-architecture.md](../examples/sample-architecture.md) (10 min)

**AI agents:**
1. Run Phase 0 pre-flight checks FIRST
2. Follow [SKILL.md](../SKILL.md) phases sequentially
3. Reference [scanning-strategy.md](scanning-strategy.md) for tool usage
4. Follow [ai-agent-guide template](doc-templates.md#ai-agent-guidemd-template-structure) safety rules

---

**Version:** 1.3.0 | **Last Updated:** 2026-02-07 | **Skill:** dev-docs
