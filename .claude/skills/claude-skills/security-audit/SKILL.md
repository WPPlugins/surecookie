---
name: security-audit
description: Use this skill when the user asks to "audit the plugin/theme/code for security", "perform a security audit", "review the codebase for vulnerabilities", "find security issues", mentions "comprehensive security review", or needs a full WordPress security assessment (plugins, themes, or custom code) with verified findings and GitHub issue generation.
version: 2.0.0
---

# Security Audit Skill

Comprehensive security audits for WordPress plugins/themes/code.

## Overview

Systematic security assessment covering:
- Input validation & sanitization
- Output escaping
- Authentication & authorization
- SQL injection
- XSS (Stored, Reflected, DOM)
- CSRF protection
- Direct file access
- Path traversal
- Information disclosure
- WordPress-specific vulnerabilities

**ASSUMPTION:** Production code - security issues impact real users.

---

## Phase 0: Plan

**Goal:** Define audit scope

**Q:** Scope?
- Full codebase audit
- Specific areas (admin/frontend/AJAX/REST)
- Pre-deployment review
- Bug bounty follow-up

**Q:** Repository?
- GitHub URL
- Base branch
- How to run locally

**Q:** Priority focus?
- High-risk areas (AJAX, REST, file uploads)
- User-reported issues
- External integrations

**STOP if:** Cannot access code or run locally

**Create plan checklist:**
- [ ] Scope defined
- [ ] Priority areas identified
- [ ] Local environment working
- [ ] Git branch determined

**Unresolved questions:** [List any]

**Wait for approval before proceeding.**

---

## Phase 1: Attack Surface Discovery

**Goal:** Find all entry points

**Parallel discovery:**

**Group 1 - AJAX endpoints:**
- Grep `wp_ajax_`
- Grep `add_action.*ajax`
- Check nonce verification
- Check capability checks

**Group 2 - REST API:**
- Grep `register_rest_route`
- Check permission callbacks
- Check sanitization callbacks

**Group 3 - File operations:**
- Grep `file_get_contents|file_put_contents`
- Grep `fopen|fwrite|fread`
- Grep `$_FILES`
- Check path validation

**Group 4 - Database queries:**
- Grep `$wpdb->query|$wpdb->get_`
- Grep `prepare|%s|%d`
- Check for direct user input

**Group 5 - User input:**
- Grep `$_GET|$_POST|$_REQUEST`
- Grep `$_COOKIE|$_SERVER`
- Check sanitization

**Output:** Attack surface map (entry points, data flow)

See `references/wp-attack-surface.md` for detailed patterns.

---

## Phase 2: Vulnerability Scan

**Goal:** Find security issues

**For each attack surface area:**

**Authentication & Authorization:**
- [ ] Nonce verification (`wp_verify_nonce`, `check_ajax_referer`)
- [ ] Capability checks (`current_user_can`)
- [ ] Direct file access protection
- [ ] Authentication bypass scenarios

**Input Validation:**
- [ ] User input sanitized (`sanitize_*` functions)
- [ ] Type validation (integers, emails, URLs)
- [ ] Whitelist validation (allowed values)
- [ ] Length/format validation

**Output Escaping:**
- [ ] HTML output escaped (`esc_html`, `esc_attr`)
- [ ] URL output escaped (`esc_url`)
- [ ] JavaScript output escaped (`esc_js`)
- [ ] Allowed HTML sanitized (`wp_kses`)

**SQL Injection:**
- [ ] Prepared statements used (`$wpdb->prepare`)
- [ ] Placeholders correct (`%s`, `%d`, `%f`)
- [ ] No direct user input in queries
- [ ] Table names validated

**XSS Protection:**
- [ ] Stored XSS: All DB data escaped on output
- [ ] Reflected XSS: All request data escaped
- [ ] DOM XSS: Client-side scripts secure

**CSRF Protection:**
- [ ] Nonces on all forms
- [ ] Nonces on AJAX requests
- [ ] Nonces on REST endpoints (if needed)

**File Operations:**
- [ ] File uploads validated (type, size, extension)
- [ ] Path traversal prevented (no `../`)
- [ ] File permissions correct
- [ ] Execution prevented (`.htaccess`)

**Findings format:**

| ID | Type | Severity | File | Line | Description |
|----|------|----------|------|------|-------------|
| V001 | SQLi | Critical | `inc/ajax.php` | 45 | User input in query without prepare |
| V002 | XSS | High | `admin/settings.php` | 78 | Unescaped output |

**Severity:**
- **Critical:** RCE, auth bypass, SQLi (write)
- **High:** Stored XSS, privilege escalation, SQLi (read)
- **Medium:** Reflected XSS, CSRF, IDOR
- **Low:** Info disclosure, low-impact issues

See `references/audit-categories.md` for complete methodology.

---

## Phase 3: Verification

**Goal:** Confirm vulnerabilities exist

**For each finding:**
1. Read vulnerable code
2. Trace data flow (input → processing → output)
3. Identify attack vector
4. Verify exploitability (if possible)
5. Document proof of concept

**STOP if:** Cannot verify vulnerability (mark as "Needs verification")

**Output:** Verified findings with attack vectors

---

## Phase 4: Group & Prioritize

**Goal:** Organize findings

**Group by pattern:**
- "Missing nonce verification" - 8 AJAX handlers
- "Unescaped output" - 15 locations
- "Unprepared SQL queries" - 3 queries

**Prioritize:**
- **P0 (Critical):** Fix immediately
- **P1 (High):** Fix within 1 week
- **P2 (Medium):** Fix within 1 month
- **P3 (Low):** Fix in next release

**Remediation plan:**
1. **Immediate** (P0: 2-4 hours)
2. **Short-term** (P1: 1-2 days)
3. **Medium-term** (P2: 1 week)
4. **Long-term** (P3: next release)

**Present findings and wait for approval.**

---

## Phase 5: Multi-Expert Review

**Goal:** Validate findings

**Review as 4 experts:**

1. **Security Specialist:** Severity correct? Attack vector accurate? Complete fix needed?
2. **WordPress Expert:** WP-specific context? Native functions available? Best practices followed?
3. **Senior Developer:** False positive? Code context changes assessment? Fix complexity?
4. **DevOps Engineer:** Deployment risk? Backwards compatibility? Testing strategy?

**Reconcile:** Final severity, fix recommendations, deployment notes

---

## Phase 6: Create GitHub Issues

**Goal:** Generate actionable issues

**Use GitHub CLI:**
```bash
# Master tracking issue
gh issue create \
  --title "[Security Audit] Findings Report - [N] vulnerabilities" \
  --body-file /tmp/master-issue.md \
  --label security,audit

# Individual issues
for vuln in V001 V002 V003; do
  gh issue create \
    --title "[Security] $vuln - [Type]" \
    --body-file /tmp/issue-$vuln.md \
    --label security,[severity]
done
```

**Issue format:**
```markdown
## Summary

[1-2 sentence vulnerability description]

**Severity:** [Critical/High/Medium/Low]
**Type:** [SQLi/XSS/CSRF/Auth/etc.]
**CVSS:** [Score if applicable]

## Vulnerability Details

**Attack Vector:** [How to exploit]
**Impact:** [What attacker can do]
**Prerequisites:** [Auth required? Special conditions?]

## Affected Code

**File:** `inc/ajax.php:45`

\`\`\`php
// Vulnerable code
$id = $_POST['id'];
$wpdb->query("DELETE FROM table WHERE id = $id");
\`\`\`

## Proof of Concept

[Steps to reproduce]

## Recommended Fix

\`\`\`php
// Fixed code
$id = absint($_POST['id']);
$wpdb->query($wpdb->prepare("DELETE FROM table WHERE id = %d", $id));
\`\`\`

## References

- [OWASP]
- [WordPress Security]
- [Related CVE]

## Disclosure

**Status:** [Private/Coordinated/Public]
**Timeline:** [Fix by date]
```

See `references/github-issue-template.md` for complete template.

---

## Phase 7: Deliverables

**Create audit report:**

**1. Executive Summary**
- Total vulnerabilities found
- Severity breakdown (Critical/High/Medium/Low)
- Overall risk assessment
- Recommended timeline

**2. Technical Findings**
- Detailed findings by category
- Attack vectors
- Code locations
- Proof of concepts
- Fix recommendations

**3. Remediation Plan**
- Immediate actions (P0)
- Short-term actions (P1)
- Medium-term actions (P2)
- Long-term improvements (P3)

**4. Testing Guide**
- How to verify fixes
- Security testing procedures
- Regression testing checklist

**Save to:** `security-audit-report-[date].md`

---

## Phase 8: Optional Coordinated Disclosure

**Q:** Public disclosure needed?

**If yes:**

**Coordinated disclosure timeline:**
1. **Day 0:** Report to vendor (private)
2. **Day 30:** Follow-up if no response
3. **Day 60:** Provide fix deadline
4. **Day 90:** Public disclosure (with or without fix)

**Disclosure channels:**
- WordPress Plugin Security Team
- WPScan Vulnerability Database
- CVE if applicable
- Security mailing lists

**STOP if:** User doesn't approve disclosure

See `references/disclosure-guidelines.md` for procedures.

---

## Quality Checklist

Before marking complete:

- [ ] All priority areas scanned
- [ ] Vulnerabilities verified
- [ ] Findings grouped and prioritized
- [ ] Expert review completed
- [ ] GitHub issues created
- [ ] Audit report written
- [ ] Testing guide provided
- [ ] False positives documented
- [ ] No sensitive data in issues (if private)
- [ ] Disclosure timeline coordinated (if public)

---

## Common WordPress Vulnerabilities

**Top 10:**
1. **Missing nonce verification** (CSRF)
2. **Unescaped output** (XSS)
3. **Missing capability checks** (Auth bypass)
4. **Unprepared SQL queries** (SQLi)
5. **Unsanitized file uploads**
6. **Path traversal** (Direct file access)
7. **Insecure deserialization**
8. **Weak randomness** (Predictable tokens)
9. **Information disclosure** (Error messages, debug data)
10. **Rate limiting missing** (Brute force, DoS)

**WordPress-specific:**
- Direct file access without `ABSPATH` check
- Admin AJAX without `is_admin()` check
- REST routes without permission callbacks
- Options updated without capability checks
- Shortcode injection
- Widget XSS

See `references/common-vulnerabilities.md` for detailed patterns.

---

## Verification Commands

**Static analysis:**
```bash
# Check for common issues
grep -r "wp_ajax_" --include="*.php" .
grep -r "register_rest_route" --include="*.php" .
grep -r "\$_GET\|\$_POST\|\$_REQUEST" --include="*.php" .
grep -r "\$wpdb->query" --include="*.php" .
```

**Automated scanning:**
```bash
# WPScan
wpscan --url http://localhost:8080 --enumerate vp

# PHP security scanner
./vendor/bin/phpcs --standard=WordPress-VIP .

# RIPS (commercial)
# Snyk (commercial)
```

**Manual testing:**
- Proxy (Burp Suite, OWASP ZAP)
- Browser DevTools
- Postman (API testing)
- SQLMap (SQL injection)

See `references/security-testing.md` for complete procedures.

---

## References

Detailed guidance (keep extended content here):
- `references/wp-attack-surface.md` - WordPress entry points
- `references/audit-categories.md` - Security categories
- `references/common-vulnerabilities.md` - Vulnerability patterns
- `references/github-issue-template.md` - Issue format
- `references/disclosure-guidelines.md` - Responsible disclosure
- `references/security-testing.md` - Testing procedures
- `examples/sample-audit-report.md` - Complete example

---

## Notes

- Verify all vulnerabilities (no false positives)
- Group by pattern (easier remediation)
- Use WordPress native functions
- Coordinate disclosure if public
- Small, focused GitHub issues
- Test attack vectors
- Document proof of concepts
- Write for long-term security posture
