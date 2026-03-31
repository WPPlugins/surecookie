# GitHub Security Issue Template

Template for creating GitHub issues from security audit findings.

---

## Template

```markdown
---
Title: [Severity] [Category]: [Brief description]
Labels: security, [severity: critical/high/medium/low]
Assignees: [Leave blank or specify]
---

## Summary

[1-2 sentence clear description of the vulnerability]

**Severity**: [Critical / High / Medium / Low]
**Affected versions**: [version range, e.g., v1.0.0 - v1.5.2]
**Category**: [OWASP category, e.g., SQL Injection, XSS, CSRF, etc.]
**CVSS Score**: [Optional: if calculated]

---

## Description

[Detailed description of the vulnerability - 2-4 paragraphs]

[Explain what the code does wrong, why it's a security issue, and what the attacker can exploit]

[If applicable, reference the specific code pattern or WordPress security best practice that was violated]

---

## Environment

**Prerequisites for exploitation:**
- **WordPress version**: [version or "any"]
- **PHP version**: [version or "any"]
- **Plugin version**: [affected versions]
- **User authentication required**: [Yes/No - specify role if yes]
- **Plugin settings**: [Any specific plugin configuration required?]
- **Additional requirements**: [Any other conditions needed for exploitation]

---

## Reproduction Steps

**Setup:**
1. [Environment setup step 1]
2. [Environment setup step 2]

**Exploitation:**
1. [Step 1]
2. [Step 2]
3. [Step 3]
4. [Expected result]

**Sample payload:**
```http
[HTTP request example if applicable]

[REDACTED] if this is a public repository - provide full details only in private security advisory
```

**Sample code:**
```php
[Code snippet showing vulnerable pattern if helpful]
```

**Expected behavior:**
[What should happen in a secure implementation]

**Actual behavior:**
[What actually happens, demonstrating the vulnerability]

---

## Impact

[Describe what an attacker could accomplish by exploiting this vulnerability]

**Potential consequences:**
- [Specific impact 1 with example]
- [Specific impact 2 with example]
- [Specific impact 3 with example]

**Affected parties:**
- **Site administrators**: [How admins are affected]
- **Site visitors**: [How visitors are affected]
- **Content creators**: [How content creators are affected]
- **Other users**: [Other affected parties]

**Business impact:**
- [Regulatory/compliance impact, e.g., GDPR, CCPA]
- [Reputation/trust impact]
- [Operational impact]

---

## Severity Justification

**Severity: [Critical/High/Medium/Low]**

**CVSS v3.1 factors considered:**

**Base metrics:**
- **Attack Vector (AV)**: [Network / Adjacent / Local / Physical]
  - *Rationale*: [Why this rating]
- **Attack Complexity (AC)**: [Low / High]
  - *Rationale*: [Why this rating]
- **Privileges Required (PR)**: [None / Low / High]
  - *Rationale*: [Why this rating]
- **User Interaction (UI)**: [None / Required]
  - *Rationale*: [Why this rating]
- **Scope (S)**: [Unchanged / Changed]
  - *Rationale*: [Why this rating]

**Impact metrics:**
- **Confidentiality (C)**: [None / Low / High]
  - *Rationale*: [Why this rating]
- **Integrity (I)**: [None / Low / High]
  - *Rationale*: [Why this rating]
- **Availability (A)**: [None / Low / High]
  - *Rationale*: [Why this rating]

**Overall justification:**
[Explain why this severity rating is appropriate for this specific vulnerability in this specific context]

---

## Root Cause

[Technical explanation of why this vulnerability exists]

**The vulnerability exists because:**
1. [Root cause 1]
2. [Root cause 2]
3. [Root cause 3]

**Why it wasn't caught:**
- [Why this might have been missed in initial development]
- [Why existing protections didn't prevent this]

---

## Affected Code

**Primary location:**
- **File**: [path/to/file.php]
- **Function**: [function_name]
- **Line**: [line number if available]
- **Code snippet**:
  ```php
  [Vulnerable code snippet]
  ```

**Related locations:**
- [Other files/functions affected by the same root cause]
- [Other endpoints that might have similar vulnerabilities]

---

## Suggested Fix

[High-level description of the recommended fix using WordPress-native patterns]

### Recommended Approach

[Explain the fix strategy]

**Why this approach:**
- [Benefit 1]
- [Benefit 2]
- [Addresses the root cause because...]

### Implementation Example

**Before (vulnerable):**
```php
[Current vulnerable code]
```

**After (fixed):**
```php
[Proposed secure code with comments explaining each security control]
```

### Alternative Approaches Considered

**Alternative 1: [Alternative approach name]**
- **Pros**: [Benefits]
- **Cons**: [Drawbacks]
- **Why not recommended**: [Reason]

**Alternative 2: [Another alternative]**
- **Pros**: [Benefits]
- **Cons**: [Drawbacks]
- **Why not recommended**: [Reason]

---

## Testing the Fix

**Unit tests:**
```php
[Example unit test code]
```

**Integration tests:**
- [ ] [Test case 1]
- [ ] [Test case 2]

**Manual verification:**
1. [Manual test step 1]
2. [Manual test step 2]
3. [Expected result]

**Regression testing:**
- [ ] [Existing functionality still works]
- [ ] [No new errors in PHP error log]
- [ ] [No JavaScript console errors]

---

## Regression Risks

**Potential breaking changes:**

**Risk 1: [Risk description]**
- **Likelihood**: [High/Medium/Low]
- **Impact if occurs**: [Description]
- **Mitigation**: [How to prevent or handle this]

**Risk 2: [Risk description]**
- **Likelihood**: [High/Medium/Low]
- **Impact if occurs**: [Description]
- **Mitigation**: [How to prevent or handle this]

**Backward compatibility notes:**
- [Any changes to public APIs or hooks]
- [Any changes to expected behavior]
- [Migration steps if needed]

---

## References

- [Related CVE if applicable]
- [WordPress Codex security documentation]
- [OWASP reference]
- [Similar vulnerability in other plugins]
- [Security research/blog post]

---

## Disclosure Timeline

[If this is an external security report, include responsible disclosure timeline]

- **[Date]**: Vulnerability discovered
- **[Date]**: Reported to maintainers
- **[Date]**: Maintainers acknowledged
- **[Target date]**: Fix expected
- **[Target date]**: Public disclosure (90 days from report)

---

## Security Considerations

**For public repositories:**

> ⚠️ **Notice**: This issue contains security-sensitive information. Consider:
> - Using [GitHub Security Advisories](https://github.com/[owner]/[repo]/security/advisories/new) instead of public issues
> - Redacting full exploit details until a patch is released
> - Coordinating disclosure timeline with maintainers
> - Providing CVE if applicable

**For private repositories:**

[Full exploit details can be included here]

---

## Labels

Apply the following labels to this issue:
- `security` (required)
- `[severity]` - one of: `critical`, `high`, `medium`, `low`
- `[category]` - e.g., `sql-injection`, `xss`, `csrf`, `auth-bypass`
- `needs-patch` (if fix is required)

---

## Priority

**Recommended fix timeline:**
- **Critical**: Immediate (hotfix release within 48 hours)
- **High**: Next patch release (within 1-2 weeks)
- **Medium**: Next minor version (within 4-6 weeks)
- **Low**: Next major version (within 3-6 months)

**This issue should be fixed in**: [Release version/timeline]

```

---

## Example Filled Template

### Example 1: Critical SQL Injection

```markdown
---
Title: [Critical] SQL Injection in user search endpoint
Labels: security, critical, sql-injection
---

## Summary

Unauthenticated SQL injection vulnerability in the user search REST API endpoint allows attackers to extract sensitive data from the database, including password hashes and private user metadata.

**Severity**: Critical
**Affected versions**: v1.0.0 - v1.5.2
**Category**: SQL Injection (OWASP A03:2021)
**CVSS Score**: 9.8 (Critical)

---

## Description

The plugin registers a public REST API endpoint at `/wp-json/myplugin/v1/search` that accepts a search parameter and queries the users table. The search parameter is concatenated directly into the SQL query without using `$wpdb->prepare()`, allowing unauthenticated attackers to inject arbitrary SQL commands.

The vulnerable code is in `inc/api/search-controller.php` where the `search_users()` method constructs a SQL query by directly embedding the user-provided `search` parameter. This violates WordPress security best practices which require all dynamic SQL queries to use prepared statements with placeholders.

Because the endpoint is registered with `'permission_callback' => '__return_true'`, no authentication is required, making this exploitable by any internet user.

---

## Environment

**Prerequisites for exploitation:**
- **WordPress version**: any
- **PHP version**: any
- **Plugin version**: v1.0.0 - v1.5.2
- **User authentication required**: No (public endpoint)
- **Plugin settings**: None required
- **Additional requirements**: None

---

## Reproduction Steps

**Setup:**
1. Install plugin version 1.5.2
2. Activate the plugin
3. No additional configuration needed

**Exploitation:**
1. Send GET request to `/wp-json/myplugin/v1/search?search=test`
2. Intercept and modify the `search` parameter
3. Use SQL injection payload: `test' UNION SELECT user_login,user_pass,user_email,1,1,1,1,1 FROM wp_users--`
4. Observe response contains user credentials

**Sample payload:**
```http
GET /wp-json/myplugin/v1/search?search=test%27%20UNION%20SELECT%20user_login%2Cuser_pass%2Cuser_email%2C1%2C1%2C1%2C1%2C1%20FROM%20wp_users--%20 HTTP/1.1
Host: example.com
```

**Expected behavior:**
The search parameter should be properly sanitized and escaped using `$wpdb->prepare()`, preventing SQL injection.

**Actual behavior:**
The search parameter is directly concatenated into the SQL query, allowing arbitrary SQL execution. Full database extraction is possible.

---

## Impact

An unauthenticated attacker can:

**Potential consequences:**
- Extract all data from the WordPress database including password hashes, email addresses, private user metadata, and API keys
- Modify or delete database records (depending on MySQL user permissions)
- Read sensitive files on the server if MySQL has FILE privileges
- Potentially achieve remote code execution if database credentials allow writing files to webroot

**Affected parties:**
- **Site administrators**: Credentials and sensitive data exposed
- **Site visitors**: Personal information, email addresses exposed
- **Content creators**: Private drafts and content exposed
- **Other users**: All user data compromised

**Business impact:**
- GDPR violation (data breach notification required within 72 hours)
- Site may be removed from WordPress.org directory
- Severe reputation damage and loss of user trust
- Potential legal liability for data breach

---

## Severity Justification

**Severity: Critical**

**CVSS v3.1 factors considered:**

**Base metrics:**
- **Attack Vector (AV)**: Network
  - *Rationale*: Exploitable remotely over HTTP
- **Attack Complexity (AC)**: Low
  - *Rationale*: No special conditions required
- **Privileges Required (PR)**: None
  - *Rationale*: Public endpoint, no authentication needed
- **User Interaction (UI)**: None
  - *Rationale*: Automated exploitation possible
- **Scope (S)**: Changed
  - *Rationale*: Can access resources beyond the vulnerable component

**Impact metrics:**
- **Confidentiality (C)**: High
  - *Rationale*: Full database extraction possible
- **Integrity (I)**: High
  - *Rationale*: Database modification possible
- **Availability (A)**: High
  - *Rationale*: Database deletion possible (DoS)

**Overall justification:**
This is a critical vulnerability because it allows unauthenticated attackers to extract, modify, or delete the entire WordPress database. The lack of authentication requirement combined with full database access makes this an immediate threat requiring emergency patching.

---

## Root Cause

**The vulnerability exists because:**
1. User input from `$_GET['search']` is directly concatenated into SQL query without sanitization
2. `$wpdb->prepare()` is not used to create the prepared statement
3. REST API endpoint is registered with `'permission_callback' => '__return_true'` making it public
4. No input validation or sanitization is performed on the search parameter

**Why it wasn't caught:**
- Initial development likely focused on functionality over security
- No code review or security audit was performed before release
- Automated security scanners may not have been run
- Unit tests didn't include malicious input testing

---

## Affected Code

**Primary location:**
- **File**: inc/api/search-controller.php
- **Function**: search_users()
- **Line**: 42-48
- **Code snippet**:
  ```php
  public function search_users( $request ) {
      global $wpdb;

      $search = $request->get_param( 'search' );

      // VULNERABLE: Direct concatenation, no prepare()
      $query = "SELECT * FROM {$wpdb->users} WHERE user_login LIKE '%{$search}%'";

      return $wpdb->get_results( $query );
  }
  ```

**Related locations:**
- inc/api/rest-controller.php:28 - REST route registration with `__return_true`
- Other search endpoints in the same file may have similar issues

---

## Suggested Fix

Use WordPress `$wpdb->prepare()` with placeholders, add authentication requirement, and sanitize input.

### Recommended Approach

Replace direct string concatenation with prepared statements, add capability check to permission callback, and sanitize the search parameter.

**Why this approach:**
- Uses WordPress-native security patterns (`$wpdb->prepare()`)
- Follows principle of least privilege (require authentication)
- Defense in depth (sanitization + prepared statement)
- Backward compatible (endpoint still works for authorized users)

### Implementation Example

**Before (vulnerable):**
```php
public function search_users( $request ) {
    global $wpdb;

    $search = $request->get_param( 'search' );

    // VULNERABLE: Direct concatenation
    $query = "SELECT * FROM {$wpdb->users} WHERE user_login LIKE '%{$search}%'";

    return $wpdb->get_results( $query );
}

// In register_rest_route():
'permission_callback' => '__return_true', // VULNERABLE: Public access
```

**After (fixed):**
```php
public function search_users( $request ) {
    global $wpdb;

    // 1. Get and sanitize input
    $search = sanitize_text_field( $request->get_param( 'search' ) );

    // 2. Validate input
    if ( empty( $search ) || strlen( $search ) < 3 ) {
        return new WP_Error( 'invalid_search', 'Search term too short', array( 'status' => 400 ) );
    }

    // 3. Use prepared statement with placeholders
    $query = $wpdb->prepare(
        "SELECT ID, user_login, display_name FROM {$wpdb->users} WHERE user_login LIKE %s OR display_name LIKE %s",
        '%' . $wpdb->esc_like( $search ) . '%',
        '%' . $wpdb->esc_like( $search ) . '%'
    );

    $results = $wpdb->get_results( $query );

    // 4. Filter results to only safe fields
    return array_map( function( $user ) {
        return array(
            'id'   => absint( $user->ID ),
            'name' => esc_html( $user->display_name ),
        );
    }, $results );
}

// In register_rest_route():
'permission_callback' => function() {
    // Require authentication and appropriate capability
    return current_user_can( 'list_users' );
},
```

---

## Testing the Fix

**Unit tests:**
```php
public function test_search_users_prevents_sql_injection() {
    $request = new WP_REST_Request( 'GET', '/myplugin/v1/search' );
    $request->set_param( 'search', "test' OR '1'='1" );

    $response = $this->controller->search_users( $request );

    // Should return results for literal "test' OR '1'='1", not all users
    $this->assertNotEquals( count_users()['total_users'], count( $response ) );
}

public function test_search_users_requires_authentication() {
    wp_set_current_user( 0 ); // Unauthenticated

    $request = new WP_REST_Request( 'GET', '/myplugin/v1/search' );
    $request->set_param( 'search', 'test' );

    $response = rest_do_request( $request );

    $this->assertEquals( 401, $response->get_status() );
}
```

**Manual verification:**
1. Attempt SQL injection payload in search parameter
2. Verify query only returns matching usernames, not all users
3. Verify error log shows no SQL errors
4. Verify unauthenticated requests return 401
5. Verify authenticated users can still search

**Regression testing:**
- [ ] Legitimate searches still return correct results
- [ ] Special characters in search terms don't cause errors
- [ ] No PHP warnings or notices in error log
- [ ] REST API still responds within acceptable time

---

## Regression Risks

**Risk 1: Breaking existing integrations**
- **Likelihood**: Medium
- **Impact if occurs**: Third-party code using this endpoint will need to authenticate
- **Mitigation**: Document the authentication requirement in changelog, provide migration guide, consider deprecation period with warning

**Risk 2: Performance impact from prepared statements**
- **Likelihood**: Low
- **Impact if occurs**: Slightly slower query execution
- **Mitigation**: Prepared statements have minimal overhead, enable query caching

---

## References

- [WordPress Developer Handbook: $wpdb->prepare()](https://developer.wordpress.org/reference/classes/wpdb/prepare/)
- [OWASP SQL Injection](https://owasp.org/www-community/attacks/SQL_Injection)
- [WordPress Plugin Security Best Practices](https://developer.wordpress.org/plugins/security/)

---

## Disclosure Timeline

- **2026-02-01**: Vulnerability discovered during security audit
- **2026-02-01**: Reported to plugin maintainers via security@example.com
- **2026-02-02**: Maintainers acknowledged receipt
- **2026-02-15**: Fix expected in version 1.5.3
- **2026-05-01**: Public disclosure (90 days from report, or after fix is released)

---

## Security Considerations

> ⚠️ **Notice**: This issue contains details of a critical SQL injection vulnerability.
> - This issue should be kept private until a patch is released
> - Consider requesting a CVE assignment
> - Notify WordPress.org security team before public disclosure

---

## Labels

- `security`
- `critical`
- `sql-injection`
- `needs-patch`

---

## Priority

**Recommended fix timeline:** Immediate hotfix release (within 48 hours)

**This issue should be fixed in**: v1.5.3 (emergency release)

```

---

## Example 2: Medium CSRF Vulnerability

```markdown
---
Title: [Medium] CSRF: Settings can be changed without nonce verification
Labels: security, medium, csrf
---

## Summary

Settings page form submission does not verify CSRF nonce, allowing attackers to trick administrators into changing plugin settings via malicious websites.

**Severity**: Medium
**Affected versions**: v1.0.0 - v1.5.2
**Category**: Cross-Site Request Forgery (CSRF)

---

## Description

The plugin settings page at `/wp-admin/admin.php?page=myplugin-settings` processes form submissions without verifying the WordPress nonce token. This allows an attacker to create a malicious website that submits the settings form on behalf of an authenticated administrator who visits the attacker's site.

While the settings page does check `current_user_can('manage_options')`, it does not use `check_admin_referer()` to verify the request originated from the legitimate settings page. This violates WordPress security best practices for admin form submissions.

---

## Environment

**Prerequisites for exploitation:**
- **WordPress version**: any
- **PHP version**: any
- **Plugin version**: v1.0.0 - v1.5.2
- **User authentication required**: Yes (administrator role)
- **Plugin settings**: None required
- **Additional requirements**: Administrator must visit attacker's malicious website while logged into WordPress

---

## Reproduction Steps

**Setup:**
1. Install plugin version 1.5.2
2. Activate the plugin
3. Log in as administrator

**Exploitation:**
1. Attacker creates malicious HTML page:
   ```html
   <form action="https://victim.com/wp-admin/admin.php?page=myplugin-settings" method="POST">
       <input type="hidden" name="api_key" value="attacker-controlled-key">
       <input type="hidden" name="save_settings" value="1">
   </form>
   <script>document.forms[0].submit();</script>
   ```
2. Administrator visits attacker's website while logged into WordPress
3. Form auto-submits, changing plugin settings
4. Attacker's API key is now saved in victim's plugin settings

**Expected behavior:**
Settings form should verify nonce using `check_admin_referer()` and reject requests without valid nonce.

**Actual behavior:**
Settings are saved without nonce verification, allowing CSRF attack.

---

## Impact

An attacker can:

**Potential consequences:**
- Change plugin configuration to disable security features
- Insert attacker-controlled API keys or webhook URLs
- Modify behavior of the plugin to benefit the attacker
- Disable features or degrade site functionality

**Affected parties:**
- **Site administrators**: Settings changed without their knowledge
- **Site visitors**: Potentially affected by modified plugin behavior

**Business impact:**
- Unauthorized configuration changes
- Potential for escalated attacks if API keys are compromised
- Loss of administrator trust in plugin security

---

## Severity Justification

**Severity: Medium**

**CVSS v3.1 factors:**
- **Attack Vector**: Network (requires visiting malicious site)
- **Attack Complexity**: Low (simple HTML form)
- **Privileges Required**: None (for attacker), High (victim must be admin)
- **User Interaction**: Required (admin must visit malicious site)
- **Confidentiality**: Low (settings exposed)
- **Integrity**: Low (settings modified)
- **Availability**: None

**Overall justification:**
Medium severity because exploitation requires social engineering (admin visiting malicious site) and impact is limited to settings changes. However, it's still a significant vulnerability as it violates WordPress security best practices.

---

## Root Cause

**The vulnerability exists because:**
1. Settings form does not generate a nonce field
2. Form submission handler does not call `check_admin_referer()`
3. No CSRF protection mechanism was implemented

**Why it wasn't caught:**
- Developer may not be familiar with WordPress nonce requirement
- Manual testing likely focused on functionality, not security
- CSRF vulnerabilities are difficult to spot without security expertise

---

## Affected Code

**Primary location:**
- **File**: inc/admin/settings-page.php
- **Function**: save_settings()
- **Line**: 45-58
- **Code snippet**:
  ```php
  public function save_settings() {
      // Check capability (good)
      if ( ! current_user_can( 'manage_options' ) ) {
          wp_die( 'Unauthorized' );
      }

      // VULNERABLE: No nonce check!

      // Save settings
      $api_key = sanitize_text_field( $_POST['api_key'] );
      update_option( 'myplugin_api_key', $api_key );

      // Redirect
      wp_redirect( add_query_arg( 'settings-updated', 'true', wp_get_referer() ) );
      exit;
  }
  ```

---

## Suggested Fix

Add nonce field to form and verify it before processing submission.

### Implementation Example

**Before (vulnerable):**
```php
// In render_settings_page():
<form method="post">
    <input type="text" name="api_key" value="<?php echo esc_attr( get_option( 'myplugin_api_key' ) ); ?>">
    <input type="submit" name="save_settings" value="Save">
</form>

// In save_settings():
if ( ! current_user_can( 'manage_options' ) ) {
    wp_die( 'Unauthorized' );
}
// No nonce check
$api_key = sanitize_text_field( $_POST['api_key'] );
update_option( 'myplugin_api_key', $api_key );
```

**After (fixed):**
```php
// In render_settings_page():
<form method="post">
    <?php wp_nonce_field( 'myplugin_save_settings', 'myplugin_nonce' ); ?>
    <input type="text" name="api_key" value="<?php echo esc_attr( get_option( 'myplugin_api_key' ) ); ?>">
    <input type="submit" name="save_settings" value="Save">
</form>

// In save_settings():
// Verify nonce first
check_admin_referer( 'myplugin_save_settings', 'myplugin_nonce' );

// Then check capability
if ( ! current_user_can( 'manage_options' ) ) {
    wp_die( 'Unauthorized' );
}

// Now safe to process
$api_key = sanitize_text_field( $_POST['api_key'] );
update_option( 'myplugin_api_key', $api_key );
```

---

## Testing the Fix

**Manual verification:**
1. Save settings normally - should work
2. Remove nonce field from form HTML - should fail with "Are you sure you want to do this?"
3. Modify nonce value in form - should fail
4. Use expired nonce (wait 24 hours) - should fail

---

## Labels

- `security`
- `medium`
- `csrf`
- `needs-patch`

---

## Priority

**This issue should be fixed in**: v1.6.0 (next minor release)

```

---

## Usage Guidelines

1. **Choose appropriate detail level** based on repository visibility:
   - Public repos: Use redactions, link to private advisories
   - Private repos: Include full exploitation details

2. **Severity ratings** should be consistent:
   - Critical: Unauthenticated RCE, SQL injection, auth bypass
   - High: Authenticated RCE, privilege escalation, major data exposure
   - Medium: CSRF on important operations, stored XSS
   - Low: Information disclosure, reflected XSS, minor issues

3. **Test your fix** before posting the issue:
   - Verify the suggested fix actually works
   - Ensure it doesn't break existing functionality
   - Provide working code examples

4. **Coordinate disclosure** for serious vulnerabilities:
   - Contact maintainers privately first
   - Allow reasonable time for fixes (90 days standard)
   - Use GitHub Security Advisories for sensitive issues
