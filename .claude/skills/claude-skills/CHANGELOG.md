# Changelog

All notable changes to the Claude Skills Repository will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased]

### Planned
- API Design skill for REST API security patterns
- Performance Optimization skill for WordPress
- Database Migration skill for safe schema changes
- Release Management skill for WordPress.org and SureCart

---

## Repository Versions

### [1.2.0] - 2026-02-07

#### Changed
- **Added Parallel Safe Git Workflow to All Skills**
  - All skills now use git worktrees to isolate work from main working directory
  - Standardized branch naming conventions (chore/, fix/, feat/) across all skills
  - Added commit and PR best practices to all code-modifying skills
  - Primary working directory remains untouched during skill execution
  - Enables parallel development without interference

#### Skills Updated
- **Security Fix Skill**: v2.0.0 → v2.1.0
  - Added Git Workflow section after Operating Principles
  - Added workflow reference in Phase 6: Implementation

- **Security Audit Skill**: v1.3.0 → v1.4.0
  - Added Git Workflow section after Overview
  - Applies when audit leads to implementing fixes

- **Strings Review Skill**: v2.0.0 → v2.1.0
  - Added Git Workflow section after Hard Constraints
  - Added workflow reference in Step 3: Implementation

#### Technical Details
- Git workflow includes:
  - Worktree setup with proper base branch detection (dev > main)
  - Sibling folder worktree creation pattern: `../<repo-name>-<task-name>`
  - Required PR description format (what/why/how/compatibility/follow-up)
  - Cleanup instructions with explicit worktree preservation
  - All changes happen in isolation without affecting main directory

---

### [1.1.0] - 2026-02-07

#### Added
- **Security Audit Skill v1.3.0**
  - Comprehensive 7-phase security audit workflow
  - Multi-auditor perspective verification (3 expert perspectives)
  - Adaptive auditing based on code type (plugin/theme/custom)
  - GitHub-ready security issue generation
  - CVSS severity scoring
  - Evidence collection with reproduction steps
  - Phased remediation plans (P0/P1/P2/P3)
  - False positive filtering for WordPress conventions
  - Attack surface mapping
  - Total: 2,754 lines, 251KB, 3 guides, 1 example

#### Changed
- Updated main README with security-audit skill details
- Repository now includes 2 stable skills (security-fix + security-audit)

#### Metrics
- Total repository skills: 1 → 2
- Combined skill size: 336KB → 587KB (+251KB)

---

### [1.0.0] - 2026-02-07

#### Added
- **Repository Infrastructure**
  - Multi-skill repository structure
  - Comprehensive README with quick start guide
  - Contributing guidelines for multi-skill contributions
  - MIT License (Brainstorm Force)
  - Documentation directory structure
  - Skill development guide

#### Skills Included

**Security Fix Skill v2.0.0**
- 10-phase security fix workflow
- CVSS v3.1 scoring and risk assessment
- Defense in depth implementation
- Quality gates and decision matrix
- 4 professional deliverable templates
- 14 comprehensive reference guides
- Process metrics and effectiveness tracking
- Security headers, rate limiting, logging patterns
- WordPress.org compliance guide
- Post-deployment review phase
- Total: 1,118 lines, 336KB, 14 guides

---

## Security Fix Skill History

### [2.0.0] - 2026-02-07

#### Added

**Phase 5: Advanced Features**
- New `wordpress-org-compliance.md` reference guide (23KB)
  - Prefix requirements and naming conventions
  - Direct access prevention patterns
  - Third-party library vetting checklist
  - Uninstall cleanup procedures
  - Internationalization security
  - Complete WordPress.org submission compliance

- New `security-headers.md` reference guide (17KB)
  - Content-Security-Policy (CSP) implementation
  - X-Frame-Options for clickjacking protection
  - X-Content-Type-Options for MIME sniffing prevention
  - Strict-Transport-Security (HSTS) for HTTPS enforcement
  - Referrer-Policy for privacy
  - Permissions-Policy for feature control
  - Complete implementation examples (PHP, .htaccess, Nginx)

- New `rate-limiting.md` reference guide (11KB)
  - Login attempt rate limiting
  - REST API rate limiting (per-user and per-IP)
  - AJAX handler rate limiting
  - Form submission throttling
  - Password reset rate limiting
  - Token bucket algorithm implementation
  - Rate limit response headers

- New `security-logging.md` reference guide (7KB)
  - What to log (and what NOT to log)
  - GDPR-compliant logging patterns
  - Log rotation and cleanup
  - Security event monitoring and alerts
  - Privacy considerations

- **Phase 8: Post-Deployment Review**
  - Effectiveness check (7 days after deployment)
  - Metrics review and analysis
  - Process reflection and retrospectives
  - Knowledge capture for future improvements

#### Changed
- Updated Quick Reference from 9-phase to 10-phase workflow
- Enhanced workflow now includes post-deployment review
- SKILL.md expanded to 1,118 lines (+57 lines from v1.3.0)

#### Metrics
- Total skill size: 276KB → 336KB (+60KB)
- Reference guides: 10 → 14 (+4 new guides)
- Workflow phases: 9 → 10 (+1 phase)

---

### [1.3.0] - 2026-02-07

#### Added

**Phase 4: Process Excellence**
- Exit criteria checklists for Phases 0.5, 3, and 5
- Decision matrix with weighted scoring system in Phase 4
  - Security effectiveness (2x weight)
  - Backwards compatibility (1x)
  - Code maintainability (1x)
  - Implementation simplicity (1x)
  - Automatic decision rules

- **Deliverable Templates** (4 professional templates)
  - `security-fix-summary.md` (5.5KB) - Complete fix documentation
  - `security-validation-steps.md` (10KB) - Detailed testing procedures
  - `regression-test-checklist.md` (7.8KB) - Functional testing
  - `security-advisory.md` (8.3KB) - Public disclosure template

- Progress reporting system
  - Phase start announcements
  - Progress updates for long-running phases
  - Phase completion summaries
  - TodoWrite integration for real-time tracking

- `process-metrics.md` reference guide (10KB)
  - Time metrics (per-phase duration tracking)
  - Scope metrics (files changed, lines modified)
  - Quality metrics (rework iterations, failures)
  - Complexity metrics (CVSS, integration points)
  - CSV template for metrics collection
  - Analysis guidance and benchmarks

#### Changed
- SKILL.md expanded to 1,061 lines (+159 lines from v1.2.0)
- Updated Quick Reference to reflect all improvements

#### Metrics
- Total skill size: 216KB → 276KB (+60KB)
- Reference guides: 9 → 10 (+1 guide)
- New: 4 professional templates (32KB)

---

### [1.2.0] - 2026-02-07

#### Added

**Phase 3: Security Best Practices**
- **Phase 0.5: Risk Assessment (CVSS Scoring)**
  - Added between Phase 1 and Phase 2
  - Complete CVSS v3.1 base metrics evaluation
  - Severity classification (Critical/High/Medium/Low)
  - Response timeline determination
  - New `cvss-scoring.md` reference guide (15KB)

- **Phase 6.5: Security Validation**
  - Added between Phase 6 and Phase 7
  - Mandatory validation before deliverables
  - Comprehensive testing procedures
  - New `security-testing.md` reference guide (19KB)
  - 10+ test categories with examples

- Defense in Depth strategy
  - New `defense-in-depth.md` reference guide (21KB)
  - 7-layer security model documentation
  - Integrated into Phase 6 implementation
  - Added as 6th Operating Principle

#### Changed
- Workflow expanded from 7 phases to 9 phases
- Updated Quick Reference section
- SKILL.md expanded to 902 lines (+221 lines from v1.1.0)

#### Enhanced
- Phase 6 now includes explicit defense-in-depth checklist
- All Quality Gates now reference defense-in-depth requirements

#### Metrics
- Total skill size: 129KB → 216KB (+87KB)
- Reference guides: 6 → 9 (+3 major guides)

---

### [1.1.0] - 2026-02-06

#### Added

**Phase 1: Critical Fixes**
- TL;DR Quick Reference section at top of SKILL.md
  - 7-phase workflow overview
  - Key principles summary
  - Reference files listing

- **3 Quality Gates** (mandatory user confirmation checkpoints)
  - Quality Gate 1: After Phase 2 (user confirms understanding)
  - Quality Gate 2: After Phase 4 (user approves approach)
  - Quality Gate 3: After Phase 6 (self-check before delivery)

- Error Recovery procedures (5 scenarios)
  - Scenario 1: Phase 3 finds no vulnerable code
  - Scenario 2: Peer review reveals fatal flaw
  - Scenario 3: Implementation breaks existing functionality
  - Scenario 4: User rejects recommended approach
  - Scenario 5: Cannot reproduce vulnerability

**Phase 2: Modern WordPress Coverage**
- New `gutenberg-security.md` reference guide (15KB)
  - Block attribute sanitization
  - Server-side render callback security
  - Dynamic block patterns
  - Block bindings API (WordPress 6.5+)
  - RichText component XSS prevention
  - InnerBlocks security

- New `multisite-security.md` reference guide (17KB)
  - Super admin vs admin capabilities
  - Network-wide capabilities
  - `switch_to_blog()` security patterns
  - Blog switching authorization
  - Network option security

- Moved WordPress patterns to separate reference file
  - Created `wordpress-patterns.md` (18KB)
  - Moved 136 lines of code examples from main SKILL.md
  - Corrected all examples to include `wp_unslash()` and `isset()`
  - Main SKILL.md reduced from 509 to ~373 lines

#### Changed
- Updated frontmatter
  - Added `TodoWrite` and `WebFetch` to tools
  - Expanded description with 15+ new trigger phrases
  - Version bumped to 1.1.0

- Enhanced Phase 3 with integration points
  - Added Gutenberg blocks scanning
  - Added multisite-specific checks
  - Added block patterns security

#### Fixed
- All code examples now include `wp_unslash()` before sanitization
- All examples include `isset()` checks before array access
- REST API examples use proper method constants
- Added `$wpdb->esc_like()` example

#### Metrics
- SKILL.md: 509 lines → 681 lines
- Total skill size: ~50KB → 129KB
- Reference guides: 3 → 6

---

### [1.0.0] - 2026-02-06

#### Added
- Initial release of WordPress Security Fix Skill
- 7-phase workflow
  1. Initial Request
  2. Triage and Understanding
  3. Evidence-Driven Codebase Scan
  4. Solution Options and Tradeoffs
  5. Simulated Peer Review
  6. Implementation
  7. Deliverables

- Operating Principles
  - Backwards compatibility first
  - WordPress native patterns
  - Conservative scope
  - Document everything
  - Test thoroughly

- Initial reference files
  - `wp-security-checklist.md` - OWASP Top 10 mapping
  - `common-vulnerabilities.md` - Common WordPress vulnerability patterns
  - `surerank-patterns.md` - Project-specific patterns (optional)

- WordPress Security Patterns section
  - Authentication & Authorization
  - CSRF Protection (Nonces)
  - Input Sanitization
  - Output Escaping
  - SQL Query Safety
  - REST API Security
  - Admin AJAX Security

#### Metrics
- SKILL.md: 509 lines
- Total skill size: ~50KB
- Reference guides: 3

---

## Security Audit Skill History

### [1.3.0] - 2026-02-07

#### Added
- Initial public release in multi-skill repository
- Complete 7-phase audit workflow
- Multi-auditor perspective verification system
- Adaptive auditing based on code type detection
- GitHub issue generation with templates
- CVSS severity scoring integration
- Evidence collection with cURL commands
- Phased remediation planning (P0/P1/P2/P3)

#### Features
- **3 Reference Guides** (135KB)
  - `audit-categories.md` - 15 security audit categories
  - `wp-attack-surface.md` - WordPress attack surfaces
  - `github-issue-template.md` - Issue templates
- **1 Example** (31KB)
  - `sample-audit-report.md` - Complete audit walkthrough

#### Metrics
- SKILL.md: 2,754 lines
- Total skill size: 251KB
- Reference guides: 3
- Example reports: 1

---

## Version History Summary

### Repository Versions
| Version | Date | Skills | Description |
|---------|------|--------|-------------|
| 1.1.0 | 2026-02-07 | 2 | Added security-audit skill |
| 1.0.0 | 2026-02-07 | 1 | Initial multi-skill repository |

### Security Fix Skill Versions
| Version | Date | Phases | Lines | Size | Guides | Key Features |
|---------|------|--------|-------|------|--------|-----------------|
| 1.0.0 | 2026-02-06 | 7 | 509 | 50KB | 3 | Initial release |
| 1.1.0 | 2026-02-06 | 7 | 681 | 129KB | 6 | Quality gates, modern WP |
| 1.2.0 | 2026-02-07 | 9 | 902 | 216KB | 9 | CVSS, testing, defense in depth |
| 1.3.0 | 2026-02-07 | 9 | 1,061 | 276KB | 10 | Process excellence, templates |
| 2.0.0 | 2026-02-07 | 10 | 1,118 | 336KB | 14 | Advanced features, Phase 8 |

### Security Audit Skill Versions
| Version | Date | Phases | Lines | Size | Guides | Key Features |
|---------|------|--------|-------|------|--------|-----------------|
| 1.3.0 | 2026-02-07 | 7 | 2,754 | 251KB | 3 | Multi-auditor, adaptive, GitHub integration |

---

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines on contributing to this project.

---

## Links

- [Repository](https://github.com/brainstormforce/claude-skills)
- [Issues](https://github.com/brainstormforce/claude-skills/issues)
- [Discussions](https://github.com/brainstormforce/claude-skills/discussions)
- [Security Policy](SECURITY.md)

---

[Unreleased]: https://github.com/brainstormforce/claude-skills/compare/v1.1.0...HEAD
[1.1.0]: https://github.com/brainstormforce/claude-skills/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/brainstormforce/claude-skills/releases/tag/v1.0.0
