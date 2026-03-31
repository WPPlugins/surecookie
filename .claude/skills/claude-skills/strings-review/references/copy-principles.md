# Product Copy Principles

Core copywriting principles and guidelines for auditing user-facing strings. These principles ensure consistency, clarity, and human-sounding copy.

## Core Principles

### 1. Clarity Over Cleverness

Always prioritize understanding over wordplay.

**Good**:
- "Settings saved."
- "Could not connect to server. Check your internet connection."
- "Add your first post to get started."

**Bad**:
- "Mission accomplished!" (unclear what happened)
- "Oops! Something went wrong." (what went wrong?)
- "Ready to rock?" (what does this button do?)

### 2. Brevity Without Sacrificing Meaning

Short is good, but not at the expense of clarity or helpfulness.

**Good**:
- "API key is invalid. Check your key and try again." (brief + actionable)
- "No posts yet. Create your first post to get started." (brief + helpful)

**Bad (too brief)**:
- "Error." (what error?)
- "Invalid." (what is invalid?)
- "Failed." (what failed? why?)

**Bad (too verbose)**:
- "We encountered an unexpected error while attempting to process your request. Please try again later."
- "Your settings have been successfully saved and are now active in your account."

### 3. Positive Framing

Frame messages positively, even when reporting problems.

**Good**:
- "Could not save settings. Check your permissions and try again."
- "API key not found. Add your API key in Settings."

**Bad**:
- "Failed to save settings due to insufficient permissions."
- "You don't have an API key configured."

### 4. Active Voice Over Passive

Use active voice for clarity and directness.

**Good**:
- "Settings saved."
- "Enter your API key"
- "Click Save to continue"

**Bad**:
- "Settings have been saved."
- "Your API key should be entered"
- "The Save button should be clicked to continue"

Exception: Passive voice is acceptable when the actor is unknown or irrelevant.

### 5. Human, Not Robotic

Write like a thoughtful person, not a machine or marketing copy.

**Good**:
- "No posts yet. Create your first post to get started."
- "Could not connect to API. Check your settings."
- "Settings saved."

**Bad**:
- "Oops! Looks like we couldn't find any posts. Why not create one?"
- "We're sorry, but we were unable to establish a connection to the API at this time."
- "Congratulations! Your settings have been successfully saved!"

---

## Banned Phrases and Patterns

### AI-Sounding Clichés to Avoid

These phrases are overused in AI-generated content and sound inauthentic:

**Marketing Fluff**:
- ❌ "Dive into", "Dive deep into"
- ❌ "Unlock the power of"
- ❌ "Seamlessly integrate"
- ❌ "Effortlessly manage"
- ❌ "Empower your", "Empowering"
- ❌ "Leverage the full potential"
- ❌ "Harness the power of"
- ❌ "Supercharge your"
- ❌ "Take your [X] to the next level"
- ❌ "Transform the way you"

**Overused Adjectives**:
- ❌ "Cutting-edge"
- ❌ "Next-generation"
- ❌ "Revolutionary"
- ❌ "Game-changing"
- ❌ "State-of-the-art"
- ❌ "World-class"
- ❌ "Robust" (overused in tech)
- ❌ "Powerful" (overused, vague)
- ❌ "Advanced" (be specific instead)

**Excessive Enthusiasm**:
- ❌ Multiple exclamation marks ("Great job!!")
- ❌ More than one exclamation per screen
- ❌ Exclamation marks in errors or warnings
- ❌ "Awesome!", "Amazing!", "Fantastic!"

**Robotic Constructions**:
- ❌ "This is a [feature] that allows you to..."
  - ✅ Instead: "[Feature] lets you..." or "[Feature] enables..."
- ❌ "This setting controls..."
  - ✅ Instead: "Controls..."
- ❌ "The following options are available:"
  - ✅ Instead: "Available options:" or "Choose from:"
- ❌ "Please be advised that..."
  - ✅ Instead: Direct statement
- ❌ "We apologize for any inconvenience."
  - ✅ Instead: Focus on solution, not apology

**Vague Phrases**:
- ❌ "Something went wrong"
- ❌ "An error occurred"
- ❌ "Please try again later"
- ❌ "Contact support"
- ✅ Instead: Be specific about what happened and what to do

---

## No Hyphens Rule

**Strict rule**: Do not introduce hyphens in user-facing copy (except technical terms and proper nouns).

### Why Avoid Hyphens

1. **Scanning**: Hyphens interrupt visual flow and slow reading
2. **Accessibility**: Screen readers may mispronounce hyphenated words
3. **Inconsistency**: Different style guides disagree on hyphen usage
4. **Cleaner look**: Text without hyphens looks more modern and clean

### Preferred Alternatives

**Use "and"**:
- ❌ "SEO-friendly URLs"
- ✅ "SEO friendly URLs" or "SEO and user-friendly URLs"

**Rephrase**:
- ❌ "High-quality results"
- ✅ "High quality results" or "Quality results"
- ❌ "Real-time updates"
- ✅ "Live updates" or "Updates in real time"

**Use commas or split**:
- ❌ "Mobile-first, user-friendly design"
- ✅ "Mobile first and user friendly design"
- ❌ "Easy-to-use interface"
- ✅ "Easy to use interface" or "Simple interface"

**Simplify**:
- ❌ "State-of-the-art technology"
- ✅ "Modern technology" or "Latest technology"
- ❌ "Best-in-class features"
- ✅ "Top features" or "Industry leading features"

### Exceptions (Hyphens Allowed)

**Technical terms** (always hyphenated):
- ✅ "UTF-8", "x-axis", "y-coordinate", "Wi-Fi"
- ✅ "Two-factor authentication" (established technical term)

**Proper nouns**:
- ✅ "WordPress-compatible"
- ✅ Brand names that include hyphens

**Compound numbers**:
- ✅ "Twenty-one items"

When in doubt, find an alternative without a hyphen.

---

## Context-Specific Patterns

### Buttons

**Pattern**: Action verb + object (when needed)

**Structure**: `[Verb]` or `[Verb] [Object]`

**Good**:
- "Save"
- "Save Changes"
- "Add New Post"
- "Export Data"
- "Delete"
- "Cancel"

**Bad**:
- "Submit" (vague)
- "OK" (what does it do?)
- "Click Here" (redundant)
- "Go" (where?)
- "Continue" without context (continue to what?)

**Casing**: Choose Title Case or Sentence case and be consistent

### Labels

**Pattern**: Concise descriptor, often with colon

**Structure**: `[Descriptor]` or `[Descriptor]:`

**Good**:
- "API Key:"
- "Post Title"
- "Display Settings"

**Bad**:
- "Please enter your API key below:" (too wordy for a label)
- "Title:" (too generic, title of what?)

**Casing**: Sentence case recommended for modern UIs

**Punctuation**: Colons are optional. Be consistent.

### Tooltips

**Pattern**: Concise explanation without "This is..."

**Structure**: `[Verb phrase explaining what it does]` or `[Brief explanation]`

**Good**:
- "Displays related posts below your content"
- "Controls whether posts are shown on the homepage"
- "SEO title for search results"
- "Maximum 160 characters"

**Bad**:
- "This is the setting that controls whether posts are displayed" (wordy, "This is")
- "This allows you to show related posts" ("This allows you to")
- "Related posts" (too brief, not explanatory)

**Casing**: Sentence case

**Punctuation**:
- No period for fragments
- Period for full sentences

### Error Messages

**Pattern**: Clear, specific, actionable, no blame

**Structure**: `[What went wrong]. [What to do next].`

**Good**:
- "Could not save settings. Check your permissions and try again."
- "API key is invalid. Check your key in Settings."
- "Connection timeout. Check your internet connection."
- "File size exceeds 5MB. Choose a smaller file."

**Bad**:
- "Error!" (what error?)
- "An error occurred." (what happened?)
- "Failed." (what failed?)
- "Invalid input." (what input is invalid?)
- "You entered an invalid API key." (blames user)

**Tone**: Neutral, helpful, solution-oriented

**Casing**: Sentence case

**Punctuation**: End with period

**Avoid**:
- Exclamation marks
- Error codes without explanation
- Vague messages
- Blame or negative framing

### Success Messages

**Pattern**: Brief, positive confirmation

**Structure**: `[Action completed].` or `[Object] [verb past tense].`

**Good**:
- "Settings saved."
- "Post published."
- "Data exported."
- "File uploaded."

**Bad**:
- "Success!" (what succeeded?)
- "Done!" (what was done?)
- "Your settings have been successfully saved and are now active." (too verbose)
- "Congratulations! Your post is now live!" (excessive enthusiasm)

**Tone**: Positive but professional

**Casing**: Sentence case

**Punctuation**: End with period, never exclamation mark

### Warning Messages

**Pattern**: Clear about risk + what happens if user proceeds

**Structure**: `[Consequence]. [Action] to proceed.` or `[What will happen if you continue]`

**Good**:
- "This will delete all data. This action cannot be undone."
- "Disabling this feature will hide all posts from your homepage."
- "Changing this setting requires reindexing your content."

**Bad**:
- "Warning!" (warning about what?)
- "Are you sure?" (about what?)
- "This is irreversible." (what is?)

**Tone**: Serious but not alarmist

**Casing**: Sentence case

**Punctuation**: End with period

### Info/Notice Messages

**Pattern**: Helpful information, not critical

**Structure**: `[Information]. [Optional: What to do about it].`

**Good**:
- "This setting requires an API key. Add your key in Settings."
- "Changes will take effect after saving."
- "Pro features require an active subscription."

**Bad**:
- "FYI: You need an API key" (too casual)
- "Please note that changes will take effect after saving" (too formal)

**Tone**: Helpful, informative

**Casing**: Sentence case

**Punctuation**: End with period

### Empty States

**Pattern**: Acknowledge + helpful next step

**Structure**: `[No X yet]. [How to create X].` or `[No X]. [Call to action].`

**Good**:
- "No posts yet. Create your first post to get started."
- "No API keys configured. Add your first API key above."
- "No data available. Import data to see results here."

**Bad**:
- "No data" (not helpful)
- "Nothing here" (what should be here?)
- "No posts found" (how do I create one?)
- "You don't have any posts yet" (slightly condescending "You don't have")

**Tone**: Helpful, encouraging

**Casing**: Sentence case

**Punctuation**: End with period

### Placeholders

**Pattern**: Example or instruction of what to enter

**Structure**: `[Example value]` or `[Instruction]`

**Good**:
- "Enter your API key"
- "yourdomain.com"
- "Search posts..."
- "Title"

**Bad**:
- "Type here..." (what to type?)
- "..." (no guidance)
- "Please enter your API key here" (too wordy)

**Tone**: Brief, instructive

**Casing**: Sentence case

**Punctuation**:
- No period for short placeholders
- Ellipsis (...) okay for search fields

### Headings

**Pattern**: Clear, descriptive

**Structure**: `[Topic]` or `[Topic/Section Name]`

**Good**:
- "General Settings"
- "API Configuration"
- "Recent Posts"
- "Export Data"

**Bad**:
- "Settings" (too generic)
- "Configure Your API Settings Here" (too wordy)
- "Step 1" (not descriptive)

**Casing**: Title Case for H1/H2, Sentence case for H3+ (or choose one pattern and be consistent)

**Punctuation**: No periods

### Modal Titles

**Pattern**: Clear action or topic

**Structure**: `[Action/Topic]`

**Good**:
- "Delete Post"
- "Export Settings"
- "Confirm Action"

**Bad**:
- "Are you sure?" (about what?)
- "Modal" (not descriptive)

**Casing**: Title Case or Sentence case (be consistent)

**Punctuation**: No periods

### Modal Body Text

**Pattern**: Explain action + consequences

**Structure**: `[What will happen]. [Additional context if needed].`

**Good**:
- "This will permanently delete this post. This action cannot be undone."
- "Export all settings as a JSON file. You can import this file later to restore settings."

**Bad**:
- "Are you sure you want to delete?" (missing consequence)
- "Clicking OK will delete the post" (obvious)

**Casing**: Sentence case

**Punctuation**: End with period

---

## Casing Conventions

Choose one pattern and apply consistently across the entire codebase.

### Option 1: Modern Sentence Case (Recommended)

**Buttons**: Sentence case
- "Save changes", "Add new post"

**Headings**: Sentence case
- "General settings", "Recent posts"

**Labels**: Sentence case
- "API key:", "Post title"

**Menu items**: Sentence case
- "Settings", "Dashboard", "Add new"

**Rationale**: More approachable, easier to scan, modern UI trend

### Option 2: Traditional Title Case

**Buttons**: Title Case
- "Save Changes", "Add New Post"

**Headings**: Title Case
- "General Settings", "Recent Posts"

**Labels**: Title Case or Sentence case
- "API Key:" or "API key:"

**Menu items**: Title Case
- "Settings", "Dashboard", "Add New"

**Rationale**: More formal, traditional for enterprise software

### Regardless of Choice

**Always sentence case**:
- Error messages
- Success messages
- Warning messages
- Info notices
- Tooltips (full sentences)
- Empty states
- Placeholder text
- Modal body text
- Email body text

**Always no period**:
- Buttons
- Headings
- Menu items
- Tab labels
- Column headers

---

## Punctuation Guidelines

### Periods

**Use periods**:
- Error messages (always)
- Success messages (always)
- Warning messages (always)
- Info notices (always)
- Tooltips (if full sentence)
- Empty states (if full sentence)
- Modal body text (always)
- Email body text (always)

**Do not use periods**:
- Buttons
- Headings
- Menu items
- Tab labels
- Column headers
- Labels
- Tooltips (if fragment)
- Placeholders (usually)

### Exclamation Marks

**Avoid in**:
- Error messages (never)
- Warning messages (never)
- Success messages (never; use periods instead)
- Buttons (never)

**Okay sparingly in**:
- Celebration modals (e.g., "Welcome! Let's get started.")
- Onboarding (max 1 per screen)

**Rule**: Maximum 1 exclamation mark per screen. When in doubt, use a period.

### Question Marks

**Use in**:
- Modal titles asking for confirmation: "Delete this post?"
- Help text genuinely asking a question: "Not sure which to choose?"

**Avoid in**:
- Error messages (state the problem, don't ask)
- Rhetorical questions in marketing copy

### Ellipsis (...)

**Use in**:
- Search placeholders: "Search posts..."
- Buttons that open dialogs: "More options..."
- Indicating ongoing process: "Loading..."

**Do not use**:
- In error messages
- In headings
- To trail off uncertain statements

### Colons

**Use in**:
- Labels (optional, be consistent): "API Key:", "Post Title:"
- Introducing lists: "Choose from:"

**Do not use**:
- At the end of headings
- At the end of buttons

---

## WordPress-Specific Considerations

### Translation Function Wrappers

When editing strings wrapped in translation functions, preserve the function exactly:

**Translation functions**:
- `__( $text, $domain )`
- `_e( $text, $domain )`
- `esc_html__( $text, $domain )`
- `esc_attr__( $text, $domain )`
- `_x( $text, $context, $domain )`
- `_n( $singular, $plural, $number, $domain )`
- `_nx( $singular, $plural, $number, $context, $domain )`

**JavaScript (WordPress i18n)**:
- `__( text, domain )`
- `_x( text, context, domain )`
- `_n( single, plural, number, domain )`

**Rules**:
- Never change the text domain (second parameter)
- Never change the context (in `_x()` functions)
- Only edit the string content (first parameter for most functions)
- Preserve any translation comments above the function

### Placeholders in Translatable Strings

**Common placeholders**:
- `%s` = string
- `%d` = integer
- `%1$s`, `%2$s` = positional string placeholders
- `%1$d`, `%2$d` = positional integer placeholders

**Rules**:
- Never remove placeholders
- Placeholders can be reordered for grammar (use positional like `%1$s`)
- The meaning must stay consistent with what's passed to `sprintf()`

**Example**:
```php
// Before
sprintf( __( 'You have %d new messages', 'textdomain' ), $count )

// After (correct)
sprintf( __( '%d new messages', 'textdomain' ), $count )

// After (wrong - removed placeholder)
__( 'New messages', 'textdomain' )
```

### WordPress UI Conventions

**Match WordPress admin style**:
- WordPress uses Title Case for many buttons and menu items
- WordPress uses sentence case for most notices and messages
- Study the WordPress admin UI to match the established patterns

**Common WordPress terms** (use these for consistency):
- "Post" (not "Article" or "Entry")
- "Publish" (not "Post" as a verb for publishing)
- "Trash" (not "Delete" for moving to trash)
- "Permanently Delete" (for actual deletion)
- "Dashboard" (not "Home" or "Overview")
- "Settings" (not "Preferences" or "Configuration")

---

## Length Guidelines

### Ideal Lengths

**Buttons**: 1-3 words
- "Save", "Save Changes", "Add New Post"

**Labels**: 1-4 words
- "API Key", "Post Title", "Display Settings"

**Tooltips**: 5-15 words (1-2 sentences max)
- "Displays related posts below your content."

**Error messages**: 10-20 words (1-2 sentences)
- "Could not save settings. Check your permissions and try again."

**Success messages**: 2-4 words
- "Settings saved.", "Post published."

**Empty states**: 10-20 words (2 sentences)
- "No posts yet. Create your first post to get started."

**Headings**: 2-5 words
- "General Settings", "Recent Posts"

### When Length Matters Most

**Critical for brevity**:
- Buttons (space constrained)
- Success messages (quick confirmation)
- Column headers (limited space)
- Mobile UI (smaller screens)

**Can be longer for clarity**:
- Error messages (need to be helpful)
- Tooltips (explaining features)
- Empty states (guiding users)
- Onboarding (first-time explanations)

---

---

## Voice Attribute Scales

Move beyond vague "human, not robotic" guidance by defining your product's voice on specific scales. This creates consistent, intentional personality.

### How to Use Voice Scales

Define your product's voice on these 1-10 scales, then apply consistently across all copy.

### 1. Formality Scale

**1 = Very casual** ("Hey! Let's do this")
**10 = Very formal** ("Please proceed with the configuration process")

**Recommended for WordPress plugins**: 4-6 (friendly professional)

**Examples at different levels:**

- **Level 3 (casual)**: "Let's get started" | "Oops, that didn't work"
- **Level 5 (balanced)**: "Get started" | "Could not save settings"
- **Level 7 (formal)**: "Begin setup" | "Settings could not be saved"

### 2. Enthusiasm Scale

**1 = Flat, neutral** ("Task complete.")
**10 = Very excited** ("Awesome! You did it!")

**Recommended**: 3-4 (positive but not over-the-top)

**Examples at different levels:**

- **Level 2 (minimal)**: "Saved." | "Post published."
- **Level 4 (moderate)**: "Settings saved." | "Your post is now live."
- **Level 7 (high)**: "Great! Settings saved." | "Congratulations! Your post is live!"

### 3. Technical Precision Scale

**1 = Oversimplified** ("Make it go faster")
**10 = Highly technical** ("Optimize LCP via preload directives")

**Recommended**: Match your audience
- Developer tools: 7-8
- Marketing tools: 4-5
- General plugins: 5-6

**Examples at different levels:**

- **Level 4 (simple)**: "Speed up your site"
- **Level 6 (balanced)**: "Improve page load speed"
- **Level 8 (technical)**: "Optimize Core Web Vitals (LCP, FID, CLS)"

### 4. Humor/Playfulness Scale

**1 = Never humorous** (purely functional)
**10 = Frequently playful** (personality in most copy)

**Recommended**: 2-3 (occasional warmth, no jokes)

**Safe moments for warmth (Level 3)**:
- Onboarding: "You're all set. Nice work."
- Empty states: "Nothing here yet. Time to create something."
- First-time milestones: "Your first post is live!"

**Avoid humor in**:
- Error messages
- Security warnings
- Data loss scenarios
- Loading states

### Example Voice Profiles

**Stripe-style** (Financial/Developer tool):
- Formality: 6 (professional, precise)
- Enthusiasm: 2 (neutral, confident)
- Technical: 8 (precise terminology)
- Humor: 1 (never)

**Notion-style** (Productivity tool):
- Formality: 4 (friendly, approachable)
- Enthusiasm: 5 (encouraging)
- Technical: 5 (accessible explanations)
- Humor: 4 (occasional wit)

**WordPress Admin-style** (CMS):
- Formality: 5 (professional but friendly)
- Enthusiasm: 3 (positive, not excited)
- Technical: 6 (uses WP terminology)
- Humor: 2 (minimal, contextual)

### How to Define Your Voice

In Step 2 (Proposal), include a section:

```markdown
## Voice Profile for [Plugin Name]

Based on analysis of existing copy and product positioning:

- **Formality**: 5/10 (Friendly professional)
  - Example: "Get started" not "Hey, let's do this!"
- **Enthusiasm**: 3/10 (Positive but measured)
  - Example: "Settings saved." not "Awesome! Saved!"
- **Technical**: 6/10 (WordPress-aware, accessible)
  - Example: "Choose post types" not "Select CPTs" or "Pick content"
- **Humor**: 2/10 (Occasional warmth only)
  - Example: "You're all set" in onboarding, purely functional elsewhere
```

---

## Building Trust Through Copy

Trust is built through transparency, setting expectations, and providing safety nets. This is especially critical for tools handling user data, SEO, payments, or site performance.

### Transparency Patterns

**Data Handling & Privacy:**
```
✅ "We store your API key securely and never share it with third parties"
✅ "This data stays on your server. We never see it."
✅ "We use Google Analytics to improve this plugin. View our privacy policy."
✅ "Your content is analyzed locally. Nothing is sent to our servers."
```

**Processing Visibility:**
```
✅ "Analyzing 1,247 posts..."
✅ "Fetching fresh data from Google Search Console..."
✅ "This happens automatically every night at 3am"
✅ "Processing... This usually takes 30 seconds"
```

**What's Happening Behind the Scenes:**
```
✅ "Connecting to WordPress.org API..."
✅ "Checking for updates in background (won't slow down your site)"
✅ "Building sitemap... Found 347 pages so far"
```

### Safety Nets & Reversibility

**Undo/Restore Options:**
```
✅ "You can undo this for the next 30 days"
✅ "Changed your mind? Restore from trash anytime."
✅ "Press Esc to cancel"
✅ "Deleted by mistake? [Undo] (available for 30 seconds)"
```

**Save Progress:**
```
✅ "Your changes are safe. Try again when ready."
✅ "Draft auto-saved at 3:42pm"
✅ "Connection lost. Your changes are saved locally and will sync when you're back online."
```

**Non-Destructive First:**
```
✅ "Move to trash" (can be restored) before "Delete permanently"
✅ "Disable" before "Uninstall"
✅ "Archive" (reversible) rather than "Delete"
```

### Setting Expectations

**Time Estimates:**
```
✅ "This takes about 2 minutes"
✅ "Processing... (usually takes 30 seconds)"
✅ "Initial sync may take 5-10 minutes for large sites"
✅ "Analyzing... 45% complete"
```

**What Happens Next:**
```
✅ "Your card won't be charged until the trial ends on Dec 15, 2026"
✅ "We'll email you 3 days before your trial ends"
✅ "Changes take effect immediately"
✅ "Updates happen automatically in the background"
```

**Frequency/Schedule:**
```
✅ "Checks for updates daily at 3am"
✅ "Data refreshes every 6 hours"
✅ "Runs once when you publish a post"
```

### Credibility Signals (When Appropriate)

Use sparingly and only if verifiable:

```
✅ "Trusted by 50,000+ WordPress sites"
✅ "Used by The New York Times, TechCrunch, and 1,200+ publishers"
✅ "A+ rating from Google PageSpeed Insights"
✅ "WordPress.org 5-star rated plugin"
```

**Avoid:**
- Fake urgency: "Only 2 spots left!"
- Exaggerated claims: "10,000% increase!"
- Meaningless metrics: "Award-winning!" (which award?)
- Unverifiable stats: "Best plugin ever!"

### Permission & Consent

**Explicit Consent:**
```
✅ "Send anonymous usage data to help improve this plugin? [Yes] [No]"
✅ "Enable automatic updates? You can change this anytime in Settings."
✅ "Share crash reports with developers? This helps us fix bugs faster."
```

**Respect User Choice:**
```
✅ "You can disable this anytime in Settings"
✅ "Cancel your subscription anytime. No questions asked."
✅ "Delete your data permanently anytime"
```

---

## Emotion-Aware Error Framework

Errors frustrate users. Great error messages reduce that frustration by being clear, helpful, and blame-free. Use a four-tier approach.

### Tier 1: Prevention (Before Errors Happen)

**Goal**: Stop errors before they occur

**Patterns:**

**Inline Hints:**
```
Password: [________________]
Must be at least 8 characters
```

**Real-time Validation:**
```
API Key: [abcdefgh________________]
✓ Looks good (32 characters required)

Email: [user@example]
⚠ Email appears incomplete
```

**Smart Defaults:**
```
Cache duration: [24 hours ▼]
(Recommended: 24 hours for most sites)
```

**Constraints:**
```
[Save] button disabled until all required fields are filled
```

### Tier 2: Inline Validation (During Input)

**Goal**: Immediate, gentle feedback as user types or interacts

**Patterns:**

**As User Types:**
```
API key: [abcd1234________________]
⚠ Must be 32 characters (currently 8)
```

**On Blur (Field Loses Focus):**
```
Email: [notanemail]
✗ Email address appears invalid
```

**Progressive Enhancement:**
```
Password: [abc]
Weak

Password: [Abc123]
Good

Password: [Abc123!@#]
Strong ✓
```

### Tier 3: Error Messages (After Submission)

**Goal**: Clear problem statement + specific solution

**Structure**: `[What happened]. [Why it might have happened]. [What to do next].`

**Simple Error (Single Cause):**
```
"API key is invalid. Check your key in Settings > API and try again."
```

**Complex Error (Multiple Possible Causes):**
```
"Could not connect to Google Analytics.

Possible reasons:
• API key is incorrect
• Your Google account doesn't have access to this property
• API quota exceeded for today

What to do next:
1. Verify your API key in Settings
2. Check permissions in your Google Analytics account
3. If quota exceeded, try again in a few hours

[View Settings] [Try Again]"
```

**Error with Context Preservation:**
```
"Could not save your post, but your content is safe.

The connection to the server timed out.

Try again now, or save as a draft and we'll sync when you're back online.

[Save Draft] [Try Again]"
```

**Permission Error:**
```
"You don't have permission to publish posts.

This might be because:
• Your user role is set to Contributor (can only submit for review)
• An admin needs to approve your posts

Contact your site admin to request publishing permissions.

[Save as Draft] [Submit for Review]"
```

### Tier 4: Recovery (After Error)

**Goal**: Easy recovery, preserve user's work

**Auto-Save Pattern:**
```
"Error saving, but don't worry — we auto-saved your work 30 seconds ago.

[Recover Auto-Saved Version] [Try Saving Again]"
```

**Undo Pattern:**
```
"Deleted 15 posts [Undo]"

(Shows for 30 seconds, then fades)
```

**Resume Pattern:**
```
"Welcome back! We saved your progress from yesterday.

[Continue where you left off] [Start fresh]"
```

**Smart Support Contact:**
```
"Still having trouble?

[Email Support with Error Details]

This will include:
• Error type and time
• Your WordPress version
• Active plugins
• (No personal data sent)

[Send Error Report]"
```

### Error Severity Levels

**Critical (Red, Blocking):**
- User cannot proceed
- Data at risk
- Immediate action required

Example: "Payment failed. Your subscription will expire in 2 days. [Update Payment Method]"

**Warning (Yellow, Cautionary):**
- Can proceed but shouldn't
- Potential issues ahead
- User should reconsider

Example: "Publishing without an SEO title may reduce search visibility. [Add Title] [Publish Anyway]"

**Info (Blue, FYI):**
- No action needed
- Helpful context
- Dismissible

Example: "This feature is in beta. Report issues to our support team. [Dismiss]"

---

## WordPress Context Awareness

WordPress has distinct contexts with different audiences and constraints. Tailor copy accordingly.

### Admin (wp-admin) vs Frontend

**Admin Context**

**Audience**: Site owners, editors, admins (more technical)

**Can Use:**
- WordPress terminology: "permalink", "slug", "custom post type", "meta box", "taxonomy"
- Technical language
- Assume familiarity with WP admin UI

**Example:**
```
"Choose which post types to include in your XML sitemap.

Custom post types are automatically detected.

[✓] Posts
[✓] Pages
[✓] Products (WooCommerce)
[ ] Media Attachments"
```

**Frontend Context**

**Audience**: End users, site visitors (less technical)

**Avoid:**
- WordPress jargon
- Technical admin details
- Implementation details

**Example:**
```
"Loading more articles..."
"Search results for 'wordpress'"
"Posted on January 15, 2026"
```

### Settings Page vs Post Editor

**Settings Page**: User has time, focused on configuration

**Characteristics:**
- Can be more detailed
- Explain consequences
- Link to documentation
- Group related settings

**Example:**
```
Enable automatic updates
Keep your site secure and up-to-date automatically.

Updates run in the background without affecting site performance. You'll be notified by email after each update.

[Enable Automatic Updates]

[Learn more about update safety →]"
```

**Post Editor**: User is writing, wants to stay in flow

**Characteristics:**
- Minimal, inline
- Don't interrupt writing flow
- Quick actions only
- Essential info only

**Example:**
```
SEO Title: [___________________________]  [?]

(Tooltip: "How your post appears in search results")
```

### Meta Box vs Block Editor Sidebar

**Classic Meta Box**: Distinct area below editor

**Characteristics:**
- More vertical space
- Can have longer labels
- Traditional form fields

**Block Editor Sidebar**: Compact, shares space

**Characteristics:**
- Shorter labels essential
- Use icons + tooltips
- Collapsible sections

**Example:**

Classic Meta Box:
```
SEO Meta Description:
[Textarea]

Write a compelling description (150-160 characters) that summarizes this post for search engines.
```

Block Sidebar:
```
Meta description  [?]
[Textarea]

(Tooltip: "Search engine description. 150-160 chars recommended.")
```

### Technical vs Non-Technical Users

**Developer/Technical Tools**

Can use:
- Technical terms: "API", "JSON", "HTTP", "REST endpoint", "webhook"
- Code examples
- Advanced options visible

**Example:**
```
API Endpoint: https://api.example.com/v1/
Authentication: Bearer Token
Rate Limit: 100 requests/hour

[Test Connection]
```

**Non-Technical/Marketing Tools**

Avoid/Explain:
- Simplify technical terms
- Use analogies
- Progressive disclosure for advanced options

**Example:**
```
Connect your Google account
This lets us show your website stats.

[Connect Google Account]

[Show advanced options ▼]
  API Key (optional): [_____________]
  For developers: Use a custom API key instead of OAuth
```

---

## Accessibility in Copy

Accessible copy ensures everyone can use your product, including users with disabilities, screen reader users, and those with cognitive differences.

### Screen Reader Friendliness

**Descriptive Link Text:**

❌ **Bad:**
- "Click here"
- "Read more"
- "Learn more"
- "[Download]"

✅ **Good:**
- "Read the SEO optimization guide"
- "Learn about schema markup"
- "Download the plugin user manual (PDF, 2.5 MB)"
- "View the full documentation"

**Descriptive Button Labels:**

❌ **Icon-only button** (without aria-label or visible text):
```html
<button><icon-trash /></button>
```

✅ **Icon with accessible text:**
```html
<button aria-label="Delete post">
  <icon-trash />
</button>
```

or better:
```html
<button>
  <icon-trash /> Delete
</button>
```

**Form Errors Must Be Associated:**

❌ **Unassociated error:**
```html
<input type="email" />
<span style="color: red;">Email is invalid</span>
```

✅ **Properly associated:**
```html
<input type="email" aria-describedby="email-error" aria-invalid="true" />
<span id="email-error">Email address appears invalid</span>
```

**Dynamic Updates Announced:**

Use aria-live regions for status changes:
```html
<div aria-live="polite" aria-atomic="true">
  Settings saved.
</div>
```

This announces "Settings saved" to screen readers.

### Plain Language (8th Grade Reading Level)

**Techniques:**
- Short sentences (15-20 words average)
- Common words over jargon
- Active voice
- One idea per sentence
- Break complex ideas into steps

**Before** (College level, 28 words, passive):
```
"In order to facilitate the optimization of your website's search engine visibility metrics, the appropriate meta tag configuration must be implemented in accordance with current SEO best practices and guidelines."
```

**After** (8th grade, clear, active):
```
"Add meta tags to help search engines find your content. This improves your search rankings."
```

### Inclusive Language

**Gender-Neutral:**

❌ Avoid:
- "He/she", "his/her"
- "Guys" (for mixed groups)
- "Manpower"

✅ Use:
- "They/their" (singular they is now standard)
- "Everyone", "folks", "team"
- "Workforce", "staff"

**Person-First for Disabilities:**

❌ Avoid:
- "Blind user"
- "Disabled people"
- "Handicapped"

✅ Use:
- "User with visual impairment"
- "User using a screen reader"
- "People with disabilities"

**Avoid Ableist Language:**

❌ Avoid:
- "Dummy data" → "Sample data"
- "Sanity check" → "Consistency check"
- "Crazy", "insane" for intensity → "Surprising", "unexpected"

**Cultural Assumptions:**

❌ Avoid:
- Idioms that don't translate: "home run", "slam dunk", "low-hanging fruit"
- US-centric formats: "12/15/2026" (ambiguous)
- Single currency: "$99"

✅ Use:
- Clear, literal language: "big win", "easy tasks"
- International date formats: "December 15, 2026" or "2026-12-15"
- Multiple currencies or user's locale: "$99 USD" or detect user currency

**Color-Independent Copy:**

❌ Don't rely on color alone:
```
"Fields in red are required"
"Click the green button"
```

✅ Include text + icon + color:
```
"Required fields are marked with an asterisk (*) and highlighted"
"Click Save (green button with checkmark icon)"
```

---

## Onboarding & First-Time Experiences

First impressions matter. Onboarding copy should reduce anxiety, build confidence, and set users up for success.

### Welcome Messages

**Goal**: Set expectations, reduce anxiety, build excitement (measured)

**Pattern**: Welcome + What you'll do + Time estimate + CTA

**Good:**
```
"Welcome to SureRank

In the next 2 minutes, you'll:
• Connect your Google account
• Choose what to optimize
• See your first SEO insights

Let's get started."
```

**Bad:**
```
"Welcome! We're so excited to have you here! SureRank is an amazing SEO tool that will transform your website and unlock incredible traffic growth. Let's dive into the powerful world of search optimization and take your site to the next level!"
```

### Setup Wizards

**Step Titles**: Show progress and value, not just numbers

❌ Generic:
- "Step 1 of 5"
- "Setup - Part 2"

✅ Value-focused:
- "Connect account (1 of 3)"
- "Choose settings (2 of 3)"
- "View results (3 of 3)"

✅ Even better (show flow):
```
Step 1: Connect → Step 2: Configure → Step 3: Launch
         ^
    (you are here)
```

**Step Content**: Focus on benefit, show time, allow skips

```
Connect Google Analytics

This lets you see which pages get the most traffic.

Takes about 30 seconds.

[Connect Google Account]

[Skip for now - you can connect later]
```

### First-Time Empty States

**Different from recurring empty states**. First-timers need education + encouragement.

**First-Time Empty State:**
```
"Welcome to Analytics

You haven't connected a data source yet.

Choose an option to get started:
• Connect Google Analytics (recommended, takes 2 min)
• Import historical data (if switching from another tool)
• Start from scratch (begin tracking now)

Not sure? [Watch 1-minute intro video]"
```

**Recurring Empty State** (user knows the product):
```
"No data for this date range

Try:
• Expanding your date range
• Checking your filters
• Viewing a different report"
```

### Progressive Onboarding

Don't dump all features at once. Introduce features as they become relevant.

**First visit**: Core value only
```
"Create your first post

Share your ideas with the world.

[Create Post]"
```

**After first post published**: Introduce discovery
```
"Nice! Your post is live.

Next: Help people find it
• Add an SEO title
• Write a meta description
• Submit to search engines

[Optimize for Search]"
```

**After 5 posts**: Introduce analytics
```
"You've published 5 posts!

Want to see which ones perform best?

[Connect Analytics]"
```

### Tooltip Progression

**First time seeing a feature**: Educational
```
"SEO Title (appears in search results)

This is what Google shows in search results. Make it compelling to increase clicks.

Recommended length: 50-60 characters."
```

**After user has used it 5+ times**: Minimal
```
"SEO Title (50-60 chars)"
```

---

## Checklist for Every String (Enhanced)

Before approving any string change, verify:

**Clarity & Content:**
- [ ] Is it clear and specific?
- [ ] Is it as brief as possible without losing meaning?
- [ ] Is it technically accurate?
- [ ] Does it avoid banned phrases and clichés?

**Tone & Voice:**
- [ ] Is it positive in tone?
- [ ] Does it sound human, not robotic or AI-generated?
- [ ] Does it match the defined voice scales (formality, enthusiasm, technical, humor)?
- [ ] Is the tone appropriate for the user's emotional state (anxious, confident, frustrated)?

**Structure & Style:**
- [ ] Does it follow the established casing pattern?
- [ ] Does it use correct punctuation?
- [ ] Does it avoid hyphens (except technical terms)?
- [ ] Is it consistent with similar strings elsewhere?

**User Psychology:**
- [ ] Does it consider who the user is (novice/expert)?
- [ ] Does it match the task context (routine/critical/first-time)?
- [ ] Does it provide actionable guidance (especially for errors)?
- [ ] Is it at the right level of information disclosure (must/should/could know)?

**Trust & Safety:**
- [ ] Does it set clear expectations (time, consequences, next steps)?
- [ ] Does it provide safety nets where appropriate (undo, save, restore)?
- [ ] Is it transparent about what's happening behind the scenes?

**Accessibility:**
- [ ] Is it understandable at ~8th grade reading level?
- [ ] Does link/button text describe the action (not "click here")?
- [ ] Does it use inclusive language?
- [ ] Does it avoid relying on color alone to convey meaning?

**Technical Integrity:**
- [ ] If it has placeholders, are they preserved exactly?
- [ ] If it's translatable, is the wrapper intact?
- [ ] Will it translate well to other languages (avoid idioms)?

**WordPress Context:**
- [ ] Is it appropriate for its context (admin vs frontend, settings vs editor)?
- [ ] Does it match the user's technical level?
- [ ] Does it use consistent WordPress terminology?

If the answer to any of these is "no", revise the string.
