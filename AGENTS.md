# AGENTS.md

This file is the primary instruction manual for AI coding agents working on this repository.

## Project name

Portal Seminar & Bimbingan Farmasi Unpad.

## Product context

Build an internal web application for Fakultas Farmasi Universitas Padjadjaran. The application manages:

- Department-level seminars and events.
- Student seminar registration.
- Supervisor and department head approval.
- Faculty-template flyer generation.
- Attendance with QR, location, IP, and Zoom duration validation.
- S1/S2/S3 guidance logbooks.
- Google Drive document links.

## Your role as coding agent

You are an implementation agent. You must not make product decisions beyond the current task.

Before coding:

1. Read this file.
2. Read relevant `/docs` files.
3. Read the assigned backlog file.
4. Produce a short implementation plan.
5. Mention expected files to change.

After coding:

1. Run tests relevant to the task.
2. Report changed files.
3. Explain implementation decisions.
4. Mention migrations, seeders, or setup steps.
5. Mention unresolved issues.
6. For UI tasks, provide browser verification notes and screenshots if the tool supports them.

## Implementation stack

Unless explicitly changed by Product Owner:

- Laravel.
- PostgreSQL.
- Inertia + React.
- Tailwind CSS.
- Redis for queues/cache.
- Pest or PHPUnit for tests.
- Playwright for browser/E2E tests.

Do not introduce a different framework without explicit approval.

## Architecture rules

- Keep business logic in service/action classes where appropriate.
- Keep controllers thin.
- Use Form Request validation for Laravel request validation.
- Use policies/gates for role and ownership checks.
- Use database migrations for schema changes.
- Use seeders/factories for dummy data.
- Use enum-like constants for workflow statuses.
- Add audit logs for approval, attendance override, role changes, and event publication.

## V1 integration boundaries

Do not implement these integrations in V1 unless a task explicitly requires it:

- PAuS/SSO Unpad.
- SIAT.
- Zoom API.
- Google Drive API permission checker.
- Google Calendar API.
- WhatsApp notification.

V1 uses:

- Local application login.
- CSV/Excel import for master data.
- Manual Zoom report upload.
- Google Drive links only.

## Security rules

- Never commit secrets, API keys, tokens, real credentials, or real personal data.
- Never commit `.env`; only update `.env.example`.
- Do not store document files in V1; store Google Drive links only.
- Validate URLs before saving Google Drive links.
- Enforce role-based access control on every protected route/action.
- Students may only access their own registrations, attendance, logbooks, and document links unless an event page is explicitly visible to all authenticated civitas users.
- Supervisors may access only their supervisees' data.
- Admin Departemen may access only their department data.
- Kepala Departemen may approve only their department data.
- Super Admin Fakultas may access all departments.
- Every manual attendance override requires an explicit reason and audit log.
- Link Zoom must be visible only after login.

## Data rules

Use dummy data only. Sample CSV files are in `/samples`.

Core entities:

- User
- Department
- StudyProgram
- StudentProfile
- LecturerProfile
- SupervisorAssignment
- Event
- EventRegistration
- Approval
- FlyerTemplate
- Flyer
- AttendanceSession
- AttendanceRecord
- ZoomReportImport
- GuidanceLog
- DocumentLink
- Notification
- AuditLog

## Workflow status rules

Event statuses:

- draft
- open_registration
- under_review
- approved
- published
- completed
- cancelled

Registration statuses:

- draft
- submitted
- under_supervisor_review
- revision_requested
- supervisor_approved
- under_department_head_review
- department_head_approved
- scheduled
- published
- completed
- cancelled

Guidance log statuses:

- draft
- submitted
- revision_requested
- approved

Attendance statuses:

- valid
- need_review
- invalid
- manual_valid
- late
- incomplete

## Testing rules

Every task must include tests when it changes business logic.

Minimum tests for workflow features:

- Happy path.
- Validation failure.
- Unauthorized role access.
- Cross-department access prevention.
- Status transition rules.

Minimum tests for attendance features:

- QR token validity.
- Time window validation.
- Location/IP validation behavior.
- Zoom duration threshold.
- Manual override audit log.

## UI rules

- Mobile-first responsive design.
- Use clear status badges.
- Use timeline-style approval status where useful.
- Avoid large, confusing forms; group fields into sections.
- Link Zoom is hidden unless authenticated.
- Google Drive links must show a warning/checklist that access must be granted to supervisors/admins.

## Prohibited behavior

Do not:

- Add unrelated features.
- Change stack without approval.
- Remove tests to make CI pass.
- Bypass authorization checks.
- Store real personal data in seeders.
- Store uploaded research documents in the app.
- Make Zoom or Drive integration calls in V1.
- Leave TODOs in security-sensitive code without reporting them.

## Definition of done

A task is done only when:

- It matches the assigned backlog scope.
- Tests pass.
- Role permissions are enforced.
- New migrations are documented.
- UI is responsive if UI was touched.
- Audit logging is included for sensitive actions.
- The agent reports changed files and known limitations.

