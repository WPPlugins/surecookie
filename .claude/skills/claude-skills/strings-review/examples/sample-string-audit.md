# Sample String Audit

This example demonstrates the complete strings-review workflow from inventory to proposal.

**Fictional Plugin**: "WP Analytics Pro" - A WordPress plugin for website analytics

---

## Step 1: String Inventory (Sample)

Below is a condensed sample inventory showing 10 representative strings. A real inventory would include 100-500+ strings.

### Sample Inventory (Markdown Table)

| String ID | Current Text | Context Tag | Screen/Feature | File Path | Code Reference | Translation Status | Notes |
|-----------|--------------|-------------|----------------|-----------|----------------|-------------------|-------|
| BTN-001 | "Click Here to Save" | button | Settings > General | inc/admin/settings.php | render_form():89 | translatable | Redundant "Click Here" |
| BTN-002 | "Submit" | button | API Setup | inc/admin/api-setup.php | render_button():142 | translatable | Vague action |
| LBL-001 | "API Key:" | label | Settings > API | inc/admin/settings.php | render_field():67 | translatable | None |
| LBL-002 | "Enable Real-Time Updates:" | label | Settings > Advanced | inc/admin/settings.php | render_toggle():234 | translatable | Contains hyphen |
| ERR-001 | "Error!" | error | Post Edit Meta Box | inc/admin/post-meta.php | save_meta():156 | translatable | Not specific or actionable |
| ERR-002 | "Invalid API key!" | error | API Setup | inc/admin/api-setup.php | validate_key():98 | translatable | Has exclamation, not actionable |
| TIP-001 | "This is the setting that controls whether real-time updates are enabled" | tooltip | Settings > Advanced | assets/src/settings/Toggle.jsx | Tooltip component:45 | translatable | Starts with "This is", has hyphen |
| EMPTY-001 | "No data." | empty-state | Dashboard Widget | inc/widgets/stats.php | render():189 | translatable | Not helpful |
| SUCCESS-001 | "Your settings have been successfully saved!" | success | Settings Page | inc/admin/settings.php | handle_save():312 | translatable | Too wordy, exclamation |
| NOTICE-001 | "Please note that you need an API key to use this feature." | info | Dashboard Notice | inc/admin/notices.php | api_notice():23 | translatable | Too formal |

**End of Step 1 Deliverable**: Present inventory to admin and request approval to proceed.

---

## Step 2: Analysis & Proposal (Sample)

### A) Product Copy Rule Set

#### 1. Tone Rules

**Voice**: Friendly and professional, helpful, straightforward

**Characteristics**:
- Clear and direct
- Helpful without being condescending
- Positive and solution-oriented
- Technically accurate but accessible

**Avoid**:
- Robotic or overly formal language ("Please note that...")
- Excessive enthusiasm ("Awesome!", "Great!")
- Passive constructions
- Blame ("You failed to...")

#### 2. Casing Rules

**Sentence case throughout** for a modern, approachable UI:
- Buttons: Sentence case ("Save settings")
- Headings: Sentence case ("General settings")
- Labels: Sentence case ("API key:")
- Menu items: Sentence case ("Settings", "Dashboard")
- Messages: Sentence case (all)

#### 3. Punctuation Rules

- Buttons: No periods
- Tooltips: Periods if full sentences, no period for fragments
- Errors/Success/Warnings: Always end with period
- Headings: No periods
- Labels: Colons optional (we'll use them for consistency)

#### 4. Terminology Glossary

| Concept | Use This | Not These |
|---------|----------|-----------|
| Website data | "Analytics" | "Stats", "Data", "Metrics" |
| User preferences | "Settings" | "Configuration", "Preferences", "Options" |
| API credential | "API key" | "Key", "Credential", "Token" |

#### 5. Banned Phrases

- "Click here" (redundant for buttons)
- "Please note that" (too formal)
- "Successfully" (implied by success message)
- Starting tooltips with "This is..."
- Exclamation marks (except sparingly in onboarding)

#### 6. No Hyphens Rule

- Replace "Real-time" with "Live" or "in real time"
- Replace "User-friendly" with "Easy to use"
- Replace hyphens with "and" or rephrase

#### 7. Context Patterns

**Errors**: Clear, specific, actionable
- Template: "[What went wrong]. [What to do]."
- Example: "API key is invalid. Check your key in Settings."

**Success**: Brief, positive
- Template: "[Action] [past tense]."
- Example: "Settings saved."

**Tooltips**: Concise, no "This is"
- Template: "[Verb phrase]" or "[Brief explanation]"
- Example: "Enables live updates for your dashboard"

**Buttons**: Action verb + object
- Template: "[Verb] [object]"
- Example: "Save settings"

**Empty states**: Acknowledge + next step
- Template: "[No X]. [How to get X]."
- Example: "No data yet. Connect your API key to view analytics."

---

### B) Full Change List

**Total proposed changes**: 9 out of 10 strings

---

#### BTN-001
- **Before**: "Click Here to Save"
- **After**: "Save settings"
- **Reason**: Remove redundant "Click Here", apply sentence case pattern, more specific action
- **Casing**: Sentence case (button pattern)
- **Length**: shorter
- **Placeholders**: none
- **Risk**: none

---

#### BTN-002
- **Before**: "Submit"
- **After**: "Save API key"
- **Reason**: More descriptive action verb + object, follows button pattern
- **Casing**: Sentence case (button pattern)
- **Length**: longer but clearer
- **Placeholders**: none
- **Risk**: Button width may need slight adjustment for longer text

---

#### LBL-001
- **Before**: "API Key:"
- **After**: "API key:"
- **Reason**: Apply sentence case pattern for consistency
- **Casing**: Sentence case (label pattern)
- **Length**: same
- **Placeholders**: none
- **Risk**: none

---

#### LBL-002
- **Before**: "Enable Real-Time Updates:"
- **After**: "Enable live updates:"
- **Reason**: Remove hyphen, use "live" instead of "real-time", apply sentence case
- **Casing**: Sentence case (label pattern)
- **Length**: shorter
- **Placeholders**: none
- **Risk**: none

---

#### ERR-001
- **Before**: "Error!"
- **After**: "Could not save data. Please check your settings and try again."
- **Reason**: Specific problem + actionable guidance, remove exclamation, sentence case
- **Casing**: Sentence case (error pattern)
- **Length**: longer but much more helpful
- **Placeholders**: none
- **Risk**: Need to verify error container has space for longer message

---

#### ERR-002
- **Before**: "Invalid API key!"
- **After**: "API key is invalid. Check your key in Settings."
- **Reason**: Remove exclamation, add actionable guidance, clearer phrasing
- **Casing**: Sentence case (error pattern)
- **Length**: longer but more helpful
- **Placeholders**: none
- **Risk**: none

---

#### TIP-001
- **Before**: "This is the setting that controls whether real-time updates are enabled"
- **After**: "Enables live updates for your dashboard"
- **Reason**: Remove "This is the setting that controls whether", replace "real-time" with "live", much more concise
- **Casing**: Sentence case (tooltip pattern)
- **Length**: much shorter
- **Placeholders**: none
- **Risk**: none

---

#### EMPTY-001
- **Before**: "No data."
- **After**: "No analytics data yet. Connect your API key to view insights."
- **Reason**: More specific about what's missing, add helpful next step
- **Casing**: Sentence case (empty state pattern)
- **Length**: longer but more helpful
- **Placeholders**: none
- **Risk**: Check container has space for longer message

---

#### SUCCESS-001
- **Before**: "Your settings have been successfully saved!"
- **After**: "Settings saved."
- **Reason**: Remove unnecessary words ("Your", "have been", "successfully"), remove exclamation, much more concise
- **Casing**: Sentence case (success pattern)
- **Length**: much shorter
- **Placeholders**: none
- **Risk**: none

---

#### NOTICE-001
- **Before**: "Please note that you need an API key to use this feature."
- **After**: "This feature requires an API key. Add your key in Settings."
- **Reason**: Remove formal "Please note that", add actionable guidance, more direct
- **Casing**: Sentence case (notice pattern)
- **Length**: same
- **Placeholders**: none
- **Risk**: none

---

### C) Examples Section

#### Buttons (2 examples)

| Before | After | Improvement |
|--------|-------|-------------|
| "Click Here to Save" | "Save settings" | Removed redundant "Click Here", more specific, sentence case |
| "Submit" | "Save API key" | More descriptive action, clear outcome |

#### Errors (2 examples)

| Before | After | Improvement |
|--------|-------|-------------|
| "Error!" | "Could not save data. Please check your settings and try again." | Specific problem + actionable guidance, removed exclamation |
| "Invalid API key!" | "API key is invalid. Check your key in Settings." | Removed exclamation, added guidance, clearer |

#### Tooltips (1 example)

| Before | After | Improvement |
|--------|-------|-------------|
| "This is the setting that controls whether real-time updates are enabled" | "Enables live updates for your dashboard" | Removed "This is", replaced "real-time" with "live", much shorter |

#### Empty States (1 example)

| Before | After | Improvement |
|--------|-------|-------------|
| "No data." | "No analytics data yet. Connect your API key to view insights." | More specific, helpful next step |

#### Success Messages (1 example)

| Before | After | Improvement |
|--------|-------|-------------|
| "Your settings have been successfully saved!" | "Settings saved." | Removed unnecessary words and exclamation, concise |

#### Info Notices (1 example)

| Before | After | Improvement |
|--------|-------|-------------|
| "Please note that you need an API key to use this feature." | "This feature requires an API key. Add your key in Settings." | Less formal, added actionable guidance |

---

### D) Peer Review Simulation

#### Copywriter Perspective

As a second copywriter reviewing this proposal:

**Clarity Concerns**:
1. ERR-001: "Could not save data" is generic. Which data? Settings? Analytics? Consider being more specific.

**Brevity Issues**:
1. ERR-002: "Check your key in Settings" is helpful, but might be too long if the error appears in a small toast notification.
2. EMPTY-001: "No analytics data yet. Connect your API key to view insights." is good, but "insights" might be vague. Consider "analytics" for consistency.

**Tone Observations**:
1. Overall tone is consistent and appropriate.
2. Some errors use "Please" (ERR-001), others don't (ERR-002). Pick one for consistency.

**Personality Notes**:
1. Success messages are very terse. "Settings saved." is fine but could be slightly warmer.
2. Empty states strike the right balance.

**Grammar/Punctuation**:
1. All punctuation is consistent and correct.
2. Sentence case applied correctly throughout.

---

#### Reconciliation

**Accepted Feedback**:

1. **ERR-001 specificity** → Will change to "Could not save settings. Please check your permissions and try again."
   - More specific about what data (settings)

2. **ERR-002 length** → Will keep as-is. Actionable error messages are worth the extra length. Users benefit from knowing where to fix the issue.

3. **EMPTY-001 "insights"** → Will change to "No analytics data yet. Connect your API key to view analytics."
   - More consistent terminology

4. **Error "Please" consistency** → Will use "Please" in all errors for a friendlier tone
   - ERR-002 becomes: "API key is invalid. Please check your key in Settings."

**Respectfully Disagreed**:

1. **Success message warmth** → "Settings saved." is appropriately concise for a success message. Adding warmth ("Great! Settings saved.") would introduce unnecessary enthusiasm we're trying to avoid.

**Final Revisions**:

Updated 3 strings based on peer review:

- **ERR-001 (revised)**: "Could not save settings. Please check your permissions and try again."
- **ERR-002 (revised)**: "API key is invalid. Please check your key in Settings."
- **EMPTY-001 (revised)**: "No analytics data yet. Connect your API key to view analytics."

---

### Summary

- **Total strings reviewed**: 10
- **Proposed changes**: 9
- **Keeping as-is**: 1 (LBL-001 only needed casing adjustment)
- **Primary improvements**:
  - Clarity: 4 strings (errors, empty state)
  - Consistency: 9 strings (sentence case throughout)
  - Brevity: 3 strings (success, tooltip, notice)
  - Removed hyphens: 2 strings (LBL-002, TIP-001)
  - Removed exclamations: 3 strings (ERR-001, ERR-002, SUCCESS-001)

**Next Steps**: Awaiting admin approval to implement these 9 string changes.

---

**End of Step 2 Deliverable**: Present proposal to admin and request approval to proceed to implementation.

---

## Step 3: Implementation (After Approval)

Once admin approves the proposal, implement changes using the Edit tool:

### Implementation Notes

**File: inc/admin/settings.php**
- Update BTN-001 line 89: "Click Here to Save" → "Save settings"
- Update LBL-001 line 67: "API Key:" → "API key:"
- Update LBL-002 line 234: "Enable Real-Time Updates:" → "Enable live updates:"
- Update ERR-001 line 156: "Error!" → "Could not save settings. Please check your permissions and try again."
- Update SUCCESS-001 line 312: "Your settings have been successfully saved!" → "Settings saved."

**File: inc/admin/api-setup.php**
- Update BTN-002 line 142: "Submit" → "Save API key"
- Update ERR-002 line 98: "Invalid API key!" → "API key is invalid. Please check your key in Settings."

**File: assets/src/settings/Toggle.jsx**
- Update TIP-001 line 45: "This is the setting that controls whether real-time updates are enabled" → "Enables live updates for your dashboard"

**File: inc/widgets/stats.php**
- Update EMPTY-001 line 189: "No data." → "No analytics data yet. Connect your API key to view analytics."

**File: inc/admin/notices.php**
- Update NOTICE-001 line 23: "Please note that you need an API key to use this feature." → "This feature requires an API key. Add your key in Settings."

---

### QA Checklist

Test these areas to verify string changes:

**Admin UI**
- [ ] Settings > General page (1 button changed)
  - [ ] "Save settings" button displays correctly
- [ ] Settings > API page (1 label changed)
  - [ ] "API key:" label uses sentence case
- [ ] Settings > Advanced page (1 label, 1 tooltip changed)
  - [ ] "Enable live updates:" label displays without hyphen
  - [ ] Tooltip displays: "Enables live updates for your dashboard"

**Error States**
- [ ] Trigger save error (test ERR-001 message)
  - [ ] "Could not save settings. Please check your permissions and try again." displays
- [ ] Enter invalid API key (test ERR-002 message)
  - [ ] "API key is invalid. Please check your key in Settings." displays

**Success States**
- [ ] Save settings successfully (test SUCCESS-001 message)
  - [ ] "Settings saved." displays in success notice

**Dashboard Widget**
- [ ] View widget with no data (test EMPTY-001 message)
  - [ ] "No analytics data yet. Connect your API key to view analytics." displays

**API Setup Flow**
- [ ] API setup page button (test BTN-002 text)
  - [ ] "Save API key" button displays correctly

**Admin Notices**
- [ ] Dashboard notice when no API key (test NOTICE-001 message)
  - [ ] "This feature requires an API key. Add your key in Settings." displays

---

### Final Hyphen Scan

Confirmed: **No hyphens introduced** in any string changes.

Removed hyphens from:
- LBL-002: "Real-Time" → "live"
- TIP-001: "real-time" → "live"

---

### Summary

**Completed**: 9 string changes across 5 files
- Updated for clarity: 4 strings
- Updated for consistency: 9 strings
- Updated for brevity: 3 strings
- Removed hyphens: 2 strings
- Removed exclamation marks: 3 strings

**QA**: All 10 test scenarios listed above should be verified manually before considering complete.

**Confirmation**: No hyphens were introduced in any changes.

---

**End of Step 3**: Implementation complete. Ready for QA testing.
