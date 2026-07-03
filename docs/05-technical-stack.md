# 05 — Technical Stack

## Recommended stack for V1

Use a Laravel-based monolith with a modern frontend layer.

| Layer | Recommendation |
|---|---|
| Application framework | Laravel |
| Database | PostgreSQL |
| Frontend | Inertia + React |
| Styling | Tailwind CSS |
| Queue/cache | Redis |
| Auth | Local auth for V1 |
| Import/export | CSV/XLSX libraries |
| PDF/PNG generation | HTML/SVG template rendering |
| Backend tests | Pest or PHPUnit |
| Browser tests | Playwright |
| Deployment | Docker-based VPS/cloud deployment |

## Why this stack

This product is workflow-heavy: roles, approvals, forms, imports, exports, dashboards, and audit logs. A monolith is faster to build, easier to test, and easier to operate for V1.

## Integration-ready interfaces

Create interface boundaries for future integrations even if V1 uses local/manual implementation.

Suggested interfaces:

- `AuthIdentityProvider` for future PAuS/SSO.
- `ZoomAttendanceProvider` for future Zoom API.
- `DrivePermissionChecker` for future Google Drive API.
- `CalendarPublisher` for future Google Calendar.

V1 implementations:

- `LocalAuthIdentityProvider`.
- `UploadedZoomReportAttendanceProvider`.
- `NoopDrivePermissionChecker` with URL validation only.
- `NoopCalendarPublisher`.

## Environment separation

Use at least:

- local
- staging
- production

Production must use:

- HTTPS.
- Database backups.
- No debug mode.
- Restricted admin access.
- Logs without sensitive payloads.

## Suggested module boundaries

- Auth
- User & Role Management
- Master Data
- Event Management
- Registration & Approval
- Flyer Generator
- Attendance
- Logbook
- Notification
- Reporting & Export
- Audit
