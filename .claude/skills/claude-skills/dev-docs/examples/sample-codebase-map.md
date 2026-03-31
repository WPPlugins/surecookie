# Codebase Map

> Sample codebase map for a WordPress SEO plugin
> This is an example to demonstrate structure and level of detail

## Root Directory

### Core Files

| File | Purpose |
|------|---------|
| `mywpseo.php` | Main plugin file, bootstrap, WordPress header, initialization |
| `composer.json` | PHP dependencies (none currently), PSR-4 autoloader config |
| `package.json` | Node dependencies, build scripts (build, dev, lint) |
| `webpack.config.js` | Frontend build configuration (extends @wordpress/scripts) |
| `.distignore` | Files excluded from WordPress.org releases |
| `.gitattributes` | Git export settings (export-ignore for dev files) |
| `phpcs.xml` | PHP CodeSniffer configuration (WordPress standards) |
| `phpunit.xml` | PHPUnit test runner configuration |

### Configuration Files

- `.eslintrc.js` - JavaScript linting rules (extends @wordpress/eslint-plugin)
- `.prettierrc` - Code formatting rules (2-space indent, single quotes)
- `.editorconfig` - Editor settings (tabs for PHP, spaces for JS)
- `.nvmrc` - Node version specification (v18)

### Documentation Files

- `README.md` - User-facing documentation for WordPress.org
- `README.txt` - WordPress.org readme format
- `CHANGELOG.md` - Version history
- `LICENSE` - GPL v2 license

## /inc/

**Purpose:** PHP backend logic, all classes organized by responsibility

**Namespace:** `MyWPSEO\Inc\`

**Naming convention:** PSR-4 autoloading, PascalCase class names, PascalCase file names

### /inc/Plugin.php

**Class:** `MyWPSEO\Inc\Plugin`

**Purpose:** Main plugin class, singleton orchestrator, component loader

**Key methods:**
- `get_instance()` - Singleton accessor
- `load_dependencies()` - Instantiate all components
- `register_hooks()` - Register WordPress actions/filters

**Initialization order:**
1. Load settings
2. Instantiate data layer
3. Instantiate API controllers
4. Instantiate admin components
5. Instantiate public components

---

### /inc/Admin/

**Purpose:** WordPress admin-specific functionality

**Namespace:** `MyWPSEO\Inc\Admin\`

#### Key Files

| File | Class | Purpose |
|------|-------|---------|
| `Menu.php` | `Admin\Menu` | Register admin menu, render admin pages, enqueue React app |
| `Settings.php` | `Admin\Settings` | Settings API wrapper, defaults, validation |
| `AdminAjax.php` | `Admin\AdminAjax` | Legacy AJAX handlers (non-REST operations) |
| `MetaBox.php` | `Admin\MetaBox` | SEO meta box in post editor |
| `Notices.php` | `Admin\Notices` | Admin notice management |

**Pattern:**
- Each class is a singleton
- Hooks registered in `register_hooks()` method
- Assets enqueued conditionally based on current screen

---

### /inc/Api/

**Purpose:** REST API controllers and endpoints

**Namespace:** `MyWPSEO\Inc\Api\`

**Base namespace:** `/wp-json/mywpseo/v1`

#### Key Files

| File | Class | Purpose |
|------|-------|---------|
| `Base.php` | `Api\Base` | Base controller with common methods (permissions, responses) |
| `SettingsController.php` | `Api\SettingsController` | GET/POST /settings - Settings CRUD |
| `PostsController.php` | `Api\PostsController` | GET/POST /posts/{id}/seo - Post SEO data |
| `AnalyticsController.php` | `Api\AnalyticsController` | GET /analytics/{id} - Analytics data from cache |
| `SitemapController.php` | `Api\SitemapController` | POST /sitemap/regenerate - Force sitemap regeneration |

**Pattern:**
- All controllers extend `Api\Base`
- `register_routes()` method defines endpoints
- `validate_permission()` checks capabilities
- Responses use `send_success()` / `send_error()` helpers

**Authentication:**
- WordPress nonces (automatic via REST API)
- Capability checks (`manage_options` for admin, `edit_posts` for post data)

---

### /inc/Data/

**Purpose:** Database interactions, data storage/retrieval abstraction

**Namespace:** `MyWPSEO\Inc\Data\`

#### Key Files

| File | Class | Purpose |
|------|-------|---------|
| `SettingsManager.php` | `Data\SettingsManager` | WordPress options CRUD for plugin settings |
| `PostMeta.php` | `Data\PostMeta` | Post meta CRUD for SEO data (title, description, etc.) |
| `AnalyticsCache.php` | `Data\AnalyticsCache` | Transient caching for external API responses |

**Storage mechanisms:**
- **WordPress options:** Plugin settings (`mywpseo_settings`)
- **Post meta:** Per-post SEO data (`_mywpseo_title`, `_mywpseo_description`, `_mywpseo_keywords`)
- **Transients:** Cached analytics data (`mywpseo_analytics_{post_id}`, 24-hour TTL)

**No custom tables** - relies entirely on WordPress core storage

---

### /inc/Public/

**Purpose:** Frontend-facing functionality visible to site visitors

**Namespace:** `MyWPSEO\Inc\Public\`

#### Key Files

| File | Class | Purpose |
|------|-------|---------|
| `MetaTags.php` | `Public\MetaTags` | Inject SEO meta tags into `<head>` (Open Graph, Twitter Cards) |
| `Sitemap.php` | `Public\Sitemap` | Generate XML sitemaps on demand, handle `/sitemap.xml` requests |
| `Breadcrumbs.php` | `Public\Breadcrumbs` | Breadcrumb markup with Schema.org support |
| `StructuredData.php` | `Public\StructuredData` | JSON-LD schema markup (Article, Organization) |

**Hooks used:**
- `wp_head` - Output meta tags and structured data
- `init` - Register sitemap rewrite rules
- `template_redirect` - Serve sitemap XML

**Template tags provided:**
- `mywpseo_breadcrumbs()` - Display breadcrumbs
- `mywpseo_meta_tags()` - Manually output meta tags

---

### /inc/Analyzer/

**Purpose:** Content analysis engine for SEO scoring

**Namespace:** `MyWPSEO\Inc\Analyzer\`

#### Key Files

| File | Class | Purpose |
|------|-------|---------|
| `ContentAnalyzer.php` | `Analyzer\ContentAnalyzer` | Main analyzer orchestrator, runs all checks |
| `CheckInterface.php` | `Analyzer\CheckInterface` | Interface for analyzer checks |
| `CheckResult.php` | `Analyzer\CheckResult` | Value object for check results |

#### /inc/Analyzer/Checks/

Individual analyzer checks:

| File | Class | Purpose |
|------|-------|---------|
| `TitleLength.php` | `Checks\TitleLength` | Check title length (50-60 chars optimal) |
| `KeywordDensity.php` | `Checks\KeywordDensity` | Check keyword usage (1-2% optimal) |
| `ReadabilityScore.php` | `Checks\ReadabilityScore` | Flesch reading ease score |
| `ImageAltText.php` | `Checks\ImageAltText` | Check all images have alt text |
| `InternalLinks.php` | `Checks\InternalLinks` | Check internal linking (3+ links) |
| `MetaDescription.php` | `Checks\MetaDescription` | Check meta description length |

**Pattern:**
- All checks implement `CheckInterface`
- Return `CheckResult` object with status (pass/warning/fail) and message
- Checks are independently testable

---

### /inc/Integrations/

**Purpose:** Third-party service integrations

**Namespace:** `MyWPSEO\Inc\Integrations\`

#### Key Files

| File | Class | Purpose |
|------|-------|---------|
| `GoogleSearchConsole.php` | `Integrations\GoogleSearchConsole` | Fetch analytics from GSC API |
| `GoogleAnalytics.php` | `Integrations\GoogleAnalytics` | GA4 integration (future) |

**API credentials:** Stored encrypted in WordPress options

---

### /inc/Utils/

**Purpose:** Helper functions and utilities

**Namespace:** `MyWPSEO\Inc\Utils\`

#### Key Files

| File | Class | Purpose |
|------|-------|---------|
| `Sanitizer.php` | `Utils\Sanitizer` | Extended sanitization functions |
| `Validator.php` | `Utils\Validator` | Data validation (URLs, emails, etc.) |
| `Logger.php` | `Utils\Logger` | Debug logging (only in WP_DEBUG mode) |

---

## /src/

**Purpose:** Frontend source code (React/JavaScript)

**Build target:** Compiles to `/assets/js/admin.js` and `/assets/css/admin.css`

**Technology:** React 18, Redux Toolkit, React Router 6

### Root Files

| File | Purpose |
|------|---------|
| `index.jsx` | Entry point, renders React app into admin container |
| `App.jsx` | Root component, sets up routing and Redux Provider |

### /src/routes/

**Purpose:** Top-level page components (route containers)

| File | Route | Purpose |
|------|-------|---------|
| `dashboard.jsx` | `/#/dashboard` | Main dashboard overview |
| `settings.jsx` | `/#/settings` | Plugin settings page |
| `analytics.jsx` | `/#/analytics` | Analytics dashboard |
| `posts.jsx` | `/#/posts` | Bulk post SEO management |

**Routing:** Hash-based routing via React Router

### /src/components/

**Purpose:** Reusable React components

**Organization:** Each component in own folder with JS and CSS

```
components/
├── Button/
│   ├── Button.jsx
│   ├── Button.module.css
│   └── index.js
├── Card/
│   ├── Card.jsx
│   ├── Card.module.css
│   └── index.js
├── Modal/
│   ├── Modal.jsx
│   ├── Modal.module.css
│   └── index.js
├── SEOScore/
│   ├── SEOScore.jsx
│   └── index.js
└── AnalyzerResults/
    ├── AnalyzerResults.jsx
    ├── CheckItem.jsx
    └── index.js
```

**Naming:** PascalCase for components and folders

**Styling:** CSS Modules for component-scoped styles

### /src/store/

**Purpose:** Redux state management

| File | Purpose |
|------|---------|
| `index.js` | Store configuration, combines slices |
| `settingsSlice.js` | Settings state (plugin-wide settings) |
| `postsSlice.js` | Posts state (SEO data for posts) |
| `analyticsSlice.js` | Analytics state (cached analytics data) |
| `uiSlice.js` | UI state (modals, loading, notifications) |

**Pattern:**
- Redux Toolkit slices
- Async thunks for API calls
- Normalized state shape

**State structure:**
```javascript
{
  settings: { data: {...}, loading: false, error: null },
  posts: { byId: {...}, allIds: [], loading: false },
  analytics: { byPostId: {...}, loading: false },
  ui: { modalOpen: false, notification: null }
}
```

### /src/api/

**Purpose:** API client for REST endpoints

| File | Purpose |
|------|---------|
| `client.js` | Base API client with auth, nonce handling |
| `settings.js` | Settings API methods (get, update) |
| `posts.js` | Posts API methods (getSEOData, updateSEOData) |
| `analytics.js` | Analytics API methods (getAnalytics) |

**Pattern:**
```javascript
// client.js
export const apiRequest = async (endpoint, options = {}) => {
  const response = await fetch(`${wpApiSettings.root}mywpseo/v1/${endpoint}`, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      'X-WP-Nonce': wpApiSettings.nonce,
      ...options.headers,
    },
  });
  return response.json();
};

// settings.js
export const getSettings = () => apiRequest('settings');
export const updateSettings = (data) => apiRequest('settings', {
  method: 'POST',
  body: JSON.stringify(data),
});
```

### /src/utils/

**Purpose:** JavaScript utility functions

| File | Purpose |
|------|---------|
| `validators.js` | Client-side validation (URLs, emails) |
| `formatters.js` | Data formatting (dates, numbers) |
| `constants.js` | Shared constants |

---

## /assets/

**Purpose:** Compiled and static assets

**Generated files (DO NOT EDIT):**
- `/assets/js/admin.js` - Compiled admin JS (from src/)
- `/assets/js/admin.asset.php` - Asset manifest with dependencies
- `/assets/css/admin.css` - Compiled admin CSS

**Static files:**
- `/assets/images/` - Plugin images, icons
- `/assets/fonts/` - Custom fonts (if any)

---

## /templates/

**Purpose:** PHP template files for rendering HTML

| File | Purpose |
|------|---------|
| `admin-page.php` | Admin page wrapper (renders React root) |
| `meta-box.php` | SEO meta box template |

**Usage:** Loaded via `include` or `load_template()`

**Naming:** Lowercase with hyphens

---

## /languages/

**Purpose:** Translation files for internationalization

| File | Purpose |
|------|---------|
| `mywpseo.pot` | Translation template (generated) |
| `mywpseo-es_ES.po` | Spanish translations (example) |
| `mywpseo-es_ES.mo` | Compiled Spanish translations |

**Generated by:** `wp i18n make-pot`

---

## /tests/

**Purpose:** Automated tests

### /tests/phpunit/

**Purpose:** PHPUnit tests for PHP code

```
tests/phpunit/
├── bootstrap.php              # Test bootstrap
├── Unit/                      # Unit tests (isolated)
│   ├── SettingsManagerTest.php
│   ├── ContentAnalyzerTest.php
│   └── ...
├── Integration/               # Integration tests (with WordPress)
│   ├── ApiTest.php
│   ├── MetaTagsTest.php
│   └── ...
└── Fixtures/                  # Test data
    └── sample-post.html
```

**Run:** `composer test`

### /tests/js/

**Purpose:** JavaScript tests (Jest)

```
tests/js/
├── components/
│   ├── Button.test.jsx
│   └── SEOScore.test.jsx
└── utils/
    └── validators.test.js
```

**Run:** `npm test`

---

## /internal-docs/

**Purpose:** Internal developer documentation (this folder)

**NOT included in release builds** (excluded via .distignore and .gitattributes)

Files:
- `README.md` - Documentation index
- `architecture.md` - This file you're reading
- `apis.md` - REST endpoints, hooks, filters
- `coding-standards.md` - PHP/JS conventions
- And more...

---

## /vendor/

**Purpose:** Composer dependencies

**Generated by:** `composer install`

**Not committed to git** (in .gitignore)

**Currently:** Only contains Composer autoloader (no third-party dependencies)

---

## /node_modules/

**Purpose:** npm dependencies

**Generated by:** `npm install`

**Not committed to git** (in .gitignore)

**Key dependencies:**
- React 18.x
- Redux Toolkit
- React Router
- @wordpress/scripts

---

## Naming Conventions

### PHP

**Files:**
- Classes: `PascalCase.php` (e.g., `SettingsManager.php`)
- Follows PSR-4 autoloading

**Classes:**
- PascalCase (e.g., `SettingsManager`, `ContentAnalyzer`)

**Methods/Functions:**
- snake_case (e.g., `get_settings()`, `register_hooks()`)

**Constants:**
- UPPER_SNAKE_CASE (e.g., `MYWPSEO_VERSION`)

### JavaScript

**Files:**
- Components: PascalCase.jsx (e.g., `Button.jsx`)
- Utilities: camelCase.js (e.g., `validators.js`)

**Variables/Functions:**
- camelCase (e.g., `getUserData`, `isValid`)

**Components:**
- PascalCase (e.g., `SettingsPage`, `SEOScore`)

### CSS

**Classes:**
- BEM methodology: `block__element--modifier`
- Or CSS Modules: scoped automatically

---

## Important Files to Know

| File | Why It Matters |
|------|----------------|
| `mywpseo.php` | Entry point, understand plugin initialization |
| `inc/Plugin.php` | Main orchestrator, see how components connect |
| `inc/Api/Base.php` | Base for all REST endpoints, understand API patterns |
| `src/index.jsx` | Frontend entry point |
| `src/store/index.js` | State management, understand data flow |
| `webpack.config.js` | Build process, understand asset compilation |
| `composer.json` | Autoloader configuration |
| `package.json` | Build scripts and dependencies |

---

## Quick Navigation Tips

**To find:**
- REST endpoints → `/inc/Api/`
- Admin pages → `/inc/Admin/Menu.php`
- Frontend meta tags → `/inc/Public/MetaTags.php`
- React components → `/src/components/`
- State management → `/src/store/`
- Database operations → `/inc/Data/`
- Content analysis → `/inc/Analyzer/`
- Tests → `/tests/`

**To understand:**
- Plugin initialization → Read `mywpseo.php` then `inc/Plugin.php`
- A specific feature → Search for class name, then trace from REST endpoint
- Frontend flow → Start at `src/index.jsx`, follow routing
- Data flow → See [architecture.md](architecture.md)

---

## Folder Size Reference

Approximate line counts (for context):

- `/inc/` - ~5,000 lines PHP
- `/src/` - ~3,000 lines JS/JSX
- `/tests/` - ~2,000 lines
- `/assets/` - Generated, ~800KB compiled

Total: ~10,000 lines of code (excluding dependencies)
