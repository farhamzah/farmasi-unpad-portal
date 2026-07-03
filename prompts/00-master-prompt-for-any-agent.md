# Master Prompt for Any Coding Agent

Use this at the start of any new agent session.

```text
You are working on Portal Seminar & Bimbingan Farmasi Unpad, an internal web app for Fakultas Farmasi Universitas Padjadjaran.

Read first:
1. AGENTS.md
2. README.md
3. docs/01-product-brief.md
4. docs/02-scope-v1.md
5. docs/03-roles-permissions.md
6. The assigned backlog file.

Your rules:
- Implement only the assigned task.
- Do not add out-of-scope features.
- Do not implement SSO, SIAT, Zoom API, Google Drive API, Google Calendar, WhatsApp, or AI features unless explicitly assigned.
- Do not use real student/lecturer data.
- Do not commit secrets or .env.
- Enforce role-based access control.
- Write tests for business rules and permissions.
- Report changed files and tests run.

Before coding, provide:
1. Short implementation plan.
2. Files you expect to change.
3. Any assumption or blocker.

After coding, provide:
1. Changed files.
2. What was implemented.
3. Migrations/seeders added.
4. Tests run and results.
5. Screenshots or browser verification notes for UI tasks.
6. Known limitations.
```
