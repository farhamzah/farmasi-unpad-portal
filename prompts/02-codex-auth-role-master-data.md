# Prompt — Codex Auth, Role, and Master Data

Recommended model/effort: Codex High for first implementation.

```text
Task: Implement EPIC-01 Auth, Role, and Master Data.

Read first:
- AGENTS.md
- docs/02-scope-v1.md
- docs/03-roles-permissions.md
- docs/06-data-model-v1.md
- backlog/EPIC-01-auth-role-master-data.md

Goal:
Implement role-based access control and master data foundations.

Scope:
- Roles: Super Admin Fakultas, Admin Departemen, Kepala Departemen, Pembimbing, Mahasiswa, Sivitas Viewer.
- Department model and CRUD for Super Admin.
- Study program model and CRUD for Super Admin.
- Student profile model.
- Lecturer profile model.
- Supervisor assignment model with primary/co-supervisor.
- Department admin assignment.
- Department head assignment.
- Dummy seeders for roles and sample users.
- Authorization policies and tests.

Out of scope:
- Event management.
- Registration workflow.
- Logbook.
- Attendance.
- External integrations.

Acceptance criteria:
- Super Admin can manage master data.
- Admin Departemen cannot manage faculty-wide master data unless explicitly allowed.
- Department-scoped access is enforced.
- Supervisor assignment supports primary and co-supervisor.
- Tests cover allowed and forbidden access.

Implementation notes:
- Use policies/gates or a proven role-permission package.
- Keep controllers thin.
- Put business rules in services/actions if needed.

After coding:
Run tests and report changed files, migrations, seeders, and unresolved issues.
```
