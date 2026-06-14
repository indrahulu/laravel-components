# laravel-components-development

Use this skill when working with `indrahulu/laravel-components` package features.

## Activation Triggers

Activate this skill when the task involves:

- Blade package components using `x-comp::*`
- package theming/tokens/safelist integration
- starter layout publish/customization
- package utilities (`ExceptionService`, `IndexQueryService`, `HasEnumOptions`, `PreservesIndexState`)
- package helper commands (`laravel-components:setup-tailwind`, `laravel-components:doctor`, `laravel-components:generate-safelist`)

## Workflow

1. Start from docs index: `docs/index.md`.
2. Open only the relevant document group for the current task:
   - component behavior: `docs/components/*`
   - theme contract: `docs/theming/theme-contract.md`
   - layout usage: `docs/layouts/*`
   - utility contracts: `docs/utilities/*`
3. Keep changes aligned with package runtime behavior and existing tests.
4. When API/config behavior changes, update related docs and tests in the same change set.

## Guardrails

- Treat package docs as source of truth; do not duplicate long reference content here.
- Keep namespace and usage examples aligned with current package contract (`x-comp::*`).
- If adding/removing docs files, update `docs/index.md`.
- Preserve publish tag contracts in service provider.

## Quick References

- Package readme: `README.md`
- Contributor guide: `GUIDES.md`
- Docs index: `docs/index.md`
