# Laravel Components Guides

This document defines the standard workflow and output quality for developing components in `indrahulu/laravel-components`.

## Purpose and Principles

- Build components as reusable package assets, not app-specific shortcuts.
- Keep logic in class components and keep Blade focused on presentation.
- Keep customization easy through config and optional view publishing.
- Prioritize accessibility and predictable API defaults.
- Preserve backward compatibility when extending component behavior.

## Component Architecture Standard

Use this layout for every component:

- Class: `src/View/Components/<ComponentName>.php`
- Blade: `resources/views/components/<component-name>.blade.php`
- JS interactivity (if needed): `resources/js/components/<component-name>.js`
- Config hook: `config/laravel-components.php` under `themes.<theme>.components.<component-name>`
- Docs: `docs/components/<component-name>.md`

Rules:

- Put normalization, fallback logic, and derived state in class component.
- Keep Blade free from heavy business logic.
- Place complex client-side behavior in publishable JS asset files, not inline Blade script blocks.
- Use descriptive prop names and explicit defaults.

## Public API Contract

- Prefer stable prop names; avoid renaming without deprecation path.
- Define clear default and fallback behavior for each prop.
- Support attribute forwarding via `$attributes` for native HTML/Livewire attributes.
- Keep component usage ergonomic for common cases, extensible for advanced cases.

## Styling Contract

Styling priority order must be:

1. Global tokens in active theme (`themes.<theme>.tokens.*`)
2. Component class map (`themes.<theme>.components.<component>.class.*`)
3. Per-usage class override props (example: `inputClass`)

Guidelines:

- Use tokens for shared cross-component style primitives.
- Use component class map for component-specific structure and states.
- Keep per-usage overrides optional, not mandatory for normal usage.

## Config Standard

Use a single config file: `config/laravel-components.php`

Minimum structure:

- `theme.active` (active theme name)
- `themes.<theme>.tokens.*` (global style tokens used by runtime)
- `themes.<theme>.components.<component>.class.*` (component style map used by runtime)
- `themes.<theme>.behavior.*` (non-class behavioral config)

Config keys must be runtime-accurate:

- Do not document keys as active if code does not read them.
- Keep fallback behavior in class component when config key is missing/invalid.

## Service Provider Standard

- Register components with namespace registration:
  - `Blade::componentNamespace('Indrahulu\\LaravelComponents\\View\\Components', 'comp')`
- Load namespaced views:
  - `$this->loadViewsFrom(..., 'laravel-components')`
- Keep publish tags stable:
  - `laravel-components-config`
  - `laravel-components-views`
  - `laravel-components-assets`
  - `laravel-components-theme`
  - `laravel-components-safelist`
  - `laravel-components-layouts`
  - `laravel-components-skill`
  - `laravel-components-docs`

## Documentation Standard

Each component must have docs in `docs/components/<component>.md`.
Theme contract must be documented in `docs/theming/theme-contract.md`.
All package docs must be listed in `docs/index.md`.

Required section order:

1. `# <Component Name>`
2. `## Component Tag Registration`
3. `## Basic Usage`
4. `## Props Reference`
5. `## Fallback and Resolution Rules`
6. `## Attribute Forwarding`
7. `## Usage Examples`
8. `## Styling Customization`
9. `## Publish Assets`
10. `## Prerequisites` (optional, only when host-app dependencies/assumptions exist)

`Props Reference` table must include:

- `Prop`
- `Type`
- `Default`
- `Valid Values / Alternatives`
- `Purpose`

Documentation rules:

- Must match runtime implementation (constructor props, defaults, behavior).
- Example snippets may only use supported props.
- Do not add migration/changelog sections to usage docs.
- When adding/removing docs, update `docs/index.md` in the same change.
- Keep skill content doc-driven: store detailed references in docs and keep skill instructions concise.

## Agent and Contributor Workflow

When adding/updating a component:

1. Implement/adjust class component.
2. Implement/adjust Blade template.
3. Add/update config hooks for styling customization.
4. Add/update component docs.
5. Verify guide compliance before merge.
6. If default theme class map changes, regenerate safelist:
   - `php artisan laravel-components:generate-safelist --output=resources/css/safelist/laravel-components.txt`

Avoid:

- Hardcoding style decisions that should be configurable.
- Duplicating logic between class and Blade.
- Introducing host-app assumptions into package code.

## Test Scope Rules

- Keep provider coverage centralized in `tests/Feature/Provider/PackageProviderTest.php`.
- Do not create provider-level tests per component when coverage already exists in component feature tests and provider aggregate tests.

## Component Audit Standard

Use this audit pattern whenever reviewing a component before publish/release.

### Audit Dimensions

Evaluate each component across these dimensions:

1. **Production Readiness**
   - Is runtime behavior stable for expected usage?
   - Are fallback/default rules predictable and safe?
   - Are there obvious runtime risks or missing safeguards?

2. **Publishability**
   - Can this component be distributed as package behavior without host-app coupling?
   - Are package prerequisites explicitly documented?
   - Are provider/config/view/docs contracts complete?

3. **Developer Experience (DX)**
   - Is API ergonomic for common use?
   - Are props clear and discoverable through docs?
   - Are attribute forwarding and customization paths intuitive?

4. **Code Efficiency and Maintainability**
   - Is logic located in class component (not leaked into heavy Blade logic)?
   - Is normalization/fallback code coherent and non-duplicative?
   - Is complexity proportional to feature scope?

5. **Styling Customization Readiness**
   - Can styles be customized via config without editing package code?
   - Is override order consistent with package contract?
   - Is full override still possible via publishable views?

### Severity Levels

Classify findings with these levels:

- **High**: blocks production/publish readiness (must fix before release).
- **Medium**: significant quality or portability risk (fix before broad adoption).
- **Low**: improvement opportunity (can be scheduled, does not block immediate usage).

### Findings Format

Every finding must include:

1. Severity (`High` / `Medium` / `Low`)
2. Short title
3. Evidence (file reference and concrete behavior)
4. Impact (why it matters)
5. Recommended action (specific and implementable)

Preferred ordering:

1. All findings sorted by severity
2. Open assumptions/questions (if any)
3. Optional short summary

### Evidence Rules

- Base findings on current code and docs in package.
- Include direct file references for important findings.
- Avoid vague statements without implementation evidence.
- Distinguish clearly between facts and recommendations.

### Actionable Recommendation Rules

Recommendations must be:

- Specific (name exact change area)
- Minimal (smallest safe fix first)
- Aligned with package standards in this guide
- Compatible with backward-compatibility expectations

### Audit Decision Output

End every audit with explicit status:

- **Ready**: no High findings and no Medium findings that block intended usage.
- **Conditionally Ready**: usable with clearly stated constraints/prerequisites.
- **Not Ready**: one or more blocking findings remain.

## Component Blueprint

Use this sequence for new components:

1. Create class component with typed props and default/fallback rules.
2. Create namespaced Blade view with clean markup and attribute forwarding.
3. Add component style map to `config/laravel-components.php`.
4. Write `docs/components/<component>.md` using required section order.
5. Confirm registration and publish tags remain consistent.
