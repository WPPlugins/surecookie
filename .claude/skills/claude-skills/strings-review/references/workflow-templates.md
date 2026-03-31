# Workflow Templates

This file provides exact templates for the string inventory and proposal outputs in the strings-review workflow.

## String Inventory Template

### Format Option 1: Markdown Table

Use for inventories with fewer than 100 strings.

```markdown
# String Inventory

Total strings: [NUMBER]

| String ID | Current Text | Context Tag | Screen/Feature | File Path | Code Reference | Translation Status | Notes |
|-----------|--------------|-------------|----------------|-----------|----------------|-------------------|-------|
| STR-001 | "Save Changes" | button | Settings > General | inc/admin/settings.php | render_settings_page():142 | translatable | None |
| STR-002 | "Enter your API key" | placeholder | Settings > API | inc/admin/settings.php | render_api_field():89 | translatable | None |
| STR-003 | "No posts found." | empty-state | Dashboard Widget | inc/widgets/recent-posts.php | render():234 | translatable | Duplicate appears in 3 places |
| ERR-001 | "An error occurred." | error | Post Edit Screen | inc/admin/post-meta.php | save_meta():156 | translatable | Generic error, not actionable |
| BTN-001 | "Click here" | button | Onboarding Wizard | assets/src/onboarding/Wizard.jsx | Step3 component:45 | translatable | Unclear action |
```

### Format Option 2: CSV

Use for inventories with 100+ strings. Output as code block with CSV content.

```csv
String ID,Current Text,Context Tag,Screen/Feature,File Path,Code Reference,Translation Status,Notes
STR-001,"Save Changes",button,Settings > General,inc/admin/settings.php,render_settings_page():142,translatable,None
STR-002,"Enter your API key",placeholder,Settings > API,inc/admin/settings.php,render_api_field():89,translatable,None
STR-003,"No posts found.",empty-state,Dashboard Widget,inc/widgets/recent-posts.php,render():234,translatable,Duplicate appears in 3 places
ERR-001,"An error occurred.",error,Post Edit Screen,inc/admin/post-meta.php,save_meta():156,translatable,Generic error not actionable
BTN-001,"Click here",button,Onboarding Wizard,assets/src/onboarding/Wizard.jsx,Step3 component:45,translatable,Unclear action
```

### Format Option 3: Grouped Markdown

Use for large inventories where grouping by feature area improves readability.

```markdown
# String Inventory

Total strings: [NUMBER]

## Settings Page (12 strings)

### Buttons
- **STR-001**: "Save Changes"
  - Context: button
  - File: inc/admin/settings.php:142
  - Translation: translatable
  - Notes: None

- **STR-002**: "Reset to Defaults"
  - Context: button
  - File: inc/admin/settings.php:156
  - Translation: translatable
  - Notes: Destructive action, needs confirmation

### Labels
- **LBL-001**: "API Key:"
  - Context: label
  - File: inc/admin/settings.php:89
  - Translation: translatable
  - Notes: Colon inconsistent with other labels

## Dashboard Widget (8 strings)

### Empty States
- **EMPTY-001**: "No posts found."
  - Context: empty-state
  - File: inc/widgets/recent-posts.php:234
  - Translation: translatable
  - Notes: Duplicate appears in 3 places, not helpful

### Headings
- **HEAD-001**: "Recent Posts"
  - Context: heading
  - File: inc/widgets/recent-posts.php:45
  - Translation: translatable
  - Notes: None
```

## Proposal Template

### Complete Proposal Structure

```markdown
# Copy Proposal for [Plugin/Theme Name]

**Date**: [YYYY-MM-DD]
**Strings Analyzed**: [NUMBER]
**Strings Proposed for Change**: [NUMBER]
**Strings Keeping As-Is**: [NUMBER]

---

## Table of Contents

1. [Product Copy Rule Set](#product-copy-rule-set)
2. [Full Change List](#full-change-list)
3. [Examples](#examples)
4. [Peer Review Simulation](#peer-review-simulation)

---

## Product Copy Rule Set

### 1. Tone Rules

**Voice**: [Describe the voice - e.g., Friendly but professional, helpful, encouraging, straightforward]

**Characteristics**:
- Direct and clear
- Helpful without being condescending
- Positive and solution-oriented
- Technically accurate but accessible

**Avoid**:
- Robotic or overly formal language
- Excessive enthusiasm or marketing speak
- Passive constructions
- Blame or negative framing

**Examples**:

| Context | Good Example | Bad Example | Why |
|---------|--------------|-------------|-----|
| Error | "Could not save settings. Check your permissions and try again." | "An error has occurred while attempting to save." | Good: Clear, actionable. Bad: Vague, passive |
| Success | "Settings saved." | "Your settings have been successfully saved!" | Good: Concise. Bad: Unnecessary words and enthusiasm |
| Button | "Add New Post" | "Click Here to Add" | Good: Clear action. Bad: "Click here" is redundant |

### 2. Casing Rules

Establish one pattern and apply consistently:

- **Buttons**: [Title Case / Sentence case]
- **Headings (H1/H2)**: [Title Case / Sentence case]
- **Headings (H3+)**: [Title Case / Sentence case]
- **Labels**: [Title Case / Sentence case]
- **Menu Items**: [Title Case / Sentence case]
- **Error/Success/Warning Messages**: [Title Case / Sentence case]
- **Tooltips**: [Title Case / Sentence case]
- **Empty States**: [Title Case / Sentence case]

**Rationale**: [Explain the choice - e.g., "Sentence case throughout for approachability and easier scanning"]

### 3. Punctuation Rules

- **Buttons**: No periods
- **Tooltips**: Periods if full sentences, no period for fragments
- **Error/Success/Warning**: Always end with period
- **Headings**: No periods
- **Lists**: No periods for fragments, periods for complete sentences
- **Empty States**: Period if full sentence

### 4. Terminology Glossary

Preferred terms for this product (maintain consistency):

| Concept | Use This | Not These | Context |
|---------|----------|-----------|---------|
| Blog entries | "Post" | "Article", "Entry", "Item" | Throughout UI |
| User preferences | "Settings" | "Preferences", "Configuration", "Options" | Menu and page titles |
| Archive/Restore | "Archive" | "Delete", "Remove", "Trash" | Non-destructive action |
| Undo destructive action | "Restore" | "Unarchive", "Recover" | Reverse of Archive |

### 5. Banned Phrases and Patterns

**Avoid these AI-sounding clichés**:
- "Dive into", "Dive deep"
- "Unlock the power of"
- "Seamlessly"
- "Effortlessly"
- "Empower", "Empowering"
- "Leverage"
- "Cutting-edge", "Next-generation"
- "Revolutionary", "Game-changing"
- "Robust", "Powerful" (overused)
- Starting tooltips with "This is...", "This allows you to...", "This feature..."
- Excessive exclamation marks (max 1 per screen, avoid in errors/warnings)

**Avoid passive voice where active is clearer**:
- Bad: "The settings have been saved."
- Good: "Settings saved." or "Saved settings."

### 6. No Hyphens Rule

**Strict rule**: Do not introduce hyphens in user-facing copy.

**Preferred alternatives**:
- Use "and" instead: "SEO and Analytics" not "SEO-Analytics"
- Rephrase: "Advanced settings" not "Advanced-level settings"
- Use commas: "High quality, fast results" not "High-quality, fast results"
- Split into two sentences if needed

**Exception**: Hyphens are allowed in technical terms that are always hyphenated (e.g., "UTF-8", "x-axis") or proper nouns.

### 7. Context-Specific Patterns

#### Errors
- **Pattern**: Clear, actionable, no blame
- **Structure**: [What went wrong]. [What to do next].
- **Good**: "Could not connect to API. Check your API key and try again."
- **Bad**: "Error: API connection failed."

#### Success Messages
- **Pattern**: Brief, positive confirmation
- **Structure**: [Action completed].
- **Good**: "Post published."
- **Bad**: "Your post has been successfully published and is now live!"

#### Tooltips
- **Pattern**: Concise explanation without "This is..."
- **Structure**: [Verb phrase explaining what it does]
- **Good**: "Displays related posts below your content"
- **Bad**: "This is a feature that allows you to display related posts"

#### Buttons
- **Pattern**: Action verb + clear object
- **Structure**: [Verb] [Object]
- **Good**: "Save Changes", "Add New Post", "Export Data"
- **Bad**: "Submit", "OK", "Click Here"

#### Empty States
- **Pattern**: Acknowledge + helpful next step
- **Structure**: [No X yet]. [How to create X].
- **Good**: "No API keys yet. Add your first API key to get started."
- **Bad**: "No data available."

---

## Full Change List

Total proposed changes: [NUMBER]

### Changes by Category

#### Buttons ([NUMBER] changes)

**STR-042**
- **Before**: "Click here to Save your settings"
- **After**: "Save Settings"
- **Reason**: Remove unnecessary "Click here", apply button casing, shorten for clarity
- **Casing**: Title Case (button pattern)
- **Length**: shorter
- **Placeholders**: none
- **Risk**: none

**BTN-005**
- **Before**: "Submit"
- **After**: "Save Changes"
- **Reason**: More descriptive action, follows button pattern
- **Casing**: Title Case (button pattern)
- **Length**: longer but clearer
- **Placeholders**: none
- **Risk**: Button may need slight width adjustment

#### Error Messages ([NUMBER] changes)

**ERR-001**
- **Before**: "An error occurred."
- **After**: "Could not save settings. Please try again."
- **Reason**: More specific, actionable guidance
- **Casing**: Sentence case (error pattern)
- **Length**: longer but more helpful
- **Placeholders**: none
- **Risk**: none

**ERR-012**
- **Before**: "Invalid API key!"
- **After**: "API key is invalid. Check your key and try again."
- **Reason**: Remove exclamation, add actionable guidance, clearer
- **Casing**: Sentence case (error pattern)
- **Length**: longer but clearer
- **Placeholders**: none
- **Risk**: none

#### Tooltips ([NUMBER] changes)

**TIP-008**
- **Before**: "This is the setting that controls whether posts are displayed."
- **After**: "Controls whether posts are displayed"
- **Reason**: Remove "This is", more concise
- **Casing**: Sentence case (tooltip pattern)
- **Length**: shorter
- **Placeholders**: none
- **Risk**: none

#### Empty States ([NUMBER] changes)

**EMPTY-003**
- **Before**: "No posts found."
- **After**: "No posts yet. Create your first post to get started."
- **Reason**: Add helpful next step
- **Casing**: Sentence case (empty state pattern)
- **Length**: longer but more helpful
- **Placeholders**: none
- **Risk**: May need UI space check

#### Labels ([NUMBER] changes)

**LBL-015**
- **Before**: "Enable SEO-friendly URLs:"
- **After**: "Enable SEO friendly URLs:"
- **Reason**: Remove hyphen per no-hyphen rule
- **Casing**: Sentence case (label pattern)
- **Length**: same (one character shorter)
- **Placeholders**: none
- **Risk**: none

[Continue for all categories...]

---

## Examples

Representative before/after samples grouped by context.

### Buttons (3 examples)

| Before | After | Improvement |
|--------|-------|-------------|
| "Click here to Save" | "Save Settings" | Removed redundant "Click here", more specific action |
| "Submit" | "Save Changes" | More descriptive, follows pattern |
| "OK" | "Continue" | Clearer action |

### Errors (3 examples)

| Before | After | Improvement |
|--------|-------|-------------|
| "Error!" | "Could not save settings. Check your permissions." | Specific, actionable, no exclamation |
| "Invalid input" | "API key is invalid. Check your key and try again." | More context, guidance |
| "Failed to connect" | "Could not connect to server. Check your internet connection." | Clearer, actionable |

### Tooltips (3 examples)

| Before | After | Improvement |
|--------|-------|-------------|
| "This allows you to control the display" | "Controls the display settings" | Removed "This allows you to", more concise |
| "This is the SEO title" | "SEO title for search results" | Removed "This is", added context |
| "Enables the feature" | "Enables automatic updates" | More specific |

### Empty States (2 examples)

| Before | After | Improvement |
|--------|-------|-------------|
| "No data" | "No posts yet. Create your first post to get started." | Added helpful next step |
| "Nothing found" | "No API keys yet. Add your first API key above." | Specific, actionable |

### Success Messages (2 examples)

| Before | After | Improvement |
|--------|-------|-------------|
| "Successfully saved!" | "Settings saved." | Removed unnecessary word and exclamation |
| "Your post has been published successfully" | "Post published." | Much more concise |

---

## Peer Review Simulation

### Copywriter Perspective

As a second copywriter reviewing this proposal, here are my observations:

**Clarity Concerns**:
1. [List any changes that might reduce clarity]
2. [Example: "STR-042: 'Save Settings' might be ambiguous - which settings? Consider 'Save All Settings'"]

**Brevity Issues**:
1. [List any places where brevity went too far]
2. [Example: "ERR-012: The new error message is helpful, but might be too long for the error notification area"]

**Tone Observations**:
1. [List any tone inconsistencies]
2. [Example: "Some error messages are very formal ('Please try again') while others are casual ('Try again'). Pick one."]

**Personality Notes**:
1. [List places where personality could be added or reduced]
2. [Example: "Empty states could use a bit more warmth. 'No posts yet' is correct, but 'You haven't created any posts yet' might be friendlier."]

**Grammar/Punctuation**:
1. [List any grammar or punctuation concerns]
2. [Example: "Tooltip punctuation is inconsistent. Some fragments have periods, some don't."]

### Reconciliation

**Accepted Feedback**:
1. [Feedback item] → [How you'll revise]
   - Example: "STR-042 ambiguity concern → Will change to 'Save All Settings' for clarity"

2. [Feedback item] → [How you'll revise]
   - Example: "Tooltip punctuation → Will ensure all fragments omit periods, all full sentences include periods"

**Respectfully Disagreed**:
1. [Feedback item] → [Why you disagree]
   - Example: "ERR-012 length concern → Actionable error messages are worth the extra length. Users need to know what to do."

2. [Feedback item] → [Why you disagree]
   - Example: "Friendly tone in empty states → 'You haven't' sounds slightly condescending. 'No posts yet' is warmer without being patronizing."

**Final Decisions**:
- [List any changes to the proposal based on peer review]
- [Example: "Updated 3 button labels for more specificity"]
- [Example: "Standardized tooltip punctuation: fragments without periods, sentences with periods"]

---

## Summary

- **Total strings reviewed**: [NUMBER]
- **Proposed changes**: [NUMBER]
- **Keeping as-is**: [NUMBER]
- **Primary improvements**: [e.g., Grammar fixes (12), Consistency (23), Clarity (15), Tone (8)]

**Next Steps**: Awaiting admin approval to implement these changes.
```

## Change List Entry Format

Use this format for each individual string change:

```
[STRING-ID]
- Before: "[exact current text]"
- After: "[proposed new text]"
- Reason: [1-2 line explanation]
- Casing: [Applied casing rule]
- Length: [shorter / same / slightly longer]
- Placeholders: [none / preserved %s and %d / preserved {variable}]
- Risk: [none / layout check needed / used in multiple places / includes HTML]
```

## QA Checklist Format

After implementation (Step 3), create this checklist:

```markdown
## QA Checklist

Test these areas to verify string changes look correct in context:

### Admin UI
- [ ] Settings > General page ([NUMBER] strings changed)
  - [ ] Button labels
  - [ ] Field labels
  - [ ] Help text
- [ ] Settings > Advanced page ([NUMBER] strings changed)
- [ ] Dashboard Widget: Recent Posts ([NUMBER] strings changed)
  - [ ] Empty state
  - [ ] Widget title

### Post Edit Screen
- [ ] Meta box title ([NUMBER] strings changed)
- [ ] Field tooltips ([NUMBER] strings changed)
- [ ] Save button label ([NUMBER] strings changed)

### Frontend
- [ ] Widget output ([NUMBER] strings changed)
- [ ] Shortcode messages ([NUMBER] strings changed)

### User Flows
- [ ] Onboarding wizard ([NUMBER] strings changed)
  - [ ] Step 1: Welcome
  - [ ] Step 2: API Setup
  - [ ] Step 3: Configuration
- [ ] Error states
  - [ ] Failed save operation (check error message)
  - [ ] Invalid API key (check error message)
- [ ] Success states
  - [ ] Settings saved (check success notice)
  - [ ] Post published (check success notice)

### Emails
- [ ] Welcome email
  - [ ] Subject line ([NUMBER] strings changed)
  - [ ] Body text ([NUMBER] strings changed)
- [ ] Notification email ([NUMBER] strings changed)

### Notes
- [Any specific areas that need extra attention]
- [Any strings that significantly changed length and might affect layout]
```

---

## Pre-Flight Check Template

Use this template for Step 0 output:

```markdown
# Pre-Flight Check: [Plugin/Theme Name]

## Scope Assessment

**Files scanned**: ~47 files containing user-facing strings
**Estimated total strings**: 350-400 strings

**File breakdown**:
- PHP files: 28 files
- JavaScript/React: 15 files
- Templates: 4 files

**Audit options**:

1. **Full audit** (all ~380 strings)
   - Covers: Admin UI, frontend, emails, errors, all contexts

2. **Scoped audit** - Choose area:
   - Settings pages only (~80 strings)
   - Error messages and empty states (~45 strings, highest UX impact)
   - Admin UI only (~200 strings)
   - Frontend only (~120 strings)

3. **Phased approach**:
   - Phase 1: Critical UX copy (errors, empty states, CTAs) ~65 strings
   - Phase 2: General admin UI ~180 strings
   - Phase 3: Frontend and emails ~135 strings

**Recommendation**: [State your recommendation based on analysis]

**Question for admin**: "How would you like to proceed? Full audit or scoped?"

---

## Style Guide Discovery

**Result**: [Found / Not found]

**If found**:
- Location: `docs/COPY_GUIDE.md`
- Key rules identified:
  - Tone: Friendly but professional
  - Casing: Sentence case throughout
  - Avoid: Exclamation marks, hyphens
  - Voice: Formality level 5/10

**If not found**:
- No existing style guide found
- Will infer style from existing copy and create rule set in Step 2

---

## Translation Check

✓ Plugin uses WordPress translation functions
✓ Text domain: `[plugin-slug]`
✓ Found [NUMBER] translatable strings
✓ String edits will preserve all translation wrappers

[If not translation-ready:]
⚠ No translation functions detected
⚠ Plugin may not be translation-ready
⚠ String edits will work but won't be translatable

---

## Build Process Check

[If build process exists:]
⚠ Build process detected

**Found**:
- package.json with build scripts
- Webpack configuration
- Source files in: `assets/src/`
- Built files in: `assets/dist/`

**Important**: Changes to JS/React files will require running:
```
npm install
npm run build
```

I'll remind you after implementation.

[If no build process:]
✓ No build step required
✓ PHP changes are immediately active

---

## Workflow & Expectations

**Full workflow**:
1. String inventory → Your approval needed
2. Detailed proposal → Your approval needed
3. Implementation → After your approval
4. Verification

**Approval gates**: Minimum 2
- After inventory (you can request scope changes)
- After proposal (you can request revisions)

**Safety**:
- No changes made until you approve the final proposal
- You can request revisions at any approval gate
- All changes are reviewable before implementation

---

**Ready to proceed?**

Does this scope and timeline work for you? Should I proceed to Step 1 (creating the inventory)?
```

---

## Post-Implementation Verification Template

Use this template to report verification results after Step 3:

```markdown
# Implementation Verification Report

## 1. File Re-Read Check

✓ Re-read all [X] modified files
✓ All changes verified correct per approved proposal
✓ No unintended modifications detected

**Files verified**:
- inc/admin/settings.php (12 strings)
- inc/widgets/recent-posts.php (3 strings)
- assets/src/components/Button.jsx (5 strings)
[... list all modified files]

---

## 2. Translation Wrapper Audit

✓ Scanned all translation functions in changed files
✓ All [X] translation wrappers verified intact

**Command used**:
```bash
grep -n "__(\|_e(\|esc_html__(\|esc_attr__(" inc/admin/settings.php inc/widgets/recent-posts.php
```

**Results**:
- All opening/closing parentheses matched
- All string parameters properly quoted
- All text domains unchanged
- No syntax errors detected

---

## 3. Placeholder Preservation Check

✓ Scanned for placeholders in changed files
✓ All [X] placeholders preserved correctly

**Command used**:
```bash
grep -n "%s\|%d\|%1\$s\|{[^}]*}" inc/admin/settings.php
```

**Results**:
- 8 placeholders found
- All match approved proposal
- All in correct positions
- All surrounding context makes sense

---

## 4. Hyphen Scan

✓ Scanned for hyphens in changed files
✓ No new user-facing hyphens introduced

**Command used**:
```bash
grep -n "[a-z]-[a-z]" inc/admin/settings.php
```

**Results**:
- 2 hyphens found (both in code comments, not user-facing)
- 0 new hyphens in user-facing strings
- Removed 2 hyphens that were in original strings

---

## 5. Change Summary

**Total changes made**: 47 strings across 12 files

**Files modified**:
- inc/admin/settings.php (12 strings)
- inc/widgets/recent-posts.php (3 strings)
- assets/src/components/Button.jsx (5 strings)
- inc/admin/notices.php (4 strings)
- inc/modules/analytics/dashboard.php (6 strings)
- [... etc.]

**Sample changes**:

1. **BTN-042**: "Click here to Save" → "Save settings"
   - File: inc/admin/settings.php:89
   - Reason: Removed redundant "click here", applied sentence case
   - Impact: Shorter, clearer

2. **ERR-001**: "Error!" → "Could not save settings. Please check your permissions and try again."
   - File: inc/admin/settings.php:156
   - Reason: More specific and actionable
   - Impact: Much more helpful

3. **EMPTY-003**: "No posts." → "No posts yet. Create your first post to get started."
   - File: inc/widgets/recent-posts.php:234
   - Reason: Added helpful next step
   - Impact: More encouraging

[Add 2-3 more examples]

---

## 6. Verification Checklist

- [x] Re-read all changed files
- [x] Verified all translation wrappers intact
- [x] Verified all placeholders preserved
- [x] Confirmed no new hyphens introduced
- [x] All changes match approved proposal
- [x] No unintended modifications

---

## Status

✓ **All changes implemented and verified**

**Verification completed successfully**:
- 47 strings changed across 12 files
- All translation wrappers verified intact
- All placeholders preserved correctly
- No new hyphens introduced
- All changes match approved proposal

**Ready for QA testing**. See QA checklist below.

---

[Insert QA Checklist here]
```

---

## Voice Profile Template

Include this in Step 2 proposals to define the product's voice:

```markdown
## Voice Profile for [Plugin Name]

Based on analysis of existing copy and product positioning:

### Voice Attribute Scales (1-10)

**1. Formality: [5]/10** (Friendly professional)
- Rationale: [Plugin] is used by both technical and non-technical users. A balanced tone works for both.
- Examples:
  - We'll say: "Get started"
  - Not: "Hey, let's do this!" (too casual) or "Initiate setup procedure" (too formal)

**2. Enthusiasm: [3]/10** (Positive but measured)
- Rationale: SEO tools should be confident and helpful, not overly excited.
- Examples:
  - Success messages: "Settings saved."
  - Not: "Awesome! Settings saved!" (too enthusiastic)

**3. Technical Precision: [6]/10** (WordPress-aware, accessible)
- Rationale: Use WordPress terminology but explain when needed.
- Examples:
  - We'll say: "Choose which post types to include in your sitemap"
  - Not: "Select CPTs for XML index" (too technical) or "Pick content" (too vague)

**4. Humor/Playfulness: [2]/10** (Occasional warmth only)
- Rationale: Professional tool, minimal personality except in onboarding.
- Examples:
  - Onboarding: "You're all set. Nice work."
  - Everywhere else: Purely functional, no jokes

### Voice in Action

**Settings saved:**
- ✅ "Settings saved." (Level 3 enthusiasm, Level 5 formality)
- ❌ "Great! Your settings are now active!" (Level 7 enthusiasm - too much)
- ❌ "Saved" (Level 1 enthusiasm - too terse)

**Error message:**
- ✅ "Could not connect to Google Analytics. Check your API key in Settings and try again." (Level 5 formality, Level 3 enthusiasm - calm and helpful)
- ❌ "Oops! We couldn't connect. Something's wrong with your API key." (Level 3 formality - too casual for error)

**Empty state:**
- ✅ "No posts yet. Create your first post to get started." (Level 5 formality, Level 4 enthusiasm - encouraging)
- ❌ "Nothing here! Time to create some content!" (Level 7 enthusiasm - too excited)

### Consistency Rules

- Buttons: Sentence case, action verbs
- Errors: Sentence case, calm and specific, always helpful
- Success: Sentence case, brief confirmation
- Tooltips: Sentence case, concise explanations
- Empty states: Sentence case, acknowledge + next step

This voice profile will guide all string changes in this proposal.
```

---

## Changelog Entry Template

Include this in final deliverable for release notes:

```markdown
## Changelog Snippet for Release Notes

Add this to your CHANGELOG.md or plugin release notes:

```
## [Version X.X.X] - YYYY-MM-DD

### Copy Improvements

Improved user experience through comprehensive copy audit and refinement:

**Clarity & Helpfulness**
- Improved error messages across admin UI with specific, actionable guidance
- Enhanced empty states with helpful next steps
- Updated tooltips to be more concise and informative

**Consistency**
- Standardized button labels throughout the plugin
- Applied consistent sentence case across all UI elements
- Unified terminology (e.g., always "Settings" not "Configuration")

**Technical**
- Removed hyphens from user-facing text per style guide
- Preserved all translation wrappers and placeholders
- Maintained full backwards compatibility

**Impact**
- Total: 47 string improvements across 12 files
- Affects: Settings pages, dashboard widgets, error states, empty states, tooltips
- All changes are translation-ready

**For Translators**
- String IDs unchanged (existing translations still work)
- New strings added to translation files
- [X] strings modified (retranslation recommended)
```

---

**Alternative Short Version** (for minor releases):

```
## [Version X.X.X] - YYYY-MM-DD

### Improved

- Enhanced copy throughout the plugin for clarity and consistency
- Updated error messages to be more helpful and actionable
- Improved empty states with clear next steps
- Standardized button labels and UI terminology
- Total: 47 string improvements across 12 files
```
```

---

## Scope Negotiation Template

Use this when user wants to narrow scope:

```markdown
## Scoped Audit Confirmation

Based on your request, I'll focus the audit on: **[CHOSEN SCOPE]**

### Included in This Audit

**[Example for "Error Messages and Empty States Only"]**

**Will audit**:
- All error messages (validation, API failures, permission errors, etc.)
- All empty states (dashboard widgets, lists, search results, etc.)
- All warning messages
- Related success confirmations

**Estimated**: ~65 strings

**Files to scan**:
- `inc/admin/*.php` (error handling)
- `inc/api/*.php` (API error responses)
- `inc/widgets/*.php` (empty states)
- `assets/src/components/*` (React error states and empty states)

### Excluded from This Audit

**Will NOT audit** (can be done in future audit):
- Button labels (unless error-related)
- Form field labels
- Tooltips and help text
- Settings page content
- Onboarding copy
- Email templates

**Estimated excluded**: ~315 strings

### Benefits of This Scope

**Why this scope first:**
- Highest UX impact (errors and empty states are critical moments)
- Manageable size (~65 strings vs 380)
- Can be completed in single session
- Future audits can build on this foundation

### Future Audit Options

After this audit, we can:
1. Audit buttons and CTAs (high impact, ~40 strings)
2. Audit tooltips and help text (educational, ~85 strings)
3. Audit settings pages (comprehensive, ~120 strings)
4. Full remaining audit (all excluded strings)

---

**Confirmed scope**: [CHOSEN SCOPE]

Proceeding to Step 1 (inventory) with this scope.
```
