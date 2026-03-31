# Codebase Scanning Strategy

> Comprehensive guide to discovering and analyzing WordPress plugin codebases  
> For use with the dev-docs skill

## Scanning Philosophy

**Goal:** Build a complete mental model of the codebase through systematic exploration.

**Principles:**
1. **Read, don't guess** - Always read actual files
2. **Structure first, details later** - Understand organization before diving deep
3. **Follow the data** - Trace how data flows through the system
4. **Pattern recognition** - Identify conventions and reuse patterns
5. **Recent changes matter** - Git history reveals active development areas

## Quick Start Tool Usage

**Find main plugin file:**
- Use Grep tool with pattern `Plugin Name:`, type `php`, output `files_with_matches`

**Map directory structure:**
- Use Glob tool with pattern `**/` to discover all directories

**Find REST endpoints:**
- Use Grep tool with pattern `register_rest_route`, path `inc/`, output `content`

**Find hooks:**
- Use Grep tool with pattern `do_action|apply_filters`, path `inc/`, output `content`, head_limit `20`

**Recent changes:**
- Use Bash tool for git commands: `git log --name-only --since="2 weeks ago" --oneline`

## Phase 1: Initial Discovery

### Step 1: Identify Plugin Type

**Single plugin:**
```
plugin-name/
├── plugin-name.php (main file)
├── inc/ or includes/
├── src/ or assets/
```

**Monorepo:**
```
repo-root/
├── plugins/
│   ├── plugin-1/
│   └── plugin-2/
```

**Free + Pro split:**
```
├── plugin-name/ (free)
└── plugin-name-pro/ (paid)
```

### Step 2: Read Core Files

**Always read:**
1. Main plugin file (plugin-name.php)
2. composer.json (if exists)
3. package.json (if exists)

**Look for:**
- Plugin header (name, version, requirements)
- Constants defined
- Main plugin class
- Autoloader configuration
- Build scripts

### Step 3: Map Directory Structure

**Tool usage:**
- Use Glob tool with pattern `*` to list all files and directories
- Use Glob tool with pattern `**/` to discover all subdirectories recursively

**Common structures:**
- `inc/`, `includes/`, `src/` - PHP classes
- `src/`, `assets/src/` - Frontend source
- `assets/`, `dist/`, `build/` - Compiled assets
- `tests/` - Tests
- `templates/`, `views/` - PHP templates

## Phase 2: Backend Discovery

### Understand Autoloading

**PSR-4:**
```json
"autoload": {
  "psr-4": {
    "Plugin_Name\\": "inc/"
  }
}
```

**Custom autoloader:**
- May convert `Admin_Menu` → `class-admin-menu.php`
- Check main plugin file for autoloader logic

### Find Main Plugin Class

**Usually named:** `Plugin`, `Main`, `Core`

**Located at:** `inc/class-plugin.php`

**Read to understand:**
- Component initialization order
- Hook registration
- Dependency management

### Map PHP Organization

**Tool usage:**
- Use Glob tool with pattern `inc/**/*.php` to find all PHP files

**Common patterns:**
- By feature: `admin/`, `api/`, `public/`, `data/`
- By type: `classes/`, `interfaces/`, `traits/`
- Flat: All classes in `inc/`

### Discover Settings and Database

**Settings storage:**
- Use Grep tool with pattern `get_option|update_option`, path `inc/`, output `content`, head_limit `20`

**Post meta:**
- Use Grep tool with pattern `add_post_meta|update_post_meta`, path `inc/`, output `content`

**Custom tables:**
- Use Grep tool with pattern `CREATE TABLE|dbDelta`, path `inc/`, output `content`

## Phase 3: API Discovery

### REST API Endpoints

**Tool usage:**
- Use Grep tool with pattern `register_rest_route`, path `inc/`, output `content`

**Note for each endpoint:**
- Route path
- HTTP methods
- Controller class
- Permission callback

### Admin AJAX

**Tool usage:**
- Use Grep tool with pattern `wp_ajax_`, path `inc/`, output `content`

### Hooks and Filters

**Actions provided:**
- Use Grep tool with pattern `do_action`, path `inc/`, output `content`
- Manually filter out lines containing `add_action`

**Filters provided:**
- Use Grep tool with pattern `apply_filters`, path `inc/`, output `content`
- Manually filter out lines containing `add_filter`

### WP-CLI Commands

**Tool usage:**
- Use Grep tool with pattern `WP_CLI::add_command`, path `inc/`, output `content`

## Phase 4: Frontend Discovery

### Identify Framework

**Tool usage:**
- Use Read tool on `package.json`
- Look for dependencies: `react`, `vue`, `angular`

### Map Frontend Structure

**Tool usage:**
- Use Glob tool with pattern `src/*` to list top-level files/folders
- Use Glob tool with pattern `src/**/*` for deeper exploration

**Common React structure:**
```
src/
├── index.jsx
├── App.jsx
├── components/
├── pages/
├── store/
├── api/
└── utils/
```

### State Management

**Redux:**
- Use Read tool on `package.json` and search for `redux`

**Context:**
- Use Grep tool with pattern `createContext|useContext`, path `src/`, output `content`

### Routing

**Tool usage:**
- Use Read tool on `package.json` and search for `react-router`
- Use Grep tool with pattern `createRoute|Route path`, path `src/`, output `content`

## Phase 5: Security Patterns

### Check Sanitization

**Tool usage:**
- Use Grep tool with pattern `sanitize_text_field|sanitize_email`, path `inc/`, output `content`

### Check Escaping

**Tool usage:**
- Use Grep tool with pattern `esc_html|esc_attr|esc_url`, path `inc/`, output `content`
- Use Grep tool with same pattern, path `templates/`, output `content`

### Check Nonces

**Tool usage:**
- Use Grep tool with pattern `wp_verify_nonce|check_ajax_referer`, path `inc/`, output `content`

### Check Capabilities

**Tool usage:**
- Use Grep tool with pattern `current_user_can`, path `inc/`, output `content`

## Phase 6: Build and Release

### Identify Build System

**Tool usage:**
- Use Glob tool with pattern `{webpack.config.js,Gruntfile.js,gulpfile.js}` to find build files
- Use Read tool on `package.json` and look for `scripts` section

### Check Release Process

**Tool usage:**
- Use Read tool on `.distignore` (if exists)
- Use Read tool on `.gitattributes` and search for `export-ignore`
- Use Glob tool with pattern `.github/workflows/*` to list CI workflows

## Phase 7: Git History

### Recent Activity

```bash
# Last 20 commits
git log --oneline -20

# Files changed recently
git log --name-only --since="2 weeks ago" | grep -E "\.(php|js)" | sort | uniq

# Most active files
git log --format= --name-only --since="3 months ago" | sort | uniq -c | sort -rn | head -20
```

## Scanning Checklist

Before generating docs:

- [ ] Identified plugin type
- [ ] Read main plugin file, composer.json, package.json
- [ ] Mapped directory structure
- [ ] Understood autoloading
- [ ] Found main plugin class
- [ ] Identified settings storage
- [ ] Discovered database schema
- [ ] Found REST endpoints and AJAX handlers
- [ ] Cataloged hooks and filters
- [ ] Identified frontend framework
- [ ] Mapped frontend structure
- [ ] Checked security patterns
- [ ] Reviewed build/release process
- [ ] Analyzed recent git history

## After Scanning

You should have:
- Clear project structure understanding
- List of all major components
- Knowledge of data flow
- Security pattern notes
- List of APIs (REST, AJAX, hooks)
- Frontend architecture understanding
- Build/release process clarity

**Now ready to generate documentation.**
