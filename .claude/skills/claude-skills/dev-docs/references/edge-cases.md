# Edge Cases and Unusual Scenarios

> Handling non-standard situations when generating internal documentation
> For use with the dev-docs skill

## Overview

This guide covers edge cases, unusual project structures, and non-standard scenarios that don't fit the typical WordPress plugin workflow.

---

## Table of Contents

1. [Monorepo Structures](#monorepo-structures)
2. [No Git Repository](#no-git-repository)
3. [Private/Proprietary Plugins](#privateproprietary-plugins)
4. [Legacy Codebases](#legacy-codebases)
5. [Multilingual Projects](#multilingual-projects)
6. [Multiple Build Systems](#multiple-build-systems)
7. [Distributed Teams](#distributed-teams)
8. [Confidential/NDA Projects](#confidentialnda-projects)
9. [Partially Documented Projects](#partially-documented-projects)
10. [Non-Standard Folder Structures](#non-standard-folder-structures)

---

## Monorepo Structures

**Scenario:** Single repository contains multiple plugins or packages.

**Challenge:** Where to place internal-docs?

**Solutions:**

### Option 1: Root-Level Shared Docs
```
monorepo/
├── internal-docs/           # Shared docs for entire monorepo
│   ├── README.md
│   ├── architecture.md      # Overall monorepo architecture
│   └── ...
├── packages/
│   ├── plugin-a/
│   │   └── plugin-specific-notes.md
│   ├── plugin-b/
│   │   └── plugin-specific-notes.md
│   └── shared-library/
└── package.json
```

**Use when:** Plugins share significant code/architecture

### Option 2: Per-Package Docs
```
monorepo/
├── packages/
│   ├── plugin-a/
│   │   ├── internal-docs/       # Full docs for plugin-a
│   │   │   ├── README.md
│   │   │   └── ...
│   │   └── plugin-a.php
│   ├── plugin-b/
│   │   ├── internal-docs/       # Full docs for plugin-b
│   │   └── plugin-b.php
└── README.md                    # Monorepo overview
```

**Use when:** Plugins are independent, minimal code sharing

### Option 3: Hybrid Approach
```
monorepo/
├── internal-docs/               # Monorepo-level docs
│   ├── README.md               # Monorepo overview
│   ├── architecture.md         # Shared architecture
│   ├── coding-standards.md     # Shared standards
│   └── packages/
│       ├── plugin-a.md         # Plugin-specific details
│       └── plugin-b.md
├── packages/
│   ├── plugin-a/
│   └── plugin-b/
```

**Use when:** Want single documentation location but need plugin-specific details

**Recommendation:** Ask user which approach fits their workflow best.

---

## No Git Repository

**Scenario:** Project doesn't use git (Subversion, Mercurial, or no VCS).

**Challenge:** Worktree workflow requires git.

**Solutions:**

### For SVN/Mercurial
1. Initialize git separately for documentation workflow:
   ```bash
   git init
   git add internal-docs/
   git commit -m "docs: initialize internal documentation"
   ```

2. Keep VCS history in original system
3. Use git only for documentation PRs
4. Optional: Setup git-svn bridge

### For No VCS
1. **Strongly recommend** initializing git:
   ```bash
   git init
   git add .
   git commit -m "chore: initial commit"
   ```

2. If user refuses git:
   - Skip worktree workflow
   - Create docs directly in main directory
   - Use timestamps for versioning: `internal-docs-2026-02-07/`
   - Warn user this is not recommended

**Recommendation:** Spend time explaining git benefits before proceeding without it.

---

## Private/Proprietary Plugins

**Scenario:** Plugin is closed-source, proprietary, or under NDA.

**Challenge:** Can't use public repositories, public PR templates reference open-source norms.

**Solutions:**

1. **Use private Git hosting:**
   - GitHub private repos
   - GitLab self-hosted
   - Bitbucket private repos
   - Company internal GitLab/Gitea

2. **Adapt PR templates:**
   - Remove references to "contributors"
   - Change license references
   - Update team-specific workflows

3. **Scrub examples:**
   - Don't include proprietary business logic in examples
   - Use generic names instead of client names
   - Anonymize sensitive data in screenshots

4. **Access control:**
   - Document who can access internal-docs
   - Add to .gitignore if needed: `internal-docs/confidential/`
   - Consider encrypting sensitive sections

**Documentation restrictions:**
- ✅ Architecture, coding standards, onboarding → Safe to document
- ⚠️ Business logic, algorithms → Check with legal/management
- ❌ Client data, API keys, trade secrets → Never document

---

## Legacy Codebases

**Scenario:** Old codebase (PHP 5.x, jQuery 1.x, no modern tooling).

**Challenge:** Discovery strategies assume modern practices.

**Solutions:**

1. **Adapt scanning strategy:**
   - Look for legacy patterns:
     ```
     global $wpdb;
     $wpdb->query()  // vs prepared statements
     $_GET/$_POST directly  // vs sanitization
     ```

   - Document legacy patterns in `coding-standards.md`:
     > **Legacy Note:** This codebase uses direct `$wpdb->query()` calls.
     > New code should use prepared statements.

2. **Document modernization path:**
   - Create `modernization-roadmap.md`
   - List technical debt items
   - Prioritize refactoring efforts

3. **Adjust expectations:**
   - Documentation may reveal more problems than solutions
   - Focus on "what is" vs. "what should be"
   - Use docs as foundation for improvement plan

**Template adjustment:**
Add "Legacy Considerations" section to relevant docs:
```markdown
## Legacy Considerations

This codebase was built in 2015 and uses older PHP/JS patterns:
- PHP 5.6 (not 7.x/8.x)
- jQuery 1.11 (not modern React/Vue)
- Direct database queries (not ORM)
- Global variables (not dependency injection)

**When adding new code:** Follow modern standards in `coding-standards.md`.
**When modifying old code:** Match existing style, note tech debt.
```

---

## Multilingual Projects

**Scenario:** Project supports multiple human languages (i18n).

**Challenge:** Should docs be translated? Which language is primary?

**Solutions:**

### Option 1: English-Only Internal Docs (Recommended)
- Internal docs in English (de facto developer language)
- User-facing docs can be multilingual
- Rationale: Keeps maintenance simple, most devs read English

### Option 2: Translated Internal Docs
```
internal-docs/
├── en/          # English (primary)
│   ├── README.md
│   └── ...
├── es/          # Spanish
│   ├── README.md
│   └── ...
└── fr/          # French
    └── ...
```

**When to translate:**
- Team is entirely non-English speaking
- Company policy requires multilingual docs
- Developer onboarding in local language critical

**Maintenance burden:** Each translated doc must be kept in sync. Use automation or hire translators.

---

## Multiple Build Systems

**Scenario:** Project uses Grunt + webpack, or npm + Composer + custom scripts.

**Challenge:** Must exclude docs from ALL build processes.

**Solutions:**

1. **Check all build tools:**
   ```bash
   # Find all build configs
   ls Gruntfile.js gulpfile.js webpack.config.js rollup.config.js
   ```

2. **Update each independently:**
   - Grunt: `copy.exclude` patterns
   - Gulp: `gulp.src()` ignore patterns
   - Webpack: `CopyWebpackPlugin` exclude
   - Rollup: `rollup-plugin-copy` exclude
   - Custom scripts: `rsync --exclude` or `find ! -path`

3. **Test each build method:**
   ```bash
   npm run build
   npm run build:prod
   composer install --no-dev
   grunt release
   ```

4. **Document in maintenance.md:**
   > **Build System Note:** This project uses 3 build systems:
   > 1. webpack for JS bundling
   > 2. Grunt for release packaging
   > 3. Composer for PHP autoloading
   >
   > internal-docs/ is excluded from all three. See `.distignore`,
   > `Gruntfile.js:excludes`, and `webpack.config.js:exclude`.

---

## Distributed Teams

**Scenario:** Team spans multiple timezones, some members don't overlap.

**Challenge:** PR reviews delayed, asynchronous documentation work.

**Solutions:**

1. **Optimize for async:**
   - Extremely detailed PR descriptions
   - Screenshots/recordings for UI changes
   - Self-review checklist in PR template

2. **Documentation PR template:**
   ```markdown
   ## Documentation Changes

   **What changed:** [Detailed description]
   **Why:** [Motivation]
   **Validated:** [How you verified accuracy]
   **Reviewed by:** [Tag team members for async review]

   **Self-Review Checklist:**
   - [ ] All 13 docs present
   - [ ] No broken links
   - [ ] No secrets committed
   - [ ] Build exclusions verified
   - [ ] Followed team's style guide
   ```

3. **Async review guidelines:**
   - Response SLA: 24 hours
   - Auto-merge if approved by 2+ reviewers
   - Use GitHub suggestions for quick fixes

---

## Confidential/NDA Projects

**Scenario:** Project under strict NDA, can't mention client name or details.

**Challenge:** Examples and documentation might leak confidential info.

**Solutions:**

1. **Anonymize everything:**
   - Client name → "Client A" or "Partner"
   - Product name → "The Product" or "System"
   - Features → Generic descriptions

2. **Example transformation:**
   ```markdown
   # ❌ BAD (exposes client)
   ## Architecture

   This plugin integrates with Acme Corp's proprietary BigData system
   to analyze customer purchase patterns for their retail platform.

   # ✅ GOOD (anonymized)
   ## Architecture

   This plugin integrates with a third-party data analysis system
   to process transaction data for e-commerce applications.
   ```

3. **Access control:**
   - Repository: Private only
   - internal-docs/: Restricted to core team
   - Consider: `internal-docs/confidential/` with stricter access

4. **Legal review:**
   - Have legal team review docs before sharing externally
   - Add disclaimer:
     > **Confidential:** This documentation contains proprietary
     > information. Distribution outside [Company] is prohibited.

---

## Partially Documented Projects

**Scenario:** Some internal docs already exist, but incomplete or outdated.

**Challenge:** Update vs. rewrite? Preserve history?

**Solutions:**

### Assess Current State
```bash
# Check what docs exist
ls internal-docs/

# Check staleness
git log --oneline --all -- internal-docs/
```

### Option 1: Incremental Update
- Add "What changed since last update" to each doc
- Update only sections affected by recent code changes
- Preserve existing good documentation

### Option 2: Fresh Start
- Archive old docs: `mv internal-docs/ internal-docs-archived/`
- Start from scratch with current skill version
- Reference old docs for historical context

### Option 3: Hybrid
- Keep well-maintained docs (README, architecture)
- Regenerate stale docs (APIs, codebase-map)
- Document decision in maintenance.md

**Recommendation:**
- **< 6 months old:** Incremental update
- **6-12 months old:** Hybrid approach
- **> 12 months old or major refactor:** Fresh start

---

## Non-Standard Folder Structures

**Scenario:** Project doesn't follow typical WordPress plugin structure.

**Challenge:** Discovery strategies assume standard locations.

**Solutions:**

### Custom Structure Example
```
weird-plugin/
├── app/                  # PHP (not "inc/")
│   ├── Controllers/
│   └── Models/
├── resources/            # Assets (not "assets/")
│   ├── js/
│   └── css/
├── tests/
└── bootstrap.php         # Main file (not "plugin-name.php")
```

### Adaptation Strategy

1. **Ask user about structure early:**
   ```
   I notice your project doesn't follow the typical WordPress plugin
   structure. Can you clarify:
   - Where is PHP backend code? (I see "app/" instead of "inc/")
   - Where are frontend assets? (I see "resources/" instead of "assets/")
   - What's the main entry point? (bootstrap.php?)
   ```

2. **Document the structure prominently:**
   In `codebase-map.md`, start with:
   > **Note:** This project uses a custom folder structure that
   > differs from typical WordPress plugins.

3. **Adjust discovery patterns:**
   ```javascript
   // Instead of hardcoded "inc/"
   const phpDirs = ['app/', 'src/', 'lib/', 'includes/'];

   // Check which exist
   phpDirs.forEach(dir => {
     if (exists(dir)) {
       // Scan this directory
     }
   });
   ```

---

## Best Practices for Edge Cases

1. **Ask, don't assume:** When structure is non-standard, ask user to clarify

2. **Document deviations:** Clearly note any non-standard practices in docs

3. **Adapt, don't force:** Fit documentation to project, not vice versa

4. **Warn about risks:** If edge case creates risks (no VCS, etc.), warn user

5. **Preserve context:** Document WHY things are non-standard (legacy, requirements, etc.)

---

## When to Decline

**Scenarios where this skill may not be appropriate:**

1. **No version control + user refuses to adopt**
   - Can't guarantee safety without VCS
   - Recommendation: Help user set up git first

2. **Project is temporary/prototype**
   - Internal docs are overkill for throwaway code
   - Recommendation: Suggest lightweight README only

3. **User wants auto-generated docs only**
   - This skill creates human-authored docs
   - Recommendation: Use phpDocumentor, JSDoc, etc. instead

4. **Project is <  100 lines of code**
   - Too small to warrant 13 documentation files
   - Recommendation: Suggest comprehensive README only

5. **Legal restrictions prevent documentation**
   - Some contracts prohibit documenting code
   - Recommendation: Verify with legal before proceeding

---

## Related Documentation

- [SKILL.md](../SKILL.md) - Main workflow
- [troubleshooting.md template](doc-templates.md#troubleshootingmd-template-structure) - Problem resolution
- [faq.md template](doc-templates.md#faqmd-template-structure) - Common questions
- [scanning-strategy.md](scanning-strategy.md) - Discovery procedures
