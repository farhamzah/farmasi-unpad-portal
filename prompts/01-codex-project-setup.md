# Prompt — Codex Project Setup

Recommended model/effort: Codex High.

```text
Task: Implement EPIC-00 Project Setup.

Read first:
- AGENTS.md
- README.md
- docs/01-product-brief.md
- docs/02-scope-v1.md
- docs/05-technical-stack.md
- backlog/EPIC-00-project-setup.md

Goal:
Create the initial Laravel project foundation for Portal Seminar & Bimbingan Farmasi Unpad.

Stack:
- Laravel
- PostgreSQL
- Inertia + React
- Tailwind CSS
- Redis-ready queue/cache
- Pest or PHPUnit tests

Scope:
- Initialize Laravel project in this repository.
- Configure local auth scaffold.
- Configure PostgreSQL in .env.example.
- Add setup instructions to README.md.
- Add basic dashboard after login.
- Add dummy user seeder/factory.
- Add basic test that app loads and authenticated dashboard is accessible.
- Keep existing /docs, /backlog, and /prompts files.

Out of scope:
- Full role permissions.
- Master data CRUD.
- Event module.
- Attendance.
- Flyer generator.
- Logbook.
- External integrations.

Security:
- Do not commit real .env.
- Do not commit secrets.
- Use dummy data only.

Acceptance criteria:
- App installs and runs locally.
- Migrations run cleanly.
- Tests run cleanly.
- Login works with a seeded dummy user.
- README has accurate setup steps.

Before coding:
Provide a short implementation plan and list files expected to change.

After coding:
Report changed files, commands run, tests run, migration notes, and any unresolved issue.
```
