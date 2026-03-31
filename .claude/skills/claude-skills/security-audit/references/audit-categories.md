# Security Audit Categories Reference

Comprehensive list of security categories for WordPress plugin audits, mapped to OWASP Top 10 and WordPress-specific vulnerabilities.

---

## OWASP Top 10 Categories

### 1. Broken Access Control (A01:2021)

**WordPress Context:** Users accessing admin functions, viewing/editing others' content, bypassing permission checks

#### Subcategories

**1.1 Missing Authentication**
- Public endpoints that should require login
- Admin AJAX handlers accessible to unauthenticated users
- REST API endpoints with no authentication requirement

**What to look for:**
```php
// VULNERABLE: Admin action accessible to everyone
add_action( 'wp_ajax_nopriv_delete_user', 'delete_user_handler' );

// VULNERABLE: REST endpoint with no authentication
'permission_callback' => '__return_true'
```

**Common false positives:**
- Public REST endpoints for reading published posts (expected behavior)
- Public AJAX for contact forms (expected if properly rate-limited)

**WordPress functions that mitigate:**
- `is_user_logged_in()` - Check if user is authenticated
- Only register `wp_ajax_*` without `nopriv` variant

---

**1.2 Missing Authorization (Capability Checks)**
- Authenticated users performing actions beyond their role
- Using generic capabilities for specific operations
- Not checking post/object ownership

**What to look for:**
```php
// VULNERABLE: Only checks authentication, not authorization
if ( is_user_logged_in() ) {
    $wpdb->query( "DELETE FROM posts WHERE id = {$_POST['id']}" );
}

// VULNERABLE: Too generic capability
if ( current_user_can( 'edit_posts' ) ) {
    // Delete ANY post, not just user's own posts
    wp_delete_post( $_POST['post_id'] );
}
```

**Common false positives:**
- `manage_options` for plugin-wide settings (correct usage)
- Admin-only pages behind `is_admin()` AND capability check

**WordPress functions that mitigate:**
- `current_user_can( 'capability' )` - Check user capabilities
- `current_user_can( 'edit_post', $post_id )` - Check object-specific permissions
- Object-specific caps: `edit_post`, `delete_post`, `edit_user`, etc.

---

**1.3 Insecure Direct Object References (IDOR)**
- Accessing/modifying objects by ID without ownership verification
- Predictable IDs allowing enumeration

**What to look for:**
```php
// VULNERABLE: Can view any user's private data
$user_id = $_GET['user_id'];
$private_data = get_user_meta( $user_id, 'private_notes', true );
echo $private_data;

// VULNERABLE: Can edit any post
$post_id = $_POST['post_id'];
if ( current_user_can( 'edit_posts' ) ) {
    wp_update_post( array( 'ID' => $post_id, 'post_content' => $_POST['content'] ) );
}
```

**Common false positives:**
- Admin viewing all users' data (expected with proper capability check)
- Public post IDs are enumerable (expected WordPress behavior)

**WordPress functions that mitigate:**
- `current_user_can( 'edit_post', $post_id )` - Checks ownership automatically
- `get_current_user_id()` - Compare with object owner
- `wp_get_current_user()` - Get current user object for comparison

---

### 2. Cryptographic Failures (A02:2021)

**WordPress Context:** Passwords, API keys, sensitive data storage and transmission

#### Subcategories

**2.1 Plaintext Storage of Sensitive Data**
- API keys, passwords, secrets stored without encryption
- Sensitive data in publicly accessible options

**What to look for:**
```php
// VULNERABLE: API key stored in plaintext
update_option( 'my_api_key', $_POST['api_key'] );

// VULNERABLE: Password stored without hashing
update_user_meta( $user_id, 'custom_password', $_POST['password'] );
```

**Common false positives:**
- WordPress core already handles password hashing via `wp_set_password()`
- API keys for non-sensitive services (e.g., Google Fonts API)

**WordPress functions that mitigate:**
- `wp_hash_password( $password )` - Hash passwords
- Options table is not publicly accessible (but can leak via SQL injection or backups)

---

**2.2 Insecure Transmission**
- Sending sensitive data over HTTP instead of HTTPS
- Not enforcing SSL for admin/login

**What to look for:**
```php
// VULNERABLE: Forcing HTTP for API calls
$url = str_replace( 'https://', 'http://', $api_url );
wp_remote_get( $url );

// VULNERABLE: Not checking SSL for sensitive operations
// (No is_ssl() check before processing credit cards)
```

**Common false positives:**
- WordPress core enforces HTTPS for admin if FORCE_SSL_ADMIN is set
- External APIs that don't support HTTPS (rare, but exists)

**WordPress functions that mitigate:**
- `is_ssl()` - Check if current request is HTTPS
- `FORCE_SSL_ADMIN` constant - Enforce HTTPS for admin
- `wp_remote_get()` uses HTTPS by default if URL specifies it

---

### 3. Injection (A03:2021)

**WordPress Context:** SQL injection, command injection, code injection

#### Subcategories

**3.1 SQL Injection**
- User input concatenated into SQL queries
- `$wpdb->prepare()` not used or misused

**What to look for:**
```php
// VULNERABLE: Direct concatenation
$query = "SELECT * FROM {$wpdb->prefix}posts WHERE title = '{$_GET['search']}'";
$results = $wpdb->get_results( $query );

// VULNERABLE: prepare() misused (no placeholder)
$query = $wpdb->prepare( "SELECT * FROM posts WHERE id = {$id}" );

// VULNERABLE: ORDER BY injection (prepare doesn't work for identifiers)
$order = $_GET['order'];
$query = $wpdb->prepare( "SELECT * FROM posts ORDER BY {$order}" );
```

**Common false positives:**
- Hardcoded queries with no user input
- Table prefix injection (not exploitable, {$wpdb->prefix} is set by WP config)

**WordPress functions that mitigate:**
- `$wpdb->prepare( $query, $arg1, $arg2, ... )` - Use with `%s`, `%d`, `%f` placeholders
- `absint()` / `intval()` - For integer parameters
- `$wpdb->esc_like()` - Escape LIKE wildcards
- Allowlist validation for ORDER BY / column names

---

**3.2 Command Injection**
- User input passed to shell commands
- File paths from user input not validated

**What to look for:**
```php
// VULNERABLE: User input in shell command
$file = $_GET['file'];
exec( "cat $file" );

// VULNERABLE: User input in system()
system( "convert " . $_POST['image'] . " output.png" );
```

**Common false positives:**
- Shell commands with hardcoded values only
- Commands run during plugin activation (not user-triggered)

**WordPress functions that mitigate:**
- Avoid shell commands entirely (use PHP functions)
- `escapeshellarg()` - Escape arguments
- `escapeshellcmd()` - Escape entire command
- `validate_file()` - Validate file paths

---

**3.3 Code Injection / Deserialization**
- `eval()` with user input
- `unserialize()` on user-controlled data
- Dynamic function calls from user input

**What to look for:**
```php
// VULNERABLE: eval with user input
eval( $_POST['code'] );

// VULNERABLE: unserialize user data
$data = unserialize( $_COOKIE['user_prefs'] );

// VULNERABLE: Dynamic function call
$function = $_GET['action'];
$function();
```

**Common false positives:**
- `unserialize()` on data you serialized and stored in DB (generally safe, but still risky)
- `call_user_func()` with allowlist of functions

**WordPress functions that mitigate:**
- Use `json_encode()` / `json_decode()` instead of `serialize()` / `unserialize()`
- Use `wp_unslash()` and validation before unserialize
- Allowlist functions for dynamic calls

---

### 4. Insecure Design (A04:2021)

**WordPress Context:** Missing security controls, weak architecture

#### Subcategories

**4.1 No Rate Limiting**
- Login/registration endpoints without throttling
- API endpoints allowing brute force
- Expensive operations without limits

**What to look for:**
- No rate limiting on login forms
- No rate limiting on password reset
- No rate limiting on search/export endpoints
- No CAPTCHA or bot protection

**Common false positives:**
- WordPress core handles login rate limiting (via plugins or hosting)
- Internal admin endpoints (less critical than public endpoints)

**WordPress functions that mitigate:**
- Transients for rate tracking: `set_transient()`, `get_transient()`
- User meta for tracking attempts: `update_user_meta()`, `get_user_meta()`

---

**4.2 Insufficient Logging**
- No audit trail for sensitive operations
- No logging of failed authentication attempts
- No logging of privilege escalations

**What to look for:**
- User deletion with no audit log
- Settings changes with no history
- Failed login attempts not tracked

**Common false positives:**
- WordPress core logs some events (depends on configuration)
- Excessive logging can be a security risk (log injection, disk space)

**WordPress functions that mitigate:**
- `error_log()` - Write to PHP error log
- Custom logging table
- `do_action( 'custom_audit_log', $event )` - Allow extensions

---

### 5. Security Misconfiguration (A05:2021)

**WordPress Context:** Insecure defaults, error messages, directory listings

#### Subcategories

**5.1 Information Disclosure**
- Detailed error messages in production
- phpinfo() accessible
- .git, .env files accessible
- Version numbers in HTML comments

**What to look for:**
```php
// VULNERABLE: Detailed error message
catch ( Exception $e ) {
    wp_die( "Database error: " . $e->getMessage() );
}

// VULNERABLE: Path disclosure
echo "File not found: " . $_SERVER['DOCUMENT_ROOT'] . "/uploads/" . $file;
```

**Common false positives:**
- WP_DEBUG enabled on development sites (expected)
- Generic error messages are fine

**WordPress functions that mitigate:**
- Use generic errors: `wp_die( 'An error occurred' )`
- Disable WP_DEBUG in production
- Use `.htaccess` to block sensitive files

---

### 6. Vulnerable and Outdated Components (A06:2021)

**WordPress Context:** Using outdated libraries, WordPress versions, dependencies

#### Subcategories

**6.1 Outdated Dependencies**
- Old JavaScript libraries (jQuery plugins, React versions)
- Old PHP libraries (Composer dependencies)
- Bundled libraries with known vulnerabilities

**What to look for:**
- `package.json` with old versions
- `composer.json` with old versions
- Bundled copies of libraries (not updated)

**Common false positives:**
- WordPress bundles specific jQuery version (managed by WP core)
- Old but patched versions

**WordPress functions that mitigate:**
- Use WordPress bundled libraries: `wp_enqueue_script( 'jquery' )`
- Keep WordPress core updated (includes library updates)

---

### 7. Identification and Authentication Failures (A07:2021)

**WordPress Context:** Custom authentication, session management, password policies

#### Subcategories

**7.1 Weak Password Policies**
- No password strength requirements
- Allowing weak passwords for admin accounts

**What to look for:**
- Custom registration without password strength check
- Bypassing WordPress password strength meter

**Common false positives:**
- WordPress core enforces strong passwords for admins (since WP 4.3)

**WordPress functions that mitigate:**
- `wp_check_password_strength()` - Client-side strength check
- Hook into `registration_errors` to enforce server-side

---

**7.2 Session Fixation / Hijacking**
- Not regenerating session after login
- Cookies without httponly/secure flags
- Long-lived sessions

**What to look for:**
- Custom authentication not using WordPress sessions
- Setting cookies without security flags

**Common false positives:**
- WordPress core handles session security
- Most plugins don't need custom session management

**WordPress functions that mitigate:**
- Use WordPress authentication: `wp_set_auth_cookie()`
- WordPress sets secure/httponly flags automatically

---

### 8. Software and Data Integrity Failures (A08:2021)

**WordPress Context:** Plugin updates, auto-updates, code integrity

#### Subcategories

**8.1 Unsigned Updates**
- Plugin updates without signature verification
- Auto-updates from untrusted sources

**What to look for:**
- Custom update mechanism not using WordPress.org
- Downloading plugin code over HTTP
- No signature/checksum verification

**Common false positives:**
- WordPress.org handles signature verification
- Commercial plugins often use secure update APIs

**WordPress functions that mitigate:**
- Use WordPress.org plugin repo (automatic signatures)
- Use established commercial update services (EDD, Freemius)

---

### 9. Security Logging and Monitoring Failures (A09:2021)

**WordPress Context:** Failed logins, privilege changes, suspicious activities

(See section 4.2 Insufficient Logging above)

---

### 10. Server-Side Request Forgery (SSRF) (A10:2021)

**WordPress Context:** Making HTTP requests to user-specified URLs

#### Subcategories

**10.1 Unvalidated URL Fetching**
- Fetching user-provided URLs without validation
- Allowing access to internal network resources

**What to look for:**
```php
// VULNERABLE: Fetching arbitrary URL
$url = $_GET['url'];
$response = wp_remote_get( $url );

// VULNERABLE: No validation of URL scheme/host
$response = file_get_contents( $_POST['image_url'] );
```

**Common false positives:**
- Fetching URLs from trusted sources (hardcoded list)
- URL is validated against allowlist

**WordPress functions that mitigate:**
- `wp_safe_remote_get()` - Blocks local/private IPs (WP 5.9+)
- `esc_url_raw()` - Validates URL format
- Allowlist domains/schemes before fetching

---

## WordPress-Specific Categories

### 11. CSRF (Cross-Site Request Forgery)

**WordPress Context:** Missing or broken nonce validation

**What to look for:**
```php
// VULNERABLE: No nonce check
add_action( 'wp_ajax_delete_post', function() {
    wp_delete_post( $_POST['post_id'] );
    wp_send_json_success();
});

// VULNERABLE: Nonce checked but result ignored
wp_verify_nonce( $_POST['nonce'], 'my_action' );
// No if statement checking return value!
update_option( 'setting', $_POST['value'] );
```

**Common false positives:**
- GET requests for reading data (no nonce needed for idempotent operations)
- WordPress admin pages already protected by referer check

**WordPress functions that mitigate:**
- `wp_create_nonce( 'action' )` - Generate nonce
- `wp_verify_nonce( $nonce, 'action' )` - Verify nonce (check return value!)
- `check_ajax_referer( 'action', 'nonce' )` - Verify and die if invalid
- `check_admin_referer( 'action' )` - Verify admin form submission

---

### 12. Cross-Site Scripting (XSS)

**WordPress Context:** Unescaped output, innerHTML manipulation

#### Subcategories

**12.1 Reflected XSS**
- URL parameters output without escaping
- Search terms displayed without escaping

**What to look for:**
```php
// VULNERABLE: Output $_GET directly
echo "Search results for: " . $_GET['search'];

// VULNERABLE: URL parameters in attributes
echo '<input value="' . $_GET['default'] . '">';
```

**Common false positives:**
- Output that goes through `esc_html()`, `esc_attr()`, etc.
- Output of WordPress functions that already escape (e.g., `get_the_title()`)

**WordPress functions that mitigate:**
- `esc_html()` - Escape HTML entities
- `esc_attr()` - Escape HTML attributes
- `esc_url()` - Escape URLs for output
- `esc_js()` - Escape JavaScript strings

---

**12.2 Stored XSS**
- User content saved to database without sanitization
- User content output without escaping

**What to look for:**
```php
// VULNERABLE: Save user input without sanitization
update_option( 'user_bio', $_POST['bio'] );

// VULNERABLE: Output saved content without escaping
echo get_option( 'user_bio' );
```

**Common false positives:**
- Content intended to allow HTML (post_content) - should use `wp_kses_post()`
- Admin-only content (still risky, but lower severity)

**WordPress functions that mitigate:**
- `sanitize_text_field()` - Remove HTML/newlines on input
- `wp_kses_post()` - Allow safe HTML tags
- `esc_html()` - Escape on output
- `wp_filter_post_kses()` - Filter post content

---

**12.3 DOM XSS**
- JavaScript inserting user input into DOM without escaping
- React/Vue rendering user content without sanitization

**What to look for:**
```javascript
// VULNERABLE: Setting innerHTML with user input
element.innerHTML = params.get('message');

// VULNERABLE: React dangerouslySetInnerHTML
<div dangerouslySetInnerHTML={{ __html: userInput }} />

// VULNERABLE: jQuery html() with user input
$('#output').html( location.search );
```

**Common false positives:**
- Content already escaped server-side
- Content from trusted source (hardcoded, from API you control)

**WordPress functions that mitigate:**
- Use `textContent` instead of `innerHTML`
- React: Render as text, not HTML
- jQuery: Use `.text()` instead of `.html()`
- Sanitize on server before sending to frontend

---

### 13. File Upload Vulnerabilities

**WordPress Context:** Media uploads, import/export features

#### Subcategories

**13.1 Unrestricted File Upload**
- No file type validation
- Accepting executable files (.php, .exe, etc.)
- No file size limits

**What to look for:**
```php
// VULNERABLE: No file type check
move_uploaded_file( $_FILES['file']['tmp_name'], UPLOAD_DIR . $_FILES['file']['name'] );

// VULNERABLE: Client-side validation only
// (JavaScript checks file extension, but no server-side check)
```

**Common false positives:**
- WordPress media uploader (has built-in type restrictions)
- Admin-only uploads (still risky if admin compromised)

**WordPress functions that mitigate:**
- `wp_check_filetype()` - Validate file type
- `wp_handle_upload()` - WordPress upload handler with security checks
- `upload_mimes` filter - Restrict allowed MIME types
- Move uploads outside webroot or add .htaccess to prevent execution

---

**13.2 Path Traversal in Uploads**
- Uploaded filename not sanitized
- Allows `../` in filename to write outside upload directory

**What to look for:**
```php
// VULNERABLE: Using unsanitized filename
$filename = $_FILES['file']['name'];
move_uploaded_file( $_FILES['file']['tmp_name'], UPLOAD_DIR . $filename );
// Attacker can use "../../wp-config.php" to overwrite config!
```

**Common false positives:**
- Filename passed through `sanitize_file_name()`

**WordPress functions that mitigate:**
- `sanitize_file_name()` - Remove path traversal characters
- `wp_unique_filename()` - Generate safe, unique filename
- `validate_file()` - Validate file path doesn't contain `..`

---

### 14. Open Redirect

**WordPress Context:** Redirect parameters, login redirects

**What to look for:**
```php
// VULNERABLE: Redirect to user-controlled URL
wp_redirect( $_GET['redirect_to'] );

// VULNERABLE: No domain validation
header( 'Location: ' . $_POST['next'] );
```

**Common false positives:**
- WordPress validates `redirect_to` parameter in login
- Internal relative URLs (still validate!)

**WordPress functions that mitigate:**
- `wp_safe_redirect()` - Only allows same-domain redirects
- `wp_validate_redirect()` - Validate redirect URL
- `home_url()` - Generate safe internal URLs

---

### 15. Privilege Escalation

**WordPress Context:** Users gaining higher role/capabilities

**What to look for:**
- User can set their own role
- User can grant themselves capabilities
- Exploiting role/cap checks to gain admin access

```php
// VULNERABLE: User can set their own role
$user_id = get_current_user_id();
wp_update_user( array(
    'ID'   => $user_id,
    'role' => $_POST['role'], // Attacker sets 'administrator'
) );

// VULNERABLE: No check on target user role
if ( current_user_can( 'edit_users' ) ) {
    wp_update_user( array(
        'ID'   => $_POST['user_id'],
        'role' => $_POST['role'],
    ) );
    // Subscriber with edit_users can make themselves admin!
}
```

**Common false positives:**
- Admin changing roles (expected with proper checks)
- Role changes with proper validation

**WordPress functions that mitigate:**
- Check current user cannot escalate above their own role
- `current_user_can( 'promote_users' )` - Specific capability for role changes
- Validate target role is allowed for current user

---

## Common False Positive Patterns

### Pattern 1: WordPress Core Validates Earlier

**Example:**
```php
// Looks vulnerable, but WordPress core already validates
function my_handler() {
    $post_id = $_GET['post_id'];
    // WordPress already sanitized post_id in $_GET via wp_magic_quotes()
    $post = get_post( $post_id );
}
```

**How to verify:**
- Check WordPress core code for the hook/action
- Look for `wp_magic_quotes()`, `stripslashes_deep()`, `wp_unslash()`
- Verify if WordPress sanitizes before your code runs

---

### Pattern 2: Output is Escaped Elsewhere

**Example:**
```php
// Looks like XSS, but template escapes it
function get_user_name() {
    return get_user_meta( $user_id, 'display_name', true );
    // No esc_html() here
}

// In template:
echo esc_html( get_user_name() );
```

**How to verify:**
- Trace where the return value is used
- Check if output location has escaping
- Still recommend escaping at output for defense in depth

---

### Pattern 3: Admin-Only Code

**Example:**
```php
// Only runs in admin context
if ( is_admin() ) {
    // Some code without capability check
}
```

**How to verify:**
- Check if `is_admin()` is sufficient (it's not for AJAX!)
- Admin context still needs capability checks (subscribers can access admin)
- AJAX runs in admin context even for `wp_ajax_nopriv_*`

---

### Pattern 4: Hardcoded Values Only

**Example:**
```php
// No user input involved
$query = "SELECT * FROM {$wpdb->prefix}posts WHERE status = 'publish'";
$results = $wpdb->get_results( $query );
```

**How to verify:**
- Trace all variables in the query
- Ensure no user input reaches the query
- Still recommend using prepare() for consistency

---

## Summary Table

| Category | Critical Indicators | Common False Positives |
|----------|---------------------|------------------------|
| SQL Injection | No `prepare()`, direct concatenation | Hardcoded queries, WP core sanitization |
| XSS | No `esc_*()` on output | Escaped elsewhere, admin-only output |
| CSRF | No nonce check on POST | GET requests, WP core referer checks |
| Auth Bypass | `__return_true` permission callback | Public read endpoints, intentional public access |
| File Upload | No type validation, no `sanitize_file_name()` | WP media uploader, admin-only uploads |
| SSRF | `wp_remote_get( $_GET['url'] )` | Allowlisted domains, hardcoded URLs |
| Privilege Escalation | User can set own role | Admin changing roles with validation |
| IDOR | No ownership check, direct ID access | Admin accessing all objects, public post IDs |

Use this reference to categorize findings and identify false positives during the audit phases.

## New Advanced Categories (WordPress-Specific)

### 16. API Security

**WordPress Context:** REST API endpoints, third-party API integrations, webhook handlers

#### Subcategories

**16.1 Rate Limiting Bypass**
- API endpoints without request throttling
- No limits on expensive operations
- Missing IP-based or user-based rate limiting

**What to look for:**
```php
// VULNERABLE: No rate limiting on expensive operation
register_rest_route( 'myplugin/v1', '/export', array(
    'methods'  => 'POST',
    'callback' => 'export_all_data', // Could be called thousands of times
    'permission_callback' => '__return_true',
) );

// VULNERABLE: No transient-based throttling
add_action( 'wp_ajax_nopriv_send_email', function() {
    wp_mail( $_POST['to'], $_POST['subject'], $_POST['body'] );
    // Can be abused for email spam
} );
```

**Common false positives:**
- Read-only GET endpoints with cached responses
- Internal admin endpoints (lower risk, but still consider rate limiting)
- WordPress core REST API has some built-in rate limiting via hosting

**WordPress functions that mitigate:**
- `set_transient( 'rate_limit_' . $ip, $count, 60 )` - Track requests per IP
- `get_transient()` - Check if limit exceeded
- Third-party plugins: WP REST API Rate Limit, Limit Login Attempts

---

**16.2 API Key Leakage**
- API keys exposed in JavaScript
- API keys in URLs or logs
- API keys in version control
- Public endpoints revealing API keys

**What to look for:**
```php
// VULNERABLE: API key in frontend JavaScript
wp_localize_script( 'my-script', 'myData', array(
    'apiKey' => get_option( 'stripe_secret_key' ), // Exposed to browser!
) );

// VULNERABLE: API key in URL
$url = "https://api.example.com/data?api_key=" . $api_key;
wp_remote_get( $url ); // Logged in server logs, browser history

// VULNERABLE: API key in error message
catch ( Exception $e ) {
    echo "API Error: " . $e->getMessage(); // Might contain API key
}
```

**Common false positives:**
- Public API keys (e.g., Google Maps public key, meant to be visible)
- API keys in server-side code only (not exposed to frontend)

**WordPress functions that mitigate:**
- Only send public/publishable keys to frontend
- Store secrets server-side in options/transients
- Use `Authorization` header instead of URL parameters
- Redact secrets from error messages

---

**16.3 Mass Assignment / Parameter Binding**
- Accepting arbitrary user input and updating database fields
- No allowlist of updatable fields
- User can modify fields they shouldn't access

**What to look for:**
```php
// VULNERABLE: Updates any field user provides
register_rest_route( 'myplugin/v1', '/user/(?P<id>\d+)', array(
    'methods'  => 'POST',
    'callback' => function( $request ) {
        $user_id = $request['id'];
        $params = $request->get_params();
        
        // DANGER: User can send 'role' => 'administrator'
        foreach ( $params as $key => $value ) {
            update_user_meta( $user_id, $key, $value );
        }
    },
) );

// VULNERABLE: wp_update_post with all user data
$post_data = $_POST;
wp_update_post( $post_data ); // User can set post_author, post_status, etc.
```

**Common false positives:**
- Allowlisted fields only: `$allowed = array('bio', 'twitter'); foreach ($allowed as $field)...`
- Admin-only endpoints with proper capability checks

**WordPress functions that mitigate:**
- Use allowlist: only process specific fields
- Validate each field individually
- Use `sanitize_*()` functions for each field type
- Never pass raw `$_POST` or request params directly to update functions

---

**16.4 GraphQL Injection (if using GraphQL plugins)**
- No query depth limiting
- No query complexity analysis
- User-controlled field selection allowing sensitive data access

**What to look for:**
```graphql
# VULNERABLE: Deeply nested query (DoS)
query {
  posts {
    author {
      posts {
        author {
          posts {
            # ... 100 levels deep
          }
        }
      }
    }
  }
}

# VULNERABLE: Exposing sensitive fields
query {
  users {
    email
    passwordHash  # Should never be exposed!
    apiKey
  }
}
```

**Common false positives:**
- GraphQL with proper depth limiting (e.g., WPGraphQL has built-in protections)
- Fields with permission checks in resolvers

**WordPress functions that mitigate:**
- Use WPGraphQL (has security features built-in)
- Set query depth limit
- Implement query complexity analysis
- Add permission checks in field resolvers
- Never expose sensitive fields (passwords, tokens, keys)

---

### 17. Business Logic Flaws

**WordPress Context:** Plugin-specific logic vulnerabilities that bypass intended workflow

#### Subcategories

**17.1 Race Conditions**
- Concurrent requests exploiting state changes
- TOCTOU (Time-of-check, Time-of-use) vulnerabilities
- No atomic operations for critical state changes

**What to look for:**
```php
// VULNERABLE: Race condition in credit system
function redeem_credits() {
    $credits = get_user_meta( $user_id, 'credits', true );
    
    if ( $credits >= 10 ) {
        // RACE: Another request can execute here before decrement
        // User can redeem 10 credits multiple times
        update_user_meta( $user_id, 'credits', $credits - 10 );
        grant_premium_feature();
    }
}

// VULNERABLE: Coupon code race condition
$used = get_option( 'coupon_123_used' );
if ( ! $used ) {
    // RACE: Multiple users can use same one-time coupon
    apply_discount();
    update_option( 'coupon_123_used', true );
}
```

**Common false positives:**
- Single-user operations (no concurrent access possible)
- Read-only operations
- WordPress cron jobs (run sequentially)

**WordPress functions that mitigate:**
- Database transactions (not natively supported in WP, use `$wpdb->query('START TRANSACTION')`)
- Use unique constraints in custom tables
- Implement locking with transients: `set_transient('lock_user_123', true, 5)`
- Check-and-set pattern with version numbers

---

**17.2 State Manipulation**
- Users manually changing workflow states
- Skipping required steps in multi-step processes
- Bypassing payment/verification steps

**What to look for:**
```php
// VULNERABLE: User can skip payment step
// Step 1: Add to cart (no check)
// Step 2: Checkout (no check if cart was validated)
// Step 3: Download (only checks if order_id exists)
function download_product() {
    $order_id = $_GET['order_id'];
    // MISSING: Check if order was actually paid!
    $file = get_post_meta( $order_id, 'download_file', true );
    header( 'Content-Disposition: attachment; filename=' . $file );
    readfile( $file );
}

// VULNERABLE: State transitions not validated
function update_order_status() {
    $new_status = $_POST['status'];
    // User can change 'pending' directly to 'completed' (skip payment)
    update_post_meta( $order_id, 'status', $new_status );
}
```

**Common false positives:**
- Admin manually changing order status (expected with proper capability check)
- Workflow with proper state validation

**WordPress functions that mitigate:**
- Validate previous state before allowing transition
- Use nonces specific to each step
- Store workflow progress in database, verify at each step
- Use WordPress order management plugins (WooCommerce, EDD) which handle this

---

**17.3 Economic Logic Errors**
- Price manipulation in checkout
- Discount stacking exploits
- Negative quantities
- Integer overflow in pricing

**What to look for:**
```php
// VULNERABLE: Price sent from frontend
$price = $_POST['price']; // User can set to $0.01
$quantity = $_POST['quantity'];
$total = $price * $quantity;
process_payment( $total );

// VULNERABLE: Negative quantity
$quantity = $_POST['quantity']; // User sends -1
$refund = $price * abs( $quantity ); // Creates credit instead of charge

// VULNERABLE: Discount stacking
$price = 100;
$price = apply_coupon_1( $price ); // 50% off = $50
$price = apply_coupon_2( $price ); // 50% off = $25
// User stacks coupons when only one should be allowed
```

**Common false positives:**
- Price calculations server-side only
- Proper validation of min/max quantities
- Coupon rules that explicitly allow stacking

**WordPress functions that mitigate:**
- Never trust price from frontend - always recalculate server-side
- Validate quantity: `absint()` for positive integers only
- Store single "allowed_coupon" per order, reject if already applied
- Use established e-commerce plugins (WooCommerce, EDD)

---

**17.4 TOCTOU (Time-of-Check, Time-of-Use)**
- Checking permission, then using stale data
- File existence check, then file operation (file can be deleted between)
- Balance check, then debit (balance can change between)

**What to look for:**
```php
// VULNERABLE: TOCTOU file operation
if ( file_exists( $file_path ) ) {
    // RACE: File can be deleted here
    $contents = file_get_contents( $file_path ); // Error!
}

// VULNERABLE: TOCTOU capability check
if ( current_user_can( 'edit_post', $post_id ) ) {
    // RACE: User role can be demoted here
    wp_update_post( array( 'ID' => $post_id, 'content' => $_POST['content'] ) );
}
```

**Common false positives:**
- Single-user context (no concurrent access)
- Atomic operations
- WordPress core functions that handle this internally

**WordPress functions that mitigate:**
- Use atomic operations (e.g., `wp_mkdir_p()` creates if not exists)
- Re-check permissions immediately before sensitive operation
- Use database transactions for multi-step operations
- Use WordPress built-in functions that are atomic

---

### 18. Session Management

**WordPress Context:** Cookie handling, authentication tokens, remember-me functionality

#### Subcategories

**18.1 Session Fixation**
- Session ID not regenerated after login
- Attacker sets victim's session ID before login
- Session ID predictable or reusable

**What to look for:**
```php
// VULNERABLE: Custom session without regeneration
session_start();
if ( $_POST['username'] && $_POST['password'] ) {
    // Login successful
    $_SESSION['user_id'] = $user->ID;
    // MISSING: session_regenerate_id(true);
}

// VULNERABLE: Accepting session ID from URL
session_id( $_GET['session_id'] );
session_start();
```

**Common false positives:**
- WordPress core authentication (handles session regeneration automatically via `wp_set_auth_cookie()`)
- Plugins using WordPress authentication functions

**WordPress functions that mitigate:**
- Use WordPress authentication: `wp_signon()`, `wp_set_auth_cookie()`
- WordPress regenerates auth cookies on login automatically
- Avoid custom session management (use WP's built-in)

---

**18.2 Session Hijacking**
- Cookies without httponly/secure flags
- Session tokens exposed in URLs
- Session tokens in logs or error messages
- No session binding to IP/User-Agent

**What to look for:**
```php
// VULNERABLE: Cookie without security flags
setcookie( 'user_token', $token, time() + 3600 );
// MISSING: httponly, secure, samesite flags

// VULNERABLE: Token in URL
wp_redirect( home_url( '?auth_token=' . $auth_token ) );

// VULNERABLE: Token in error log
error_log( "Failed login for token: " . $_COOKIE['auth_token'] );
```

**Common false positives:**
- WordPress core cookies (have proper flags set)
- Cookies for non-sensitive data (theme preference, language)

**WordPress functions that mitigate:**
- `wp_set_auth_cookie()` - Sets secure, httponly flags automatically
- WordPress uses secure cookies if site is HTTPS
- Don't put tokens in URLs (use POST or cookies)
- Redact tokens from logs

---

**18.3 Concurrent Session Abuse**
- No limit on simultaneous sessions per user
- No session invalidation on password change
- No "logout all devices" functionality
- Session sharing between users

**What to look for:**
```php
// VULNERABLE: Unlimited concurrent sessions
// User logs in from 100 different IPs simultaneously (account sharing)
// No detection or limits

// VULNERABLE: Password change doesn't invalidate sessions
function change_password() {
    wp_set_password( $_POST['new_password'], $user_id );
    // MISSING: wp_destroy_all_sessions();
    // Old sessions still valid!
}

// VULNERABLE: Sessions not tied to user
$_SESSION['is_logged_in'] = true;
// Multiple users can share same session
```

**Common false positives:**
- WordPress allows concurrent sessions (expected for users on multiple devices)
- Session invalidation for sensitive operations only (not all password changes)

**WordPress functions that mitigate:**
- `wp_destroy_all_sessions()` - Invalidate all user sessions
- `wp_destroy_other_sessions()` - Invalidate all except current
- Limit concurrent sessions with custom logic (track session count in user meta)
- WordPress Sessions Manager plugin

---

**18.4 Long-Lived Sessions**
- Sessions never expire
- "Remember me" tokens that last years
- No session timeout for idle users
- No re-authentication for sensitive operations

**What to look for:**
```php
// VULNERABLE: Session never expires
setcookie( 'auth_token', $token, time() + (365 * 24 * 60 * 60 * 10) ); // 10 years!

// VULNERABLE: No session timeout
// User logs in once, session valid forever until logout

// VULNERABLE: Sensitive operation without re-auth
function delete_account() {
    // MISSING: Check if user recently authenticated
    wp_delete_user( get_current_user_id() );
}
```

**Common false positives:**
- WordPress "Remember me" checkbox (14 days by default, acceptable)
- Admin sessions with reasonable timeout
- Non-sensitive operations not requiring re-auth

**WordPress functions that mitigate:**
- WordPress default session: 2 days (14 days with "remember me")
- `wp_validate_auth_cookie()` - Checks session expiration
- For sensitive ops: Check `$_COOKIE['wp-auth-check']` timestamp
- Implement re-authentication prompt using `wp-auth-check` API

---

### 19. Cryptography Issues

**WordPress Context:** Custom encryption, password hashing, random token generation

#### Subcategories

**19.1 Weak Random Number Generation**
- Using `rand()` or `mt_rand()` for security tokens
- Predictable nonce/token generation
- Insufficient entropy

**What to look for:**
```php
// VULNERABLE: rand() is not cryptographically secure
$token = md5( rand() );
update_user_meta( $user_id, 'password_reset_token', $token );

// VULNERABLE: Predictable token
$token = md5( $user_id . time() ); // Can be guessed!

// VULNERABLE: Weak nonce
$nonce = substr( md5( uniqid() ), 0, 10 );
```

**Common false positives:**
- WordPress nonces (not true cryptographic nonces, but sufficient for CSRF protection)
- `rand()` for non-security purposes (cache busting, UI randomization)

**WordPress functions that mitigate:**
- `wp_generate_password( 20, true, true )` - Cryptographically secure random string
- `random_bytes( 32 )` - PHP 7+ cryptographically secure
- `openssl_random_pseudo_bytes()` - For PHP 5.6
- WordPress uses `wp_rand()` which uses better entropy

---

**19.2 Hardcoded Cryptographic Keys**
- Encryption keys in source code
- Salts committed to version control
- Same key used for all installations

**What to look for:**
```php
// VULNERABLE: Hardcoded encryption key
define( 'ENCRYPTION_KEY', 'my_secret_key_123' );
$encrypted = openssl_encrypt( $data, 'AES-128-CBC', ENCRYPTION_KEY );

// VULNERABLE: Hardcoded salt
$hash = hash( 'sha256', $password . 'hardcoded_salt' );

// VULNERABLE: Key in version control
// .git/commits show: define( 'API_SECRET', 'sk_live_abc123' );
```

**Common false positives:**
- WordPress salts in `wp-config.php` (expected, generated per install)
- Public API keys (meant to be visible)

**WordPress functions that mitigate:**
- Use WordPress salts: `SECURE_AUTH_KEY`, `LOGGED_IN_KEY`, etc. (from wp-config.php)
- Generate unique keys per installation (WordPress does this automatically)
- Store keys in environment variables or secure key management service
- Never commit `wp-config.php` to version control

---

**19.3 Weak Cryptographic Algorithms**
- Using MD5 or SHA1 for password hashing
- Using ECB mode for encryption
- Using deprecated algorithms (DES, RC4)
- No key stretching

**What to look for:**
```php
// VULNERABLE: MD5 for passwords
$hashed = md5( $_POST['password'] );
update_user_meta( $user_id, 'password', $hashed );
// MD5 is fast = easy to brute force

// VULNERABLE: Weak encryption
$encrypted = openssl_encrypt( $data, 'DES', $key );

// VULNERABLE: ECB mode (insecure)
$encrypted = openssl_encrypt( $data, 'AES-128-ECB', $key );
```

**Common false positives:**
- MD5 for checksums/integrity (not passwords) - acceptable
- WordPress core password hashing (uses bcrypt via `wp_hash_password()`)

**WordPress functions that mitigate:**
- `wp_hash_password()` - Uses PHPass (bcrypt-like), secure
- `wp_check_password( $password, $hash )` - Verify password
- Use `AES-256-CBC` or `AES-256-GCM` for encryption
- Never roll your own crypto

---

**19.4 Improper Key Storage**
- Encryption keys in database options
- Keys in world-readable files
- Keys in JavaScript
- Keys in logs or error messages

**What to look for:**
```php
// VULNERABLE: Key in database
update_option( 'encryption_key', $key );
// Can be dumped via SQL injection or database backup

// VULNERABLE: Key in JavaScript
wp_localize_script( 'my-script', 'config', array(
    'encryptionKey' => get_option( 'encryption_key' ),
) );

// VULNERABLE: Key in logs
try {
    decrypt( $data, $key );
} catch ( Exception $e ) {
    error_log( "Decryption failed with key: " . $key );
}
```

**Common false positives:**
- WordPress auth salts in `wp-config.php` (outside webroot, proper permissions)
- API keys in server environment variables (secure)

**WordPress functions that mitigate:**
- Store keys in `wp-config.php` constants (outside database)
- Use environment variables: `$_ENV['ENCRYPTION_KEY']`
- Set proper file permissions on `wp-config.php` (0600 or 0640)
- Never expose keys to frontend JavaScript
- Use WordPress filesystem API with proper permission checks

---

## Updated Summary Table

| Category | Critical Indicators | Common False Positives |
|----------|---------------------|------------------------|
| **16. API Security** | No rate limiting, API keys in JS, mass assignment, GraphQL depth attacks | Public API keys, read endpoints, admin-only APIs |
| **17. Business Logic** | Race conditions, state bypass, price manipulation, TOCTOU | Single-user context, admin manual overrides, established e-commerce plugins |
| **18. Session Management** | Session fixation, missing httponly flag, no session timeout, unlimited concurrent sessions | WP core auth (handles this), non-sensitive cookies, reasonable remember-me |
| **19. Cryptography** | `rand()` for tokens, hardcoded keys, MD5 for passwords, keys in database | WP salts in wp-config, MD5 for checksums, WP password hashing (secure) |

---

## Audit Workflow Integration

When auditing, systematically check for all 19 categories:

**Phase 2 (First Pass):** Screen all code for indicators from categories 1-19
**Phase 3 (Re-Review):** Validate findings against "Common False Positives" tables
**Phase 4 (WP Expert):** Apply WordPress-specific context to reduce false positives
**Phase 5 (Triage):** Use severity table to prioritize remediation

This comprehensive category list ensures complete coverage of OWASP Top 10, WordPress-specific vulnerabilities, and advanced attack vectors (API, business logic, sessions, crypto).

---

## Theme vs Plugin vs Custom Code False Positives

Different WordPress code types have different architectural expectations, which affects what is considered a "vulnerability" versus "expected behavior."

### Plugin Expected Behavior

**Plugins SHOULD:**
- ✅ Register REST API endpoints (with proper auth)
- ✅ Create custom database tables (with proper sanitization)
- ✅ Add admin menu pages (with capability checks)
- ✅ Register custom post types and taxonomies
- ✅ Perform direct database queries (with `$wpdb->prepare()`)
- ✅ Handle AJAX requests (with nonces and capability checks)
- ✅ Integrate with external APIs (with proper validation)

**Plugins SHOULD NOT:**
- ❌ Modify WordPress core files
- ❌ Override theme template files (use hooks/filters instead)
- ❌ Directly enqueue styles without theme control (use theme hooks)

### Theme Expected Behavior

**Themes SHOULD:**
- ✅ Display content via template files (with proper escaping)
- ✅ Use WordPress template tags and functions
- ✅ Register widget areas and navigation menus
- ✅ Use Customizer for settings (with sanitization)
- ✅ Enqueue styles and scripts
- ✅ Define color schemes, layouts, typography

**Themes SHOULD NOT:**
- ❌ Register REST API endpoints → **Flag as architectural issue, should be plugin**
- ❌ Create custom database tables → **Flag as architectural issue, should be plugin**
- ❌ Add admin menu pages → **Flag as architectural issue, use Customizer or plugin**
- ❌ Register custom post types → **Flag as architectural issue, should be plugin**
- ❌ Perform complex business logic → **Flag as architectural issue, should be plugin**
- ❌ Directly query database → **Flag as architectural issue, use WP_Query**

**Rationale:** Themes are for presentation. When users switch themes, they expect content and functionality to remain. If a theme creates post types or features, switching themes breaks the site.

### False Positive Patterns by Code Type

| Finding | Plugin | Theme | Custom Code |
|---------|--------|-------|-------------|
| **No REST endpoints** | 🚨 May be expected (not all plugins need REST) | ✅ EXPECTED (themes shouldn't have REST) | ✅ EXPECTED |
| **No admin menu pages** | 🚨 May be expected (simple plugins) | ✅ EXPECTED (use Customizer) | ✅ EXPECTED |
| **No database queries** | 🚨 May be expected (simple plugins) | ✅ EXPECTED (use WP_Query) | 🔴 UNUSUAL (check if using WP functions) |
| **No nonces in templates** | N/A | ✅ EXPECTED (templates don't process forms) | 🔴 CHECK (may be missing nonces) |
| **Direct output (`echo`)** | 🔴 CHECK (may be XSS) | ✅ EXPECTED if escaped | 🔴 CHECK (likely XSS) |
| **No capability checks** | 🔴 VULNERABILITY | 🟡 CHECK CONTEXT (Customizer only?) | 🔴 VULNERABILITY (common in custom code) |
| **REST endpoints exist** | ✅ EXPECTED | 🔴 ARCHITECTURAL ISSUE | 🟡 CHECK PURPOSE |
| **Custom DB tables** | ✅ EXPECTED (if sanitized) | 🔴 ARCHITECTURAL ISSUE | 🟡 DEPENDS |
| **Admin menu pages** | ✅ EXPECTED | 🔴 ARCHITECTURAL ISSUE (use Customizer) | 🟡 DEPENDS |

**Legend:**
- ✅ EXPECTED - Not a finding, this is correct behavior
- 🚨 MAY BE EXPECTED - Depends on plugin purpose
- 🔴 VULNERABILITY or ARCHITECTURAL ISSUE - Flag this
- 🟡 CHECK CONTEXT - Investigate further before flagging

---

### Theme-Specific False Positive Examples

#### Example 1: No Nonces in Template Files

```php
<!-- single.php -->
<h1><?php echo esc_html( get_the_title() ); ?></h1>
<div><?php the_content(); ?></div>
```

**False Positive Reasoning:**
- Template files **display** data, they don't **process** forms
- No user input is being saved or modified
- Nonces are only needed for state-changing operations
- **Verdict**: ✅ NOT A VULNERABILITY (expected theme behavior)

#### Example 2: Direct Output in Templates

```php
<!-- header.php -->
<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
    <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
</a>
```

**False Positive Reasoning:**
- Direct output via `echo` is expected in templates
- Data is properly escaped with `esc_url()` and `esc_html()`
- This is the correct WordPress template pattern
- **Verdict**: ✅ NOT A VULNERABILITY (correct escaping)

#### Example 3: No Database Queries in Theme

```php
<!-- archive.php -->
<?php
// Uses WP_Query instead of direct database queries
$query = new WP_Query( array(
    'post_type' => 'post',
    'posts_per_page' => 10,
) );

if ( $query->have_posts() ) {
    while ( $query->have_posts() ) {
        $query->the_post();
        the_title();
        the_content();
    }
}
?>
```

**False Positive Reasoning:**
- Themes SHOULD use `WP_Query`, `get_posts()`, not direct SQL
- Absence of `$wpdb->query()` is **good practice**, not a vulnerability
- **Verdict**: ✅ EXPECTED (themes shouldn't do direct SQL)

#### Example 4: No REST API Endpoints in Theme

**False Positive Reasoning:**
- Themes should NOT register REST endpoints
- If you find REST endpoints in a theme, flag it as **architectural issue**
- Absence of REST endpoints is expected
- **Verdict**: ✅ EXPECTED (themes shouldn't have REST endpoints)

---

### Plugin-Specific False Positive Examples

#### Example 1: Admin-Only XSS (Low Severity, Not False Positive)

```php
// Admin settings page
if ( current_user_can( 'manage_options' ) ) {
    echo '<h1>' . $_GET['message'] . '</h1>';
    // VULNERABLE: XSS even though admin-only
}
```

**NOT a False Positive:**
- Admin-only XSS is still a vulnerability (severity: MEDIUM to HIGH)
- Admins can be tricked via phishing or CSRF
- Should still be reported and fixed
- **Verdict**: 🔴 VULNERABILITY (reduced severity, but still exploitable)

**Correct Assessment:**
- Severity: MEDIUM (was CRITICAL if public, but still HIGH for admin)
- Impact: Admin account compromise via phishing
- Fix: Use `esc_html( $_GET['message'] )` or `sanitize_text_field()`

#### Example 2: Public REST Endpoint for Reading Published Posts

```php
register_rest_route( 'myplugin/v1', '/posts', array(
    'methods'  => 'GET',
    'callback' => 'get_published_posts',
    'permission_callback' => '__return_true', // Public access
) );

function get_published_posts() {
    return get_posts( array( 'post_status' => 'publish' ) );
}
```

**False Positive Reasoning:**
- Published posts are already public (anyone can view them)
- `__return_true` for reading public data is acceptable
- This is equivalent to the `/wp/v2/posts` core endpoint
- **Verdict**: ✅ NOT A VULNERABILITY (intentional public read access)

**When it IS a vulnerability:**
```php
// VULNERABLE: Exposes draft posts publicly
register_rest_route( 'myplugin/v1', '/all-posts', array(
    'methods'  => 'GET',
    'callback' => 'get_all_posts',
    'permission_callback' => '__return_true', // VULNERABLE!
) );

function get_all_posts() {
    return get_posts( array( 'post_status' => 'any' ) ); // Includes drafts!
}
```

---

### Custom Code False Positive Examples

#### Example 1: Hardcoded Credentials in Development Code

```php
// functions.php in local development environment
define( 'DEV_API_KEY', 'test_key_12345' );

if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
    $api_key = DEV_API_KEY;
} else {
    $api_key = get_option( 'production_api_key' );
}
```

**False Positive Reasoning:**
- If this is **clearly** development-only code (check for `WP_DEBUG` guards)
- And the hardcoded key is a test/development key (not production)
- **Verdict**: 🟡 INFO LEVEL (document as hardening opportunity, not critical)

**When it IS a vulnerability:**
```php
// VULNERABLE: Production key hardcoded
define( 'API_KEY', 'sk_live_production_key_abc123' );
// No WP_DEBUG check, used in production
```

#### Example 2: No Capability Check in Custom Mu-Plugin (Single-User Site)

```php
// mu-plugins/custom-admin-helper.php
add_action( 'wp_ajax_quick_publish', function() {
    wp_publish_post( $_POST['post_id'] );
    wp_send_json_success();
} );
```

**NOT a False Positive (Still a Vulnerability):**
- Even on single-user sites, this is insecure
- Any subscriber/contributor can publish posts
- Site may add more users in the future
- **Verdict**: 🔴 VULNERABILITY (Severity: HIGH)

**Correct Fix:**
```php
add_action( 'wp_ajax_quick_publish', function() {
    check_ajax_referer( 'quick-publish-nonce' );
    
    $post_id = absint( $_POST['post_id'] );
    
    if ( ! current_user_can( 'publish_posts' ) ) {
        wp_send_json_error( 'Unauthorized' );
    }
    
    wp_publish_post( $post_id );
    wp_send_json_success();
} );
```

---

### Decision Tree: Is This a False Positive?

```
Finding: XSS in output
├─ Is this a template file? (theme)
│  ├─ Yes
│  │  ├─ Is output escaped? (esc_html, esc_attr, etc.)
│  │  │  ├─ Yes → ✅ NOT A VULNERABILITY
│  │  │  └─ No → 🔴 VULNERABILITY (XSS)
│  │  └─ Uses WP function that escapes? (the_title, the_content, etc.)
│  │     ├─ Yes → ✅ NOT A VULNERABILITY
│  │     └─ No → 🔴 VULNERABILITY (XSS)
│  └─ No (plugin or custom code)
│     ├─ Is output escaped?
│     │  ├─ Yes → ✅ NOT A VULNERABILITY
│     │  └─ No → 🔴 VULNERABILITY (XSS)
│     └─ Is this admin-only output?
│        ├─ Yes → 🔴 VULNERABILITY (reduced severity: HIGH→MEDIUM)
│        └─ No → 🔴 VULNERABILITY (CRITICAL)

Finding: No nonce verification
├─ Is this a GET request?
│  ├─ Yes
│  │  ├─ Does it modify state? (save, delete, update)
│  │  │  ├─ Yes → 🔴 VULNERABILITY (GET should not modify state)
│  │  │  └─ No (read-only) → ✅ NOT A VULNERABILITY
│  │  └─ No (POST/PUT/DELETE)
│  │     ├─ Has nonce check?
│  │     │  ├─ Yes → ✅ NOT A VULNERABILITY
│  │     │  └─ No → 🔴 VULNERABILITY (CSRF)
│  └─ Is this a template file? (theme)
│     ├─ Yes → ✅ EXPECTED (templates don't need nonces)
│     └─ No → 🔴 VULNERABILITY (CSRF)

Finding: No capability check
├─ Is this a public endpoint? (wp_ajax_nopriv_*, REST with __return_true)
│  ├─ Yes
│  │  ├─ Does it modify sensitive data?
│  │  │  ├─ Yes → 🔴 VULNERABILITY (Auth Bypass)
│  │  │  └─ No (read public data) → ✅ NOT A VULNERABILITY
│  │  └─ No (authenticated endpoint)
│  │     ├─ Has capability check?
│  │     │  ├─ Yes → ✅ NOT A VULNERABILITY
│  │     │  └─ No → 🔴 VULNERABILITY (Broken Access Control)
│  └─ Is this theme code?
│     ├─ Customizer callback?
│     │  ├─ Yes → 🔴 VULNERABILITY (need edit_theme_options)
│     │  └─ No (template file) → ✅ EXPECTED
│     └─ Widget update()?
│        ├─ Yes → 🔴 VULNERABILITY (need edit_theme_options)
│        └─ No → Depends on context

Finding: REST endpoint in theme
├─ Is this a theme?
│  ├─ Yes → 🔴 ARCHITECTURAL ISSUE (themes shouldn't have REST)
│  │  └─ Recommendation: Move to plugin
│  └─ No (plugin) → ✅ EXPECTED (verify auth separately)

Finding: Custom database table
├─ Is this a theme?
│  ├─ Yes → 🔴 ARCHITECTURAL ISSUE (themes shouldn't create tables)
│  │  └─ Recommendation: Move to plugin
│  └─ No (plugin) → ✅ EXPECTED (verify sanitization separately)
```

---

### Summary: How to Use This in Audit Workflow

**Phase 2 (First Pass):**
- Flag ALL potential issues, regardless of code type
- Categorize by vulnerability type (XSS, SQLi, CSRF, etc.)
- Note code type for each finding (plugin, theme, custom code)

**Phase 3 (Security Researcher Re-Review):**
- Apply decision trees above to each finding
- Mark obvious false positives based on code type
- Keep borderline cases for Phase 4 (WordPress Expert)

**Phase 4 (WordPress Expert Validation):**
- Apply theme vs plugin architectural expectations
- Distinguish between:
  - **Vulnerabilities** (actual security issues)
  - **Architectural issues** (wrong code in wrong place, e.g., REST in theme)
  - **False positives** (expected behavior for that code type)
  - **Hardening opportunities** (not vulnerable now, but could be improved)

**Phase 5 (Triage):**
- Vulnerabilities → Must fix
- Architectural issues → Should refactor (Medium priority)
- Hardening opportunities → Nice to have (Low priority)
- False positives → Document why not an issue

This ensures theme audits don't flag every missing nonce as critical, and plugin audits properly identify architectural boundaries.
