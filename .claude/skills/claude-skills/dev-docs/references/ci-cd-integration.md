# CI/CD Integration for Internal Documentation

> How to automate documentation freshness checks and updates in your CI/CD pipeline
> For use with the dev-docs skill

## Overview

Integrating internal documentation checks into your CI/CD pipeline ensures docs stay fresh and accurate. This guide shows how to add documentation validation to GitHub Actions, GitLab CI, and other platforms.

---

## Quick Start

**Basic workflow:**
1. On every PR: Check if code changes require doc updates
2. On doc updates: Validate doc structure and links
3. On main/dev merge: Optionally auto-update staleness warnings

**Implementation options:**
- **Lightweight**: Run update script, fail if updates needed (strict freshness)
- **Moderate**: Run update script, warn but don't fail (advisory)
- **Heavy**: Auto-generate documentation diffs, post as PR comments

---

## GitHub Actions Integration

### Option 1: Documentation Freshness Check (Recommended)

Create `.github/workflows/doc-check.yml`:

```yaml
name: Documentation Freshness Check

on:
  pull_request:
    branches: [main, dev]
    paths:
      - 'inc/**/*.php'
      - 'src/**/*.{js,jsx,ts,tsx}'
      - 'package.json'
      - 'composer.json'

jobs:
  check-docs:
    runs-on: ubuntu-latest

    steps:
      - uses: actions/checkout@v4
        with:
          fetch-depth: 0  # Full history for commit range

      - name: Check documentation freshness
        run: |
          chmod +x scripts/update-internal-docs.sh

          # Get commit range for this PR
          BASE_SHA=${{ github.event.pull_request.base.sha }}
          HEAD_SHA=${{ github.sha }}

          # Run update script
          OUTPUT=$(./scripts/update-internal-docs.sh "$BASE_SHA..$HEAD_SHA")

          # Check if updates are needed
          if echo "$OUTPUT" | grep -q "Documentation updates recommended"; then
            echo "::warning::Internal documentation may need updates"
            echo "$OUTPUT"
            # Uncomment to fail the check (strict mode):
            # exit 1
          else
            echo "✅ Documentation is up to date"
          fi

      - name: Comment PR (optional)
        if: failure()
        uses: actions/github-script@v7
        with:
          script: |
            github.rest.issues.createComment({
              issue_number: context.issue.number,
              owner: context.repo.owner,
              repo: context.repo.repo,
              body: '⚠️ **Documentation Update Needed**\n\nThis PR modifies code that may require internal documentation updates. Please review the docs before merging.'
            })
```

### Option 2: Documentation Validation

Create `.github/workflows/doc-validate.yml`:

```yaml
name: Validate Internal Docs

on:
  pull_request:
    paths:
      - 'internal-docs/**/*.md'

jobs:
  validate-docs:
    runs-on: ubuntu-latest

    steps:
      - uses: actions/checkout@v4

      - name: Check documentation structure
        run: |
          # Verify all 13 required docs exist
          REQUIRED_DOCS=(
            "README.md"
            "product-vision.md"
            "architecture.md"
            "codebase-map.md"
            "apis.md"
            "coding-standards.md"
            "ui-and-copy.md"
            "onboarding.md"
            "ai-agent-guide.md"
            "troubleshooting.md"
            "faq.md"
            "glossary.md"
            "maintenance.md"
          )

          MISSING=()
          for doc in "${REQUIRED_DOCS[@]}"; do
            if [ ! -f "internal-docs/$doc" ]; then
              MISSING+=("$doc")
            fi
          done

          if [ ${#MISSING[@]} -gt 0 ]; then
            echo "::error::Missing required documentation files:"
            printf '  - %s\n' "${MISSING[@]}"
            exit 1
          fi

          echo "✅ All 13 required documentation files present"

      - name: Check for broken internal links
        run: |
          # Find all markdown links
          BROKEN_LINKS=()

          for file in internal-docs/*.md; do
            # Extract markdown links [text](path)
            grep -oP '\[.*?\]\(\K[^)]+' "$file" | while read -r link; do
              # Skip external links
              if [[ "$link" =~ ^https?:// ]]; then
                continue
              fi

              # Check if file exists relative to internal-docs/
              if [ ! -f "internal-docs/$link" ] && [ ! -f "$link" ]; then
                echo "::warning file=$file::Broken link: $link"
              fi
            done
          done

      - name: Check for sensitive data
        run: |
          # Check for common secrets patterns
          if grep -r -E "(api[_-]?key|password|secret|token|auth)" internal-docs/ --include="*.md" | grep -v "# "; then
            echo "::error::Potential sensitive data found in docs"
            exit 1
          fi
```

---

## GitLab CI Integration

Add to `.gitlab-ci.yml`:

```yaml
doc-freshness-check:
  stage: test
  rules:
    - if: $CI_PIPELINE_SOURCE == "merge_request_event"
      changes:
        - inc/**/*.php
        - src/**/*.{js,jsx}
        - package.json
        - composer.json
  script:
    - chmod +x scripts/update-internal-docs.sh
    - |
      OUTPUT=$(./scripts/update-internal-docs.sh "$CI_MERGE_REQUEST_DIFF_BASE_SHA..$CI_COMMIT_SHA")
      if echo "$OUTPUT" | grep -q "Documentation updates recommended"; then
        echo "⚠️ Internal documentation may need updates"
        echo "$OUTPUT"
        # Uncomment to fail (strict mode):
        # exit 1
      fi
  allow_failure: true  # Advisory mode

validate-docs:
  stage: test
  rules:
    - if: $CI_PIPELINE_SOURCE == "merge_request_event"
      changes:
        - internal-docs/**/*.md
  script:
    - |
      # Check all required docs exist
      REQUIRED=(README.md product-vision.md architecture.md codebase-map.md apis.md coding-standards.md ui-and-copy.md onboarding.md ai-agent-guide.md troubleshooting.md faq.md glossary.md maintenance.md)
      for doc in "${REQUIRED[@]}"; do
        if [ ! -f "internal-docs/$doc" ]; then
          echo "Missing: $doc"
          exit 1
        fi
      done
      echo "✅ All required docs present"
```

---

## CircleCI Integration

Add to `.circleci/config.yml`:

```yaml
jobs:
  check-docs:
    docker:
      - image: cimg/base:stable
    steps:
      - checkout
      - run:
          name: Check documentation freshness
          command: |
            chmod +x scripts/update-internal-docs.sh
            ./scripts/update-internal-docs.sh HEAD~10..HEAD

workflows:
  version: 2
  pr-checks:
    jobs:
      - check-docs:
          filters:
            branches:
              ignore: main
```

---

## Jenkins Integration

Add to `Jenkinsfile`:

```groovy
pipeline {
    agent any

    stages {
        stage('Check Documentation') {
            when {
                changeRequest()
            }
            steps {
                script {
                    sh '''
                        chmod +x scripts/update-internal-docs.sh
                        OUTPUT=$(./scripts/update-internal-docs.sh "${GIT_PREVIOUS_COMMIT}..${GIT_COMMIT}")

                        if echo "$OUTPUT" | grep -q "Documentation updates recommended"; then
                            echo "⚠️ Documentation may need updates"
                            echo "$OUTPUT"
                            // Uncomment to fail build:
                            // error("Documentation updates required")
                        fi
                    '''
                }
            }
        }
    }
}
```

---

## Custom Pre-Commit Hook (Local Development)

Add to `.git/hooks/pre-commit`:

```bash
#!/usr/bin/env bash
# Pre-commit hook to check documentation freshness

# Only run if code files changed
if git diff --cached --name-only | grep -E "\.(php|js|jsx)$" >/dev/null; then
  echo "Checking if documentation needs updates..."

  # Run update script on staged changes
  if [ -x scripts/update-internal-docs.sh ]; then
    OUTPUT=$(git diff --cached --name-only | ./scripts/update-internal-docs.sh)

    if echo "$OUTPUT" | grep -q "Documentation updates recommended"; then
      echo "⚠️  Warning: Your changes may require documentation updates"
      echo "$OUTPUT"
      echo ""
      echo "Proceed with commit anyway? [y/N]"
      read -r response

      if [[ ! "$response" =~ ^[Yy]$ ]]; then
        echo "Commit aborted. Update documentation and try again."
        exit 1
      fi
    fi
  fi
fi
```

Make executable:
```bash
chmod +x .git/hooks/pre-commit
```

---

## Advanced: Auto-Generate Documentation Diffs

For teams that want AI-powered documentation suggestions in PRs:

```yaml
name: Auto-Generate Doc Updates

on:
  pull_request:
    branches: [main, dev]

jobs:
  suggest-doc-updates:
    runs-on: ubuntu-latest

    steps:
      - uses: actions/checkout@v4

      - name: Analyze changes and suggest updates
        run: |
          # Run update script to identify what changed
          UPDATES=$(./scripts/update-internal-docs.sh "${{ github.event.pull_request.base.sha }}..${{ github.sha }}")

          # Post as PR comment with suggestions
          echo "$UPDATES" > /tmp/doc-suggestions.txt

      - name: Comment suggestions
        uses: actions/github-script@v7
        with:
          script: |
            const fs = require('fs');
            const suggestions = fs.readFileSync('/tmp/doc-suggestions.txt', 'utf8');

            github.rest.issues.createComment({
              issue_number: context.issue.number,
              owner: context.repo.owner,
              repo: context.repo.repo,
              body: `## 📚 Documentation Update Suggestions\n\n${suggestions}\n\n*This is an automated suggestion. Please review and update as needed.*`
            });
```

---

## Best Practices

### 1. Start Advisory, Move to Strict

**Phase 1: Advisory (first 2-4 weeks)**
- Run doc checks but don't fail builds
- Let team get used to keeping docs fresh
- Gather feedback on false positives

**Phase 2: Strict (after adoption)**
- Fail builds if critical docs outdated
- Require doc updates in same PR as code changes

### 2. Exclude Non-Critical Paths

Don't trigger doc checks for:
- Test file changes
- Build configuration tweaks
- Minor typo fixes
- Dependency patches

**Example paths filter:**
```yaml
paths-ignore:
  - '**/*.test.{js,php}'
  - '**/tests/**'
  - '*.md'
  - 'package-lock.json'
  - 'composer.lock'
```

### 3. Cache Results for Performance

```yaml
- name: Cache doc check results
  uses: actions/cache@v3
  with:
    path: .doc-check-cache
    key: doc-check-${{ github.sha }}
    restore-keys: doc-check-
```

### 4. Separate Workflows by Priority

**High-priority (block merge):**
- Security pattern changes
- API endpoint changes
- Major architecture refactors

**Low-priority (warn only):**
- UI text tweaks
- Minor helper functions
- Code formatting

---

## Metrics and Monitoring

Track documentation health over time:

```yaml
- name: Track documentation staleness
  run: |
    # Check last update date of each doc
    for doc in internal-docs/*.md; do
      LAST_UPDATE=$(git log -1 --format="%ai" -- "$doc")
      DAYS_OLD=$(( ($(date +%s) - $(date -d "$LAST_UPDATE" +%s)) / 86400 ))

      if [ $DAYS_OLD -gt 90 ]; then
        echo "::warning file=$doc::Doc is $DAYS_OLD days old, consider reviewing"
      fi
    done
```

---

## Troubleshooting CI Integration

### Issue: Script fails in CI but works locally

**Cause:** Different shell environment, missing tools

**Solution:**
```yaml
- name: Install dependencies
  run: |
    # Ensure bash 4+
    bash --version
    # Install GNU grep if needed
    apt-get update && apt-get install -y grep
```

### Issue: Commit range not available

**Cause:** Shallow checkout in CI

**Solution:**
```yaml
- uses: actions/checkout@v4
  with:
    fetch-depth: 0  # Full history
```

### Issue: False positives triggering too often

**Cause:** Overly aggressive pattern matching

**Solution:** Tune `update-internal-docs.sh` patterns for your project:
```bash
# Make patterns more specific
if files_match_pattern "^inc/api/.*Controller\.php" | grep -q .; then
  # Only trigger for Controller files in api/ directory
fi
```

---

## Related Documentation

- [update-internal-docs.sh](../scripts/update-internal-docs.sh) - The automation script
- [maintenance.md template](doc-templates.md#maintenancemd-template-structure) - Doc maintenance guide
- [Git Workflow](git-workflow.md) - PR and commit process
