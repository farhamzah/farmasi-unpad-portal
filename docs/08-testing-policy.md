# 08 — Testing Policy

## Testing philosophy

The app is an academic workflow system. Tests must protect business rules, role boundaries, workflow transitions, and attendance validity.

## Required test categories

### Unit tests

Use for:

- Status transition services.
- Attendance duration calculation.
- Zoom report parsing.
- QR token validation.
- Drive URL validation.

### Feature tests

Use for:

- API/controller actions.
- Form submissions.
- Authorization behavior.
- Workflow approvals.
- Import/export actions.

### Browser/E2E tests

Use for:

- Login.
- Student registration.
- Supervisor approval.
- Department head approval.
- Event publication.
- Attendance check-in.
- Logbook submission and approval.

## Minimum test scenarios per module

### Auth/role

- User can log in.
- Disabled user cannot log in.
- Role can access allowed dashboard.
- Role cannot access another role's protected area.

### Master data

- Super Admin can create department.
- Admin Departemen cannot create department.
- CSV import rejects duplicate NPM/email.
- Supervisor assignment creates correct relation.

### Event

- Admin Departemen can create event for own department.
- Admin Departemen cannot create event for another department.
- Event cannot be published before approval.
- Authenticated user can view published event.
- Guest cannot view event detail.

### Registration

- Student can register to open event.
- Student cannot register after deadline.
- Supervisor can approve own supervisee's registration.
- Other supervisor cannot approve unrelated registration.
- Department head can approve own department only.

### Flyer

- Admin can generate flyer after event has required data.
- Flyer generation fails with useful error when template missing.
- Regeneration increments version.

### Attendance

- QR token expires or rotates correctly.
- Check-in outside event time is rejected.
- Location validation marks record as valid/need_review/invalid according to rules.
- IP validation works with allowed ranges.
- Zoom report duration threshold works.
- Manual override requires reason and writes audit log.

### Logbook

- Student can create draft.
- Student can submit logbook to assigned supervisor.
- Supervisor can approve assigned supervisee's logbook.
- Other supervisor cannot approve unrelated logbook.
- Approved logbook cannot be edited by student unless reopened.

## CI expectations

At minimum, CI should run:

- Lint/static checks if configured.
- Backend test suite.
- Basic build command.

## Manual UAT checklist

- Run pilot using dummy users for all roles.
- Complete weekly seminar flow end-to-end.
- Complete scheduled event flow.
- Complete onsite attendance.
- Complete Zoom report import.
- Complete guidance logbook approval.
