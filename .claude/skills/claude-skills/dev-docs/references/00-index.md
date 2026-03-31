# Documentation Index

> Complete navigation guide for the dev-docs skill
> Last updated: 2026-02-07

## Quick Navigation

### Core Documentation
| File | Purpose | Keywords |
|------|---------|----------|
| [SKILL.md](../SKILL.md) | Main skill definition and workflow | workflow, phases, core process |
| [git-workflow.md](git-workflow.md) | Comprehensive git worktree workflow | worktree, branches, commits, PR |
| [doc-templates.md](doc-templates.md) | Templates for all 9 documentation files | templates, structure, format |
| [scanning-strategy.md](scanning-strategy.md) | Codebase discovery and analysis | discovery, scanning, patterns |
| [packaging-exclusions.md](packaging-exclusions.md) | Build exclusion patterns | release, build, exclude, distignore |

### Examples
| File | Purpose | Keywords |
|------|---------|----------|
| [sample-architecture.md](../examples/sample-architecture.md) | Example architecture documentation | architecture, components, flow |
| [sample-codebase-map.md](../examples/sample-codebase-map.md) | Example codebase map | folders, files, organization |

### Scripts
| File | Purpose | Keywords |
|------|---------|----------|
| [update-internal-docs.sh](../scripts/update-internal-docs.sh) | Automation script for doc updates | automation, updates, script |

---

## Reading Paths by Audience

### 🆕 First-Time Users
**Goal:** Understand what this skill does and how to use it

1. Start: [SKILL.md](../SKILL.md) - Overview and core workflow
2. Essential: [git-workflow.md](git-workflow.md) - Git worktree setup
3. Reference: [doc-templates.md](doc-templates.md) - What docs will be created
4. Example: [sample-architecture.md](../examples/sample-architecture.md) - See output quality

### 🔧 Technical Implementers
**Goal:** Understand technical details and edge cases

1. Core: [SKILL.md](../SKILL.md) - Full workflow
2. Critical: [git-workflow.md](git-workflow.md) - Worktree details and troubleshooting
3. Deep dive: [scanning-strategy.md](scanning-strategy.md) - How to analyze codebases
4. Build: [packaging-exclusions.md](packaging-exclusions.md) - Exclusion mechanisms
5. Review: [update-internal-docs.sh](../scripts/update-internal-docs.sh) - Automation approach

### 🤖 AI Agents
**Goal:** Execute skill correctly and efficiently

1. **Before execution:** Read [SKILL.md](../SKILL.md) Phase 0-9 carefully
2. **During scanning:** Reference [scanning-strategy.md](scanning-strategy.md) for tool usage patterns
3. **When writing docs:** Use [doc-templates.md](doc-templates.md) as structure guide
4. **For git operations:** Follow [git-workflow.md](git-workflow.md) safety rules strictly
5. **For exclusions:** Apply patterns from [packaging-exclusions.md](packaging-exclusions.md)

**Critical:** Always validate with Phase 0 pre-flight checks before proceeding.

### 📚 Documentation Writers
**Goal:** Understand documentation structure and quality standards

1. Templates: [doc-templates.md](doc-templates.md) - All 9 doc types
2. Examples: [sample-architecture.md](../examples/sample-architecture.md) - Quality bar
3. Examples: [sample-codebase-map.md](../examples/sample-codebase-map.md) - Detail level
4. Context: [SKILL.md](../SKILL.md) - Content guidelines (Phase 4)

---

## Quick Task Lookup

### "How do I...?"

| Task | Reference | Section |
|------|-----------|---------|
| Set up a worktree | [git-workflow.md](git-workflow.md) | Step 4: Create Worktree |
| Find REST API endpoints | [scanning-strategy.md](scanning-strategy.md) | Phase 3: API Discovery |
| Exclude docs from build | [packaging-exclusions.md](packaging-exclusions.md) | All sections |
| Write architecture doc | [doc-templates.md](doc-templates.md) | architecture.md Template |
| Commit changes properly | [git-workflow.md](git-workflow.md) | Commit Best Practices |
| Create a pull request | [git-workflow.md](git-workflow.md) | Open a Pull Request |
| Update existing docs | [update-internal-docs.sh](../scripts/update-internal-docs.sh) | Script usage |
| Validate prerequisites | [SKILL.md](../SKILL.md) | Phase 0: Pre-Flight |
| Discover hooks/filters | [scanning-strategy.md](scanning-strategy.md) | Phase 3: Hooks and Filters |
| Clean up after merge | [git-workflow.md](git-workflow.md) | Cleanup section |

---

## Search Keywords

### By Concept

**Git Operations:**
- Worktree: [git-workflow.md](git-workflow.md)
- Branches: [git-workflow.md](git-workflow.md)
- Commits: [git-workflow.md](git-workflow.md)
- Pull requests: [git-workflow.md](git-workflow.md)
- Cleanup: [git-workflow.md](git-workflow.md)

**Codebase Discovery:**
- Scanning: [scanning-strategy.md](scanning-strategy.md)
- REST API: [scanning-strategy.md](scanning-strategy.md)
- Hooks: [scanning-strategy.md](scanning-strategy.md)
- Frontend: [scanning-strategy.md](scanning-strategy.md)
- Security: [scanning-strategy.md](scanning-strategy.md)

**Documentation:**
- Templates: [doc-templates.md](doc-templates.md)
- Architecture: [sample-architecture.md](../examples/sample-architecture.md)
- Codebase map: [sample-codebase-map.md](../examples/sample-codebase-map.md)
- Structure: [doc-templates.md](doc-templates.md)

**Build & Release:**
- Exclusions: [packaging-exclusions.md](packaging-exclusions.md)
- .distignore: [packaging-exclusions.md](packaging-exclusions.md)
- .gitattributes: [packaging-exclusions.md](packaging-exclusions.md)
- Webpack: [packaging-exclusions.md](packaging-exclusions.md)
- CI/CD: [packaging-exclusions.md](packaging-exclusions.md)

**Automation:**
- Scripts: [update-internal-docs.sh](../scripts/update-internal-docs.sh)
- Updates: [update-internal-docs.sh](../scripts/update-internal-docs.sh)

### By Tool

**Claude Code Tools:**
- Glob: [scanning-strategy.md](scanning-strategy.md) - File finding patterns
- Grep: [scanning-strategy.md](scanning-strategy.md) - Content search examples
- Read: [scanning-strategy.md](scanning-strategy.md) - File reading usage
- Bash: [git-workflow.md](git-workflow.md) - Git commands only

**External Tools:**
- GitHub CLI (gh): [git-workflow.md](git-workflow.md) - PR creation
- Git: [git-workflow.md](git-workflow.md) - All git operations

---

## Document Status

| File | Status | Last Major Update |
|------|--------|-------------------|
| SKILL.md | ✅ Current | 2026-02-07 |
| git-workflow.md | ✅ Current | 2026-02-07 |
| doc-templates.md | ✅ Current | 2026-02-06 |
| scanning-strategy.md | ✅ Current | 2026-02-07 |
| packaging-exclusions.md | ✅ Current | 2026-02-06 |
| sample-architecture.md | ✅ Current | 2026-02-06 |
| sample-codebase-map.md | ✅ Current | 2026-02-06 |
| update-internal-docs.sh | ✅ Current | 2026-02-06 |

---

## Contribution Guidelines

When updating skill documentation:

1. **Update this index** if you add/remove/rename files
2. **Update "Last Major Update"** dates when making significant changes
3. **Maintain keyword consistency** across documents
4. **Test all internal links** before committing
5. **Add new tasks** to "Quick Task Lookup" when adding features

---

## Version History

| Version | Date | Changes |
|---------|------|---------|
| 1.0.0 | 2026-02-06 | Initial skill creation with 8 core files |
| 1.1.0 | 2026-02-07 | Extracted git workflow to separate file |
| 1.2.0 | 2026-02-07 | Phase 1 improvements: tool usage fixes, time estimates, pre-flight validation, navigation system |

---

## Need Help?

**Can't find what you're looking for?**
1. Use `Ctrl+F` or `Cmd+F` to search this page
2. Check the [Quick Task Lookup](#quick-task-lookup) section
3. Browse by [audience path](#reading-paths-by-audience)
4. Search by [keyword](#search-keywords)

**Found an issue?**
- File a bug report with the dev-docs skill maintainer
- Include: what you were looking for, what you found instead, suggested fix
