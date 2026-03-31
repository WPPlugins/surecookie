---
name: dev-docs
description: Generates comprehensive internal documentation for WordPress plugins and projects. Triggers on "create internal docs", "generate dev docs", "document the codebase", "onboarding documentation", or "architecture docs". Creates 13 core doc files optimized for developer onboarding and AI agent understanding.
version: 2.0.0
---

# Internal Documentation Generation

Generates internal docs for WordPress plugins. Optimized for developer onboarding and AI agent understanding.

## Target Audiences

- New developers (fast onboarding)
- Existing developers (reference)
- AI coding agents (deep product understanding)

**ASSUMPTION:** Documentation is internal-only, excluded from production builds.

---

## Phase 0: Plan

**Goal:** Create implementation plan

**Q:** What needs documenting?
- Entire codebase (first time)
- Recent changes (update)
- Specific areas

**Q:** Project structure?
- Single plugin or monorepo?
- Pro/Free split?
- Special folders?

**Q:** Build/release process?
- Build commands (`npm run build`, `composer install`)
- Release mechanism (WP.org, custom, CI/CD)
- Existing exclusions (`.distignore`, `.gitattributes`)

**Q:** Git details?
- Target branch (default: `dev`, fallback: `main`)
- GitHub URL (for PR creation)

**STOP if:** Cannot answer these questions

**Plan checklist:**
- [ ] Scope defined (full or incremental)
- [ ] Project structure understood
- [ ] Build process documented
- [ ] Git branch identified

**Unresolved questions:** [List any uncertainties]

**Wait for approval before proceeding.**

---

## Phase 1: Pre-Flight & Worktree Setup

**Goal:** Validate environment and isolate work

**ASSUMPTION:** Production code - use worktree to avoid disrupting active development.

**Critical checks:**
- [ ] Git repository exists
- [ ] Target branch available
- [ ] User permission for worktree

**Warning checks:**
- [ ] Working directory clean
- [ ] Remote configured
- [ ] GitHub CLI available (`gh`)

**STOP if:** Critical checks fail

**Worktree setup:**
```bash
git fetch origin
REPO=$(basename $(git rev-parse --show-toplevel))
git worktree add ../${REPO}-internal-docs -b chore/internal-docs-update
cd ../${REPO}-internal-docs
```

**All subsequent work happens in this worktree.**

See `references/pre-flight-checks.md` and `references/git-workflow.md` for details.

---

## Phase 2: Project Discovery

**Goal:** Understand codebase structure

**ASSUMPTION:** Derive all content from actual code (never guess).

**Parallel operations (run simultaneously):**

**Group 1 - Core files:**
- Read main plugin file
- Read `composer.json`
- Read `package.json`
- Read `README.md`
- Read `.distignore`
- Read `.gitattributes`

**Group 2 - Folder structure:**
- Glob `**/` to discover directories
- Identify key folders (`inc/`, `includes/`, `src/`, `admin/`, `public/`)
- Read representative files from each

**Group 3 - APIs:**
- Grep `register_rest_route` (REST endpoints)
- Grep `wp_ajax_` (AJAX actions)
- Grep `add_filter|add_action` (hooks)
- Grep `WP_CLI::add_command` (CLI commands)
- Grep `wp_schedule_event` (cron jobs)

**Group 4 - Patterns:**
- Grep `sanitize_text_field|sanitize_email` (sanitization)
- Grep `esc_html|esc_attr|esc_url` (escaping)
- Grep `wp_verify_nonce` (security)
- Grep `current_user_can` (permissions)

**Sequential operations (after above complete):**
- Analyze coding standards
- Check recent git history if updating
- Identify patterns and conventions

**STOP if:** Cannot access key files or folders

See `references/scanning-strategy.md` for detailed strategies.

---

## Phase 3: Create Documentation

**Goal:** Write 13 core doc files

**Structure:**
```
internal-docs/
├── README.md              # Project overview, quick start
├── product-vision.md      # Goals, personas, landscape
├── architecture.md        # High-level architecture
├── codebase-map.md        # Folder-by-folder guide
├── apis.md                # REST, AJAX, hooks, filters
├── coding-standards.md    # PHP/JS conventions
├── ui-and-copy.md         # User journeys, microcopy
├── onboarding.md          # 1-hour, 1-day, 1-week paths
├── ai-agent-guide.md      # How AI agents should work
├── troubleshooting.md     # Common problems
├── faq.md                 # Frequently asked questions
├── glossary.md            # Technical terms
└── maintenance.md         # How to update docs
```

**Content guidelines:**
- Derive from actual code
- ~500-1,500 words per doc
- Clear headings, bullet points
- Include file paths, line numbers
- Code examples where helpful

**For updates:**
- Add "What changed" section at top
- Update affected sections only
- Leave stable sections unchanged

**ASSUMPTION:** Real users will read this long-term. Write for maintenance.

See `references/doc-templates.md` for complete templates.

---

## Phase 4: Build Integration

**Goal:** Ensure internal docs never ship

**CRITICAL:** Internal docs must NEVER appear in production releases.

**Steps:**

1. **Update `.distignore` (WP.org releases):**
```bash
echo "internal-docs/" >> .distignore
```

2. **Update `.gitattributes` (git export):**
```bash
echo "/internal-docs/ export-ignore" >> .gitattributes
```

3. **Update build scripts:**
- Check `Gruntfile.js`, `gulpfile.js`, `webpack.config.js`
- Add `internal-docs/` to exclude patterns
- Check `package.json` scripts

4. **Update CI/CD:**
- Check `.github/workflows/` for release jobs
- Exclude `internal-docs/` from artifacts

**Verify:**
```bash
npm run build  # or your build command
unzip -l path/to/artifact.zip | grep internal-docs  # Should be empty
```

**STOP if:** Cannot verify exclusion works

See `references/packaging-exclusions.md` for all exclusion patterns.

---

## Phase 5: Commit, PR & Cleanup

**Goal:** Create small, logical commits per phase

**ASSUMPTION:** Production code - commits must be reviewable and focused.

**Commit 1 - Documentation:**
```bash
git add internal-docs/
git commit -m "docs(internal): add comprehensive internal documentation

- 13 core doc files (architecture, APIs, standards)
- Onboarding paths and AI agent guide
- Optimized for developer and AI consumption

Co-Authored-By: Claude Sonnet 4.5 <noreply@anthropic.com>"
```

**Commit 2 - Exclusions:**
```bash
git add .distignore .gitattributes Gruntfile.js package.json
git commit -m "build: exclude internal-docs from release artifacts

- Add to .distignore (WP.org)
- Add export-ignore to .gitattributes
- Update build scripts
- Verify exclusion works

Co-Authored-By: Claude Sonnet 4.5 <noreply@anthropic.com>"
```

**Create Pull Request:**
```bash
git push -u origin chore/internal-docs-update

gh pr create \
  --base dev \
  --title "Internal docs: comprehensive documentation system" \
  --body "$(cat <<'EOF'
## Summary

Comprehensive internal documentation for developer onboarding and AI agents.

## Documentation Added

- README.md - Project overview
- product-vision.md - Goals, personas
- architecture.md - High-level architecture
- codebase-map.md - Folder guide
- apis.md - REST, AJAX, hooks
- coding-standards.md - PHP/JS conventions
- ui-and-copy.md - User journeys
- onboarding.md - 1-hour/1-day/1-week paths
- ai-agent-guide.md - AI agent guidance
- troubleshooting.md - Common problems
- faq.md - Frequently asked questions
- glossary.md - Technical terms
- maintenance.md - How to update

## Build Updates

- Added internal-docs/ to .distignore
- Added export-ignore to .gitattributes
- Updated build scripts
- Verified exclusion from releases

## Verification

\`\`\`bash
npm run build
unzip -l artifact.zip | grep internal-docs  # Should be empty
\`\`\`

## Testing

- ✅ 13 doc files created
- ✅ Content from actual code
- ✅ No secrets included
- ✅ Excluded from releases
- ✅ Automation script works

Generated with dev-docs skill v2.0.0
EOF
)"
```

**Fallback (no gh CLI):**
- Push branch
- Create PR via web interface
- Use PR body template above

**Cleanup after PR merged:**
```bash
cd /path/to/original/directory
git worktree remove ../${REPO}-internal-docs
git branch -d chore/internal-docs-update
```

Return PR URL to user.

---

## Quality Checklist

Before marking complete:

- [ ] Content from actual code (not guessed)
- [ ] All 13 docs created and populated
- [ ] No secrets/tokens in docs
- [ ] Exclusion verified (artifact checked)
- [ ] Automation script works
- [ ] Commits focused and reviewable
- [ ] PR clear and complete

**ASSUMPTION:** Real users will maintain this long-term. Ensure clarity.

---

## Safety Rules

- **NEVER** use destructive commands without approval (`reset --hard`, `push --force`, `clean -f`)
- **ALWAYS** work in worktree (never main directory)
- **ALWAYS** verify exclusions before committing
- **ALWAYS** commit per phase (small, logical)
- **ALWAYS** use GitHub CLI as primary tool

---

## References

Detailed guidance:
- `references/doc-templates.md` - Full templates for all 13 files
- `references/scanning-strategy.md` - Codebase discovery
- `references/packaging-exclusions.md` - Release exclusion patterns
- `references/git-workflow.md` - Complete git workflow
- `references/pre-flight-checks.md` - Environment validation
- `examples/sample-architecture.md` - Example architecture
- `examples/sample-codebase-map.md` - Example codebase map

---

## Notes

- Ask for missing info (don't guess)
- Read actual files (don't infer)
- Adapt to project conventions
- Keep worktree workflow (isolate work)
- Verify exclusions work
- Document product intent and UX
- Write for long-term maintenance
