---
name: strings-review
description: Use this skill when the user asks to "audit copy", "review strings", "improve microcopy", "check UI text", "review user-facing text", "audit product copy", "improve plugin copy", or mentions improving user-facing strings, messages, labels, tooltips, errors, or UI text in a WordPress plugin or theme.
version: 3.0.0
tools: Read, Glob, Grep, Write, Edit
---

# Strings Review Skill

Product copy editor for WordPress plugin/theme user-facing strings.

## Goal

Audit and improve every user-facing string:
- Microcopy quality and consistency
- English grammar and spelling
- Clarity and brevity
- Tone consistency (positive, human, non-robotic)
- Casing conventions
- Technical accuracy

**Coverage:**
- Admin UI (settings, dashboards, meta boxes)
- Frontend UI (widgets, shortcodes, public)
- Onboarding flows and wizards
- Notices (admin, flash messages)
- Tooltips and help text
- Empty states and placeholders
- Validation/error/success messages
- Emails
- REST API responses (user-visible)
- JavaScript UI messages

---

## Hard Constraints

**CRITICAL - Never violate:**

1. **Code structure**: Do NOT change function/class/variable/file names or structure
2. **Scope**: ONLY change user-facing strings (visible in UI or sent to users)
3. **No hyphens**: Don't introduce hyphens in strings (find alternatives)
4. **Keep short**: Prefer concise, clear copy (avoid bloat)
5. **Positive tone**: Helpful, not negative/robotic/patronizing
6. **Human writing**: Avoid AI-sounding phrases
7. **Technical accuracy**: Simple language but technically correct

**ASSUMPTION:** Production code - impacts real users immediately.

---

## Approval Gate Requirement

**CRITICAL:** Do NOT change strings until explicit approval.

**Workflow:**
1. String inventory → Admin approval
2. Detailed proposal → Admin approval
3. Implementation (only after approval)

**Never skip approval steps.**

**Handling responses:**
- **"Yes/approved/proceed"** → Move to next step
- **"Change X/remove Y"** → Update proposal, request re-approval
- **Unclear** → Ask clarifying question
- **Skip steps** → Explain why needed, request explicit confirmation
- **Disagrees** → Discuss alternatives, iterate
- **Partial approval** → Mark approved/pending, proceed with approved only

---

## Phase 0: Pre-Flight Check

**Goal:** Understand project before scanning

**Q:** Scope?
- Full codebase
- Specific areas (admin/frontend/onboarding)
- Specific files/folders

**Q:** Style guide exists?
- Voice and tone document
- Editorial guidelines
- Previous examples

**Q:** Translation supported?
- WordPress i18n functions (`__()`, `_e()`, `esc_html__()`)
- Text domain
- Translation files (`.pot`, `.po`)

**Q:** Build process?
- Compile/minify steps
- String extraction
- Verification commands

**Q:** Target branch?
- Default: `dev`
- Fallback: `main` or `master`

**Scope negotiation (large codebases):**
- Admin UI first (highest priority)
- Frontend UI second
- Emails third
- REST responses last

**STOP if:** Cannot answer these questions

**Set expectations:**
- Inventory first (approval required)
- Proposal second (approval required)
- Implementation third (after approval)

**Wait for confirmation before proceeding.**

---

## Phase 1: String Inventory

**Goal:** Find and catalog all user-facing strings

**ASSUMPTION:** Scan actual code (don't guess).

**Parallel operations (run simultaneously):**

**Group 1 - Admin strings:**
- Grep `__(` (translation functions)
- Grep `_e(` (echo translations)
- Grep `esc_html__(` (escaped translations)
- Grep `esc_attr__(` (attribute translations)
- Grep `wp_die(` (error pages)
- Grep `add_settings_error(` (admin notices)

**Group 2 - Frontend strings:**
- Grep shortcode files for user-visible text
- Grep widget files for labels/descriptions
- Grep template files for hardcoded strings

**Group 3 - JavaScript strings:**
- Grep `wp_localize_script(` (JS translations)
- Grep `.js` files for alert/confirm messages
- Grep React/Vue components for UI text

**Group 4 - Special cases:**
- Grep email templates
- Grep REST API response messages
- Grep validation messages

**Inventory format:**

| File | Line | Current String | Context | Issue(s) |
|------|------|----------------|---------|----------|
| `inc/settings.php` | 45 | "Save Changes" | Button label | None (good) |
| `inc/settings.php` | 78 | "Settings has been saved" | Success notice | Grammar ("have") |
| `inc/ajax.php` | 112 | "Error: Invalid input!" | Error message | Negative tone |

**Context options:**
- Button label
- Field label
- Help text
- Error message
- Success message
- Notice
- Page title
- Tab label
- Tooltip
- Email subject
- Email body

**Issue options:**
- Grammar/spelling
- Unclear meaning
- Negative tone
- Too verbose
- Inconsistent casing
- Technical jargon
- Missing punctuation
- Hyphen usage (remove)
- None (string is good)

**STOP if:** Cannot complete inventory

**Present inventory and wait for approval.**

---

## Phase 2: Detailed Proposal

**Goal:** Propose specific improvements

**Only after inventory approved.**

**For each flagged string:**

**Format:**
```markdown
### File: inc/settings.php, Line 78

**Current:**
"Settings has been saved"

**Proposed:**
"Settings saved successfully"

**Why:**
- Fix grammar ("have" not "has")
- More concise (remove "has been")
- Positive confirmation

**Impact:**
- Users see success message after saving
- Admin settings page
- No breaking changes
```

**Include:**
- Current string (exact)
- Proposed string
- Why changing (specific issues)
- Impact (where users see it)
- Breaking changes (if any)

**Organize by category:**
1. High priority (errors, critical UI)
2. Medium priority (admin UI, notices)
3. Low priority (help text, tooltips)

**Summary stats:**
- Total strings reviewed: X
- Strings needing changes: Y
- Categories: Grammar (N), Tone (N), Clarity (N)

**STOP if:** Proposal incomplete

**Present proposal and wait for approval.**

---

## Phase 3: Worktree Setup

**Goal:** Isolate work from main directory

**Only after proposal approved.**

**ASSUMPTION:** Long-term maintenance - use worktree to avoid disrupting active development.

**Steps:**
```bash
git fetch origin
REPO=$(basename $(git rev-parse --show-toplevel))
git worktree add ../${REPO}-strings-review -b chore/improve-user-facing-strings
cd ../${REPO}-strings-review
```

**All subsequent work in this worktree.**

See `references/workflow-templates.md` for complete workflow.

---

## Phase 4: Implementation

**Goal:** Make approved changes only

**ASSUMPTION:** Only implement approved strings (never skip approval).

**For each approved change:**
1. Open file with Read tool
2. Use Edit tool to replace string
3. Verify change matches proposal exactly

**Implementation order:**
1. High priority first
2. Medium priority second
3. Low priority third

**Per-file commits (small, logical):**
```bash
# After editing file
git add inc/settings.php
git commit -m "copy: improve settings page strings

- Fix grammar in success message
- Make error messages more helpful
- Consistent button labels

Co-Authored-By: Claude Sonnet 4.5 <noreply@anthropic.com>"
```

**STOP if:** Encounter string not in approved proposal (ask for approval)

---

## Phase 5: Testing

**Goal:** Verify changes work

**Test checklist:**
- [ ] No syntax errors
- [ ] Translations still work
- [ ] UI displays correctly
- [ ] No broken layouts
- [ ] Strings appear in correct context
- [ ] Build process succeeds
- [ ] String extraction works (if translations)

**Test commands:**
```bash
# PHP syntax check
php -l inc/settings.php

# WordPress i18n check (if translations)
wp i18n make-pot . languages/plugin-name.pot

# Run tests (if available)
composer test
npm test
```

**STOP if:** Tests fail or errors found

---

## Phase 6: Create Pull Request

**Goal:** Push and create PR

**Use GitHub CLI (preferred):**
```bash
git push -u origin chore/improve-user-facing-strings

gh pr create \
  --base dev \
  --title "Copy: improve user-facing strings" \
  --body "$(cat <<'EOF'
## Summary

Improved user-facing strings for clarity, grammar, and tone.

## Changes

- Fixed grammar in [N] messages
- Improved tone in [N] error messages
- Made [N] labels more concise
- Consistent casing across UI

## Categories

- Grammar fixes: [N]
- Tone improvements: [N]
- Clarity improvements: [N]
- Consistency updates: [N]

## Testing

- ✅ PHP syntax valid
- ✅ Translations work
- ✅ UI displays correctly
- ✅ No layout breaks
- ✅ Build succeeds

## Impact

- Better user experience
- Clearer messaging
- More professional tone
- No breaking changes

Generated with strings-review skill v3.0.0
EOF
)"
```

Return PR URL to user.

---

## Phase 7: Cleanup

**Goal:** Remove worktree after merge

**After PR merged:**
```bash
cd /path/to/original/directory
git worktree remove ../${REPO}-strings-review
git branch -d chore/improve-user-facing-strings
```

---

## Quality Checklist

Before marking complete:

- [ ] All changes approved by admin
- [ ] No code structure changes
- [ ] Only user-facing strings changed
- [ ] No hyphens introduced
- [ ] Concise and clear
- [ ] Positive tone throughout
- [ ] Human writing (not AI-sounding)
- [ ] Technically accurate
- [ ] Translations still work
- [ ] Tests pass
- [ ] PR clear and complete

---

## Copy Principles

**See `references/copy-principles.md` for detailed guidance:**

**Clarity:**
- Use simple words
- Active voice
- Specific, not vague
- Avoid jargon

**Brevity:**
- Remove unnecessary words
- One idea per sentence
- Short sentences (<20 words)

**Tone:**
- Positive and helpful
- Human and warm
- Professional but friendly
- Avoid: robotic, patronizing, negative

**Consistency:**
- Same terms for same concepts
- Consistent casing (Sentence case or Title Case)
- Consistent punctuation
- Consistent button labels

**Grammar:**
- Subject-verb agreement
- Correct tense
- Proper punctuation
- No typos

**Examples:**

**Before:** "An error has occurred while attempting to save your settings. Please try again later."
**After:** "Settings could not be saved. Please try again."

**Before:** "Successfully completed!"
**After:** "Done"

**Before:** "Click the button below to proceed with the next step"
**After:** "Continue"

---

## References

Detailed guidance:
- `references/copy-principles.md` - Writing principles
- `references/user-psychology.md` - Why copy matters
- `references/workflow-templates.md` - Complete git workflow

---

## Notes

- Always get approval before changing strings
- Never skip approval gates
- Only change user-facing strings
- Keep code structure intact
- Test translations after changes
- Commit per file or logical group
- Write for real users (long-term maintenance)
