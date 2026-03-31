# User Psychology & Context Framework

This framework helps you write copy that resonates with users based on their emotional state, task context, and experience level. World-class products like Stripe, Figma, and Notion use these principles to create exceptional user experiences.

## Core Principle: Write for Users, Not UI Elements

Every piece of copy should consider:
1. **Who is the user?** (novice, expert, frustrated, confident)
2. **What are they trying to do?** (routine task, first-time setup, troubleshooting)
3. **How are they feeling?** (anxious, confused, confident, delighted)
4. **What do they need to know?** (must-know, should-know, could-know)

---

## User Emotional States

### 1. New & Uncertain

**Characteristics:**
- First time using the feature or product
- Unsure what to expect
- Needs reassurance and guidance
- Benefits from education and hand-holding

**Copy approach:**
- Provide more context and explanation
- Set clear expectations ("This will take 2 minutes")
- Offer next steps explicitly
- Use encouraging, reassuring tone
- Show progress indicators
- Explain unfamiliar terms

**Examples:**

❌ **Generic**: "No posts"
✅ **User-centered**: "No posts yet. Create your first post to get started."

❌ **Generic**: "Enable notifications"
✅ **User-centered**: "Get notified when posts are published. You can change this anytime in Settings."

❌ **Generic**: "API key required"
✅ **User-centered**: "Connect your Google Analytics account. We'll walk you through it step by step."

**Onboarding pattern:**
```
"Welcome to [Product]

In the next 2 minutes, you'll:
• Connect your account
• Choose your settings
• See your first results

Let's get started."
```

---

### 2. Experienced & Confident

**Characteristics:**
- Regular user, knows the product
- Wants efficiency and speed
- Doesn't need hand-holding
- Values advanced options and shortcuts

**Copy approach:**
- Minimal, efficient copy
- Provide keyboard shortcuts
- Reduce confirmation dialogs for routine actions
- Show advanced options readily
- Assume familiarity with terminology

**Examples:**

❌ **Too hand-holdy**: "Are you sure you want to save these settings? This will update your configuration and apply the changes to your site. Click Save to proceed."
✅ **Efficient**: "Save changes?" [Save] [Cancel]

❌ **Too verbose**: "You haven't created any posts yet. To create your first post, click the Add New Post button below."
✅ **Efficient**: "No posts. [Add New Post]"

**Pro tip pattern:**
```
"Pro tip: Press Ctrl+S to save
Type '/' for quick actions
Shift+Click to select multiple"
```

---

### 3. Frustrated (Error State)

**Characteristics:**
- Something went wrong
- Feels blocked or stuck
- May have lost work
- Needs clarity and a path forward
- Potentially anxious or annoyed

**Copy approach:**
- Maximum clarity about what happened
- Zero blame ("you failed", "you entered")
- Clear explanation of why it might have happened
- Specific, actionable next steps
- Preserve their work when possible
- Show empathy without being condescending

**Examples:**

❌ **Blaming**: "You entered an invalid API key"
✅ **Neutral**: "API key is invalid. Check your key in Settings and try again."

❌ **Vague**: "Error occurred"
✅ **Clear**: "Could not save settings. This might be a permissions issue. Check that you're logged in as an admin."

❌ **Not actionable**: "Connection failed"
✅ **Actionable**: "Could not connect to server. Check your internet connection and try again."

**Complex error pattern:**
```
"Could not process your payment. Your card wasn't charged.

Possible reasons:
• Card declined by your bank
• Insufficient funds
• Incorrect card details

What to do next:
1. Check your card details
2. Try a different payment method
3. Contact your bank if issues persist"
```

---

### 4. Uncertain (Loading/Processing)

**Characteristics:**
- Waiting for something to happen
- Unsure if it's working or stuck
- May abandon if wait feels too long
- Needs reassurance that progress is happening

**Copy approach:**
- Always show progress for operations >2 seconds
- Set time expectations when possible
- Explain what's happening, not just "loading"
- Allow cancellation for long operations
- Update status as operation progresses

**Examples:**

❌ **Generic**: "Loading..."
✅ **Informative**: "Analyzing your site... (usually takes 30 seconds)"

❌ **Generic**: "Please wait"
✅ **Informative**: "Connecting to Google Analytics..."

❌ **No context**: "Processing..."
✅ **With context**: "Processing 347 posts... 45% complete"

**Long operation pattern:**
```
"Analyzing 1,247 links

This may take 2-3 minutes.

Status: Checking homepage... (5% complete)
[Cancel]"
```

---

### 5. High Stakes

**Characteristics:**
- About to do something destructive or irreversible
- Needs to understand consequences
- Wants escape hatches and undo options
- May need extra confirmation

**Copy approach:**
- State consequences explicitly
- Provide undo/restore options when possible
- Use extra confirmation for destructive actions
- Be clear about what can and cannot be undone
- Consider "type to confirm" for critical operations

**Examples:**

❌ **Unclear**: "Delete post?"
✅ **Clear consequences**: "This will permanently delete this post. This cannot be undone. [Delete] [Cancel]"

❌ **No safety net**: "Remove all data? [OK] [Cancel]"
✅ **With safety net**: "Move all posts to trash? You can restore them for 30 days. [Move to Trash] [Cancel]"

**Destructive action pattern:**
```
"This will permanently delete 347 posts. This cannot be undone.

Type DELETE to confirm: [___________]

[Cancel]"
```

**Safety net pattern:**
```
"Archive these posts?

You can restore them anytime from the Archive.

[Archive] [Cancel]"
```

---

### 6. Successful/Accomplished

**Characteristics:**
- Just completed a task or milestone
- Feeling positive and productive
- Deserves acknowledgment
- Doesn't need excessive celebration

**Copy approach:**
- Match celebration to effort invested
- Acknowledge meaningful milestones
- Be genuine, never patronizing
- Confirm the benefit, not just the action
- Don't overdo enthusiasm

**Examples:**

Routine action:
- ❌ "Awesome! You successfully saved your settings!"
- ✅ "Settings saved."

First-time setup:
- ❌ "Settings saved."
- ✅ "You're all set. Your site is now optimized for search engines."

Complex task completion:
- ❌ "Task complete."
- ✅ "Nice work. Your custom schema is now active and visible to search engines."

**Milestone pattern:**
```
"Your first post is live!

What's next:
• Share it on social media
• Track performance in Analytics
• Write your next post"
```

---

## Task Context

### What is the User Trying to Accomplish?

Copy should reflect the user's goal, not just describe the UI element.

**Examples:**

UI-focused (❌):
- "Enable notifications"
- "Set cache duration"
- "Choose post types"

Goal-focused (✅):
- "Get notified when posts are published"
- "Control how long to store cached data"
- "Choose which content appears in your sitemap"

**Pattern: Feature → Benefit**

| Feature Description | Benefit-Focused |
|-------------------|-----------------|
| "Enable SEO optimization" | "Improve your search rankings" |
| "Set meta title" | "Control how your page appears in search results" |
| "Configure analytics" | "Track your site's performance" |

---

## Progressive Disclosure

Not all information should be visible at once. Layer information based on necessity.

### Three Levels of Information

**1. Primary (Must Know)**
- Always visible
- Essential for completing the task
- Brief, clear, actionable

Example: "API key:" [input field]

**2. Secondary (Should Know)**
- Available via tooltip, help icon, or inline hint
- Provides context or explanation
- Helps users make informed decisions

Example tooltip: "API key connects your site to Google Analytics. Find it in your Google Analytics account under Admin > API Access."

**3. Tertiary (Could Know)**
- Available via "Learn more" link or documentation
- Detailed information for those who want it
- Full explanations, edge cases, advanced options

Example link: "Learn more about API security →"

### Progressive Disclosure in Action

**Good example:**

```
Cache duration: [24 hours ▼]  [?]

Tooltip: "How long to store cached data before refreshing. Longer cache = faster site but less fresh data."

[Show advanced options]
  ↓ (when clicked)
  Cache key prefix: [surerank_cache_]
  Use object cache: [Yes/No]

[Learn more about caching →]
```

**Bad example:**

```
Cache Duration Configuration:
This setting controls the duration for which cached data is stored in the transient cache before being invalidated and refreshed from the source. Longer cache durations improve performance by reducing database queries but may result in stale data being displayed. The cache key prefix is prepended to all cache keys to prevent conflicts with other plugins. Object caching can be enabled if your server supports it (requires Memcached or Redis). For more information about cache strategies, see our documentation.

[24 hours ▼]
```

---

## User Segment Patterns

### Novice Users

**Needs:**
- More context and explanation
- Reassurance and confidence-building
- Clear next steps
- Forgiving error messages
- Educational empty states

**Copy patterns:**

Settings field:
```
API key: [________________]  [?]

Where to find: Google Analytics > Admin > API Access

Why we need it: This connects your site to Google Analytics so you can see traffic data.
```

Error:
```
"Could not connect to Google Analytics.

This might be because:
• Your API key isn't entered yet
• The key is incorrect
• Your Google account doesn't have access

Try this:
1. Double-check your API key in Settings
2. Make sure you copied the entire key
3. Verify you have admin access in Google Analytics

Need help? [Contact support]"
```

Empty state:
```
"Welcome to Analytics

You haven't connected a data source yet.

Choose an option to get started:
• Connect Google Analytics (recommended)
• Import historical data
• Start tracking from scratch

Each option takes about 2 minutes. [?]"
```

---

### Expert Users

**Needs:**
- Efficiency and speed
- Advanced options upfront
- Keyboard shortcuts
- Minimal confirmations
- Concise copy

**Copy patterns:**

Settings field:
```
API key: [________________]
Ctrl+S to save
```

Error:
```
"API auth failed. Check key in Settings."
```

Empty state:
```
"No data for selected period

• Expand date range
• Check filters
• Try different report

[?]"
```

Advanced mode toggle:
```
[Simple] [Advanced]

When Advanced:
• Show all options
• No confirmation dialogs
• Assume technical knowledge
• Provide raw data access
```

---

## Context-Specific Emotional Mapping

### First-Time Experiences

**Emotion**: Uncertain, hopeful, cautious

**Copy approach:**
- Welcoming and encouraging
- Set clear expectations
- Show progress
- Build confidence incrementally

**Pattern:**
```
"Welcome! Let's get you set up.

Step 1 of 3: Connect your account
This takes about 30 seconds.

[Continue]"
```

---

### Routine Operations

**Emotion**: Confident, task-focused

**Copy approach:**
- Get out of the way
- Enable shortcuts
- Minimal confirmations
- Fast feedback

**Pattern:**
```
"Saved" (brief toast notification)
```

---

### Error Recovery

**Emotion**: Frustrated, blocked

**Copy approach:**
- Empathize without condescending
- Be specific about the problem
- Provide clear recovery path
- Preserve user's work

**Pattern:**
```
"We couldn't save your changes, but they're safe.

The connection to the server timed out.

Try again now, or save locally and we'll sync when you're back online.

[Save Locally] [Try Again]"
```

---

### Destructive Actions

**Emotion**: Cautious, needs certainty

**Copy approach:**
- Crystal clear consequences
- Escape hatches when possible
- Extra confirmation
- Undo options

**Pattern:**
```
"Delete 15 posts?

This moves them to Trash. You can restore them for 30 days.

[Move to Trash] [Cancel]"
```

---

### Achievements/Milestones

**Emotion**: Accomplished, proud

**Copy approach:**
- Genuine acknowledgment
- Not patronizing
- Highlight the benefit achieved
- Suggest next steps

**Pattern:**
```
"Published your 100th post!

Your site now has over 200,000 words of content.

What's next:
• Update your sitemap
• Share your milestone
• Analyze top performers"
```

---

## Practical Application Checklist

For every string you audit, ask:

**User State:**
- [ ] Who is this user? (novice/expert/frustrated/confident)
- [ ] What's their emotional state right now?
- [ ] What just happened before they see this?

**Task Context:**
- [ ] What is the user trying to accomplish?
- [ ] Is this a routine or critical task?
- [ ] What's the consequence of this action?

**Information Hierarchy:**
- [ ] Is this must-know, should-know, or could-know?
- [ ] Is it at the right level of disclosure?
- [ ] Could this be briefer with a tooltip/learn more link?

**Tone Match:**
- [ ] Does the tone match the user's emotional state?
- [ ] Is it too casual/formal for the context?
- [ ] Is it appropriately enthusiastic (or neutral)?

**Actionability:**
- [ ] Does the user know what to do next?
- [ ] Are consequences clear?
- [ ] Are there escape hatches if needed?

---

## Examples from World-Class Products

### Stripe: Trust Through Transparency

**Context**: Payment form (high stakes, anxiety)

```
"Your card won't be charged until the trial ends on Dec 15, 2026.

We'll email you 3 days before your trial ends.

Cancel anytime. No questions asked."
```

**Why it works:**
- Addresses anxiety directly ("won't be charged")
- Sets specific expectations (exact date)
- Removes fear barrier ("cancel anytime")
- Builds trust (transparency about process)

---

### Figma: Progressive Disclosure

**Context**: Empty component library (novice, learning)

```
"No components yet

Components let you reuse designs across files.

Create a component:
1. Select layers
2. Press Ctrl+Alt+K

[Learn more about components →]"
```

**Why it works:**
- Explains what (components)
- Explains why (reuse designs)
- Shows how (keyboard shortcut for power users)
- Offers deeper learning (link)

---

### Notion: Appropriate Personality

**Context**: Empty database (novice, first-time)

```
"This database is empty

But it doesn't have to be.

Click 'New' or press Ctrl+N to add your first entry.

Pro tip: Type '/' anywhere to see all the things you can add."
```

**Why it works:**
- Friendly tone matches casual context
- Encouraging ("doesn't have to be")
- Multiple paths (click or keyboard)
- Bonus learning for power users (slash commands)

---

### Slack: Context-Aware Help

**Context**: User is stuck (frustrated)

```
"Can't find what you're looking for?

Try:
• Checking #general channel
• Searching for keywords
• Asking @channel for help

[Search] [Browse channels]"
```

**Why it works:**
- Acknowledges frustration
- Multiple specific recovery paths
- Immediate action buttons
- Progressive options (self-serve → ask others)

---

### GitHub: Clear Consequences

**Context**: Destructive action (high stakes)

```
"This action cannot be undone. This will permanently delete the username/repo repository, wiki, issues, and comments.

Please type username/repo to confirm.

[I understand the consequences, delete this repository]"
```

**Why it works:**
- Crystal clear consequence upfront
- Specific about what will be lost
- Extra confirmation (type to confirm)
- Button text includes "consequences" acknowledgment

---

## Summary: User-Centered Copy Principles

1. **Start with the user's emotional state**, not the UI element
2. **Match tone to context**: cautious for high stakes, encouraging for first-time, efficient for routine
3. **Layer information**: Must-know → Should-know → Could-know
4. **Acknowledge emotions** without being condescending
5. **Be specific and actionable**, especially in error states
6. **Build trust through transparency**: set expectations, show progress, explain consequences
7. **Adapt to user expertise**: novice gets more context, expert gets efficiency
8. **Focus on goals and benefits**, not just features
9. **Provide escape hatches**: undo, cancel, save progress
10. **Celebrate appropriately**: match enthusiasm to effort invested

**Remember**: Great copy is invisible when things go right, and invaluable when things go wrong.
