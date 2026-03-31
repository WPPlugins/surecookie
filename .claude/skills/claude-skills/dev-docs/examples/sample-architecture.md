# Architecture

> Sample architecture documentation for a WordPress SEO plugin
> This is an example to demonstrate structure and level of detail

## High-Level Overview

MyWPSEO is a WordPress plugin that provides comprehensive SEO tools for content creators. The plugin follows a modular architecture with clear separation between backend (PHP) and frontend (React) components.

**Core principles:**
- **Modular design:** Each feature is self-contained and independently testable
- **WordPress-native:** Leverages WordPress hooks and filters for extensibility
- **REST API first:** Admin UI communicates via REST API for better decoupling
- **Security by default:** All inputs sanitized, all outputs escaped, capabilities checked
- **Progressive enhancement:** Core features work without JavaScript

## System Diagram

```
┌───────────────────────────────────────────────────────┐
│              WordPress Core                           │
└──────────────────┬────────────────────────────────────┘
                   │
         ┌─────────┴─────────┐
         │                   │
    ┌────▼─────┐      ┌─────▼──────┐
    │ Backend  │◄─────┤ Frontend   │
    │ (PHP)    │ REST │ (React)    │
    └────┬─────┘      └────────────┘
         │
    ┌────▼─────────┐
    │              │
┌───▼──────┐  ┌───▼──────┐  ┌───▼──────┐
│ Settings │  │  Posts   │  │ Analytics│
│ Manager  │  │ Analyzer │  │  Client  │
└──────────┘  └──────────┘  └──────────┘
     │             │              │
     └─────────┬───┴──────────────┘
               │
         ┌─────▼─────┐
         │ Database  │
         │ (WP Core) │
         └───────────┘
```

## Core Components

### 1. Bootstrap / Loader

**File:** `mywpseo.php`

**Responsibility:** Plugin initialization, dependency checks, constant definition

**Key functions:**
- Check PHP 7.4+ and WordPress 5.0+
- Define plugin constants (paths, URLs, version)
- Register PSR-4 autoloader via Composer
- Instantiate main plugin class
- Register activation/deactivation hooks

**Code flow:**
```php
// 1. Check requirements
if (version_compare(PHP_VERSION, '7.4', '<')) { return; }

// 2. Define constants
define('MYWPSEO_VERSION', '2.1.0');
define('MYWPSEO_PATH', plugin_dir_path(__FILE__));

// 3. Load autoloader
require_once MYWPSEO_PATH . 'vendor/autoload.php';

// 4. Initialize
MyWPSEO\Plugin::get_instance();
```

### 2. Main Plugin Class

**File:** `inc/Plugin.php`

**Responsibility:** Orchestrate all components, manage WordPress lifecycle

**Key methods:**
- `get_instance()` - Singleton accessor
- `__construct()` - Initialize components
- `load_dependencies()` - Instantiate sub-components
- `register_hooks()` - Register WordPress actions/filters
- `register_admin_hooks()` - Admin-specific hooks
- `register_public_hooks()` - Public-facing hooks

**Initialization order:**
1. Load settings
2. Instantiate data layer
3. Instantiate API controllers
4. Instantiate admin components
5. Instantiate public components
6. Register all WordPress hooks

### 3. Admin Components

**Location:** `inc/Admin/`

**Responsibilities:**
- Render admin pages
- Handle admin AJAX requests
- Enqueue admin assets
- Register admin menu items

**Key classes:**

#### `Admin\Menu`
- Registers top-level menu item
- Registers sub-menu pages
- Handles admin page routing
- Enqueues React app

#### `Admin\Settings`
- Provides settings API wrappers
- Handles default settings
- Validates settings before save

#### `Admin\AdminAjax`
- Legacy AJAX handler for non-REST operations
- Handles file uploads
- Processes bulk actions

**Typical flow:**
1. User clicks admin menu → `Menu::render_page()`
2. Menu enqueues React app → `Menu::enqueue_admin_scripts()`
3. React app loads → requests data via REST API
4. User interacts → updates via REST API
5. Settings saved → `Settings::save()` with validation

### 4. REST API Layer

**Location:** `inc/Api/`

**Base URL:** `/wp-json/mywpseo/v1`

**Architecture:**

#### `Api\Base`
Base controller with shared functionality:
- `validate_permission()` - Check user capabilities
- `validate_nonce()` - Verify REST nonce
- `send_success()` - Standardized success response
- `send_error()` - Standardized error response

#### Feature Controllers
Each feature has dedicated controller extending `Api\Base`:

- `Api\SettingsController` - Settings CRUD
- `Api\PostsController` - Post SEO data
- `Api\AnalyticsController` - Analytics data
- `Api\SitemapController` - Sitemap management

**Request flow:**
```
1. Frontend makes request → /wp-json/mywpseo/v1/settings
2. WordPress routes to → SettingsController::get_items()
3. Controller checks → validate_permission()
4. Controller fetches → Settings::get_all()
5. Controller returns → send_success($settings)
6. Frontend receives → { success: true, data: {...} }
```

**Authentication:**
- Uses WordPress nonces (`X-WP-Nonce` header)
- Requires `manage_options` capability for admin endpoints
- Public endpoints require no authentication

### 5. Data Layer

**Location:** `inc/Data/`

**Responsibility:** Abstract database operations, provide clean API for data access

**Key classes:**

#### `Data\SettingsManager`
- Get/set plugin settings (WordPress options)
- Provide default values
- Handle settings migration between versions

**Methods:**
- `get($key, $default)` - Get single setting
- `get_all()` - Get all settings
- `update($key, $value)` - Update single setting
- `update_all($settings)` - Batch update

#### `Data\PostMeta`
- Manage SEO metadata for posts/pages
- Store: title, description, keywords, social images

**Methods:**
- `get_seo_data($post_id)` - Get all SEO meta for post
- `update_seo_data($post_id, $data)` - Update post SEO meta
- `delete_seo_data($post_id)` - Remove post SEO meta

#### `Data\AnalyticsCache`
- Cache external API responses (Google Search Console)
- Use WordPress transients for 24-hour cache
- Provide cache invalidation methods

**Storage mechanisms:**
- WordPress options: Plugin settings (`mywpseo_settings`)
- Post meta: Per-post SEO data (`_mywpseo_title`, `_mywpseo_description`)
- Transients: API response cache (`mywpseo_analytics_{post_id}`)

### 6. Public Components

**Location:** `inc/Public/`

**Responsibility:** Frontend functionality visible to site visitors

**Key classes:**

#### `Public\MetaTags`
- Inject SEO meta tags into `<head>`
- Support Open Graph, Twitter Cards
- Conditional logic based on post type

**Hooks:**
- `wp_head` - Output meta tags
- Filter: `mywpseo_meta_tags` - Modify tags before output

#### `Public\Sitemap`
- Generate XML sitemaps on demand
- Handle `/sitemap.xml` requests
- Cache sitemap for 24 hours

**URL routing:**
```
Visitor requests: /sitemap.xml
WordPress rewrite rule catches request
Routes to: Sitemap::generate()
Outputs: XML sitemap
```

#### `Public\Breadcrumbs`
- Provide breadcrumb markup
- Support Schema.org BreadcrumbList
- Template tag: `mywpseo_breadcrumbs()`

### 7. Analyzer Engine

**Location:** `inc/Analyzer/`

**Responsibility:** Analyze post content for SEO issues

**Key classes:**

#### `Analyzer\ContentAnalyzer`
Main analyzer orchestrator:
- Coordinates all analysis checks
- Returns structured results with scores

**Methods:**
- `analyze($post_id)` - Run all checks
- `get_score($post_id)` - Get overall SEO score

#### Individual Checkers
Each check is a separate class:

- `Analyzer\Checks\TitleLength` - Check title length (50-60 chars)
- `Analyzer\Checks\KeywordDensity` - Check keyword usage (1-2%)
- `Analyzer\Checks\ReadabilityScore` - Flesch reading ease
- `Analyzer\Checks\ImageAltText` - Check all images have alt text

**Architecture:**
```php
interface CheckInterface {
    public function run($post_id): CheckResult;
}

class ContentAnalyzer {
    private $checks = [
        TitleLength::class,
        KeywordDensity::class,
        ReadabilityScore::class,
        ImageAltText::class,
    ];

    public function analyze($post_id) {
        $results = [];
        foreach ($this->checks as $check_class) {
            $check = new $check_class();
            $results[] = $check->run($post_id);
        }
        return $results;
    }
}
```

**Result format:**
```php
[
    'score' => 85,
    'checks' => [
        ['name' => 'Title Length', 'status' => 'pass', 'message' => 'Title is optimal length'],
        ['name' => 'Keyword Density', 'status' => 'warning', 'message' => 'Consider using keyword more'],
    ]
]
```

### 8. Frontend Application

**Location:** `src/`

**Technology:** React 18 + React Router + Redux Toolkit

**Build:** webpack via `@wordpress/scripts`

**Structure:**
```
src/
├── index.jsx                   # Entry point
├── App.jsx                     # Root component
├── routes/                     # Route definitions
│   ├── dashboard.jsx
│   ├── settings.jsx
│   └── analytics.jsx
├── components/                 # Reusable UI components
│   ├── Button/
│   ├── Card/
│   └── Modal/
├── store/                      # Redux state management
│   ├── index.js               # Store configuration
│   ├── settingsSlice.js       # Settings state
│   └── postsSlice.js          # Posts state
├── api/                        # API client
│   ├── client.js              # Base API client
│   ├── settings.js            # Settings endpoints
│   └── posts.js               # Posts endpoints
└── utils/                      # Helper functions
    ├── validators.js
    └── formatters.js
```

**State management:**
- Redux Toolkit for global state
- React Query for server state caching
- Local component state for UI-only state

**Routing:**
- Hash-based routing (`/#/dashboard`)
- Nested routes for settings tabs
- Route-based code splitting

**API communication:**
```javascript
// api/client.js
const apiRequest = async (endpoint, options) => {
  const response = await fetch(`${wpApiSettings.root}mywpseo/v1/${endpoint}`, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      'X-WP-Nonce': wpApiSettings.nonce,
    },
  });
  return response.json();
};

// api/settings.js
export const getSettings = () => apiRequest('settings');
export const updateSettings = (data) => apiRequest('settings', {
  method: 'POST',
  body: JSON.stringify(data),
});
```

## Data Flow Examples

### Example 1: User Updates SEO Settings

**Flow:**

1. **User action:** Clicks "Save" in React settings page
2. **Frontend:** `SettingsPage` component dispatches Redux action
   ```javascript
   dispatch(saveSettings({ siteTitle: 'New Title' }));
   ```
3. **Redux Thunk:** Async action calls API client
   ```javascript
   const response = await settingsApi.update(settings);
   ```
4. **API request:** POST to `/wp-json/mywpseo/v1/settings`
5. **REST controller:** `SettingsController::update_items()`
   - Validates nonce
   - Checks `manage_options` capability
   - Sanitizes input data
6. **Data layer:** `SettingsManager::update_all($settings)`
   - Validates settings structure
   - Updates WordPress option
7. **Response:** `{ success: true, data: $updated_settings }`
8. **Redux:** Updates state with new settings
9. **Frontend:** Re-renders with success message

### Example 2: Visitor Views Page with SEO Meta

**Flow:**

1. **WordPress:** Fires `wp_head` hook
2. **MetaTags component:** Hooked into `wp_head`
3. **MetaTags:** Retrieves post SEO data
   ```php
   $seo_data = PostMeta::get_seo_data($post_id);
   ```
4. **MetaTags:** Builds meta tags
   ```php
   $tags = [
       'og:title' => $seo_data['title'],
       'og:description' => $seo_data['description'],
       'og:image' => $seo_data['image_url'],
   ];
   ```
5. **Filter:** Allows modification via `mywpseo_meta_tags` filter
6. **Output:** Echoes escaped meta tags into `<head>`
7. **Browser:** Renders page with SEO meta tags

### Example 3: Analyzer Checks Post Content

**Flow:**

1. **Trigger:** User clicks "Analyze" in post editor
2. **AJAX request:** POST to `admin-ajax.php?action=mywpseo_analyze`
3. **AdminAjax handler:** `AdminAjax::analyze_post()`
   - Verifies nonce
   - Checks if user can edit post
4. **Analyzer:** `ContentAnalyzer::analyze($post_id)`
   - Loops through all registered checks
   - Each check runs independently
   ```php
   $title_check = new TitleLength();
   $result = $title_check->run($post_id);
   ```
5. **Aggregation:** Collects all results and calculates overall score
6. **Response:** Returns JSON with scores and recommendations
7. **Frontend:** Displays results in post editor sidebar

## Security Architecture

### Input Validation and Sanitization

**All user input is sanitized:**

```php
// Settings controller
$site_title = sanitize_text_field($_POST['site_title']);
$tracking_code = sanitize_textarea_field($_POST['tracking_code']);
$homepage_url = esc_url_raw($_POST['homepage_url']);
```

**REST API uses schemas:**
```php
'args' => [
    'site_title' => [
        'required' => true,
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
    ],
]
```

### Output Escaping

**All dynamic content is escaped:**

```php
// HTML context
echo esc_html($seo_title);

// Attribute context
echo '<meta property="og:title" content="' . esc_attr($seo_title) . '">';

// URL context
echo '<link rel="canonical" href="' . esc_url($canonical_url) . '">';
```

**React auto-escapes JSX:**
```javascript
<h1>{settings.siteTitle}</h1> // Safe
```

### Authentication and Authorization

**Capability checks:**
```php
if (!current_user_can('manage_options')) {
    return new WP_Error('forbidden', 'Insufficient permissions', ['status' => 403]);
}
```

**Nonce verification:**
```php
// REST API (automatic via WordPress)
'permission_callback' => [$this, 'validate_permission']

// AJAX
check_ajax_referer('mywpseo_analyze', '_wpnonce');
```

**API permissions:**
- `manage_options` - Admin settings
- `edit_posts` - Post SEO data
- No auth - Public endpoints (sitemap, meta tags)

## Extensibility

### Hooks Provided

**Actions:**
- `mywpseo_init` - After plugin initialization
- `mywpseo_settings_updated` - After settings save
- `mywpseo_before_analyze` - Before running analysis
- `mywpseo_after_analyze` - After analysis complete

**Filters:**
- `mywpseo_settings_defaults` - Modify default settings
- `mywpseo_meta_tags` - Modify output meta tags
- `mywpseo_sitemap_posts` - Modify sitemap post list
- `mywpseo_analyzer_checks` - Register custom analyzer checks

**Example extension:**
```php
// Add custom analyzer check
add_filter('mywpseo_analyzer_checks', function($checks) {
    $checks[] = MyCustomCheck::class;
    return $checks;
});
```

## Performance Considerations

**Caching:**
- Transients for external API responses (24-hour TTL)
- Object cache for frequently accessed settings
- Static cache for analyzer results during request

**Lazy loading:**
- Admin assets only loaded on plugin pages
- Analyzer only runs on demand
- Sitemap generated on first request, cached thereafter

**Database optimization:**
- Post meta indexed for fast lookups
- Settings stored as single serialized option
- Batch queries where possible

**Asset optimization:**
- Minified and concatenated JS/CSS
- Tree-shaken dependencies
- Code splitting for admin React app

## Dependencies

**PHP:**
- WordPress 5.0+
- PHP 7.4+
- No third-party PHP dependencies

**JavaScript:**
- React 18.x
- Redux Toolkit 1.9.x
- React Router 6.x
- Chart.js (for analytics)

**Development:**
- @wordpress/scripts (build tooling)
- PHPUnit (testing)
- PHPCS (linting)

## Future Architecture Considerations

**Potential improvements:**
- Migrate from Redux to React Context + useReducer (lighter)
- Add GraphQL endpoint for more efficient data fetching
- Implement service worker for offline admin capabilities
- Add pub/sub event system for better component decoupling
- Consider extracting analyzer into standalone library
