# Agent Skill Installation

## Publish Skill Template

```bash
php artisan vendor:publish --tag=laravel-components-skill
```

Expected output file:

- `docs/vendor/laravel-components/skills/laravel-components-development/SKILL.md`

## Install to Codex Skills Directory

1. Create folder:
   - `~/.codex/skills/laravel-components-development`
2. Copy published file:
   - from `docs/vendor/laravel-components/skills/laravel-components-development/SKILL.md`
   - to `~/.codex/skills/laravel-components-development/SKILL.md`

## How to Trigger in Session

Use prompt that clearly asks for this skill context, for example:

- `Use skill laravel-components-development to implement a new x-comp::button variant.`
- `Use laravel-components-development skill and follow docs/index.md for this theming task.`

## Quick Verification Checklist

- Skill file exists at: `~/.codex/skills/laravel-components-development/SKILL.md`
- Session prompt explicitly mentions skill name: `laravel-components-development`
- Agent response references package docs path (for example `docs/index.md` or related docs file)

## Troubleshooting

- Skill not picked up:
  - Ensure folder and file names match exactly: `laravel-components-development/SKILL.md`.
  - Start a new session after copying skill file.
- References not found:
  - Ensure package docs are present and `docs/index.md` includes current docs list.
- Wrong behavior scope:
  - Use explicit prompt with skill name and target area (components/theming/layout/utilities).
