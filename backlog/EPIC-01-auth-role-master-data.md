# EPIC-01 — Auth, Role, and Master Data

## Owner agent

Codex primary. Antigravity secondary for admin UI polishing.

## Recommended effort

Codex High for authorization design. Codex Medium for CRUD after pattern is established.

## Goal

Implement users, roles, permissions, department/prodi/master data, and supervisor relationships.

## Scope

- Roles:
  - Super Admin Fakultas
  - Admin Departemen
  - Kepala Departemen
  - Pembimbing
  - Mahasiswa
  - Sivitas Viewer
- Department management.
- Study program management.
- Student profile management.
- Lecturer profile management.
- Supervisor assignment management.
- Department admin assignment.
- Department head assignment.
- CSV import for students, lecturers, and supervisors.
- Basic dashboards by role.

## Out of scope

- Event workflow.
- Attendance.
- Logbook.
- Integration with SSO/SIAT.

## Acceptance criteria

- Super Admin can manage all master data.
- Admin Departemen can view/manage limited department data if implemented.
- Students and lecturers have linked user profiles.
- Supervisor assignments support primary and co-supervisor roles.
- Department head can be assigned per department.
- Cross-department access is blocked.
- CSV import validates duplicates and required fields.

## Required tests

- Role access tests.
- Cross-department access tests.
- Student import validation tests.
- Lecturer import validation tests.
- Supervisor assignment tests.

## Notes

Do not use real Unpad data in seeders. Use dummy names and emails only.
