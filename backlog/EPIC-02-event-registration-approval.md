# EPIC-02 — Event, Registration, and Approval

## Owner agent

Codex for backend/workflow. Antigravity for event calendar and forms.

## Recommended effort

Codex High for workflow and authorization. Antigravity Gemini Pro for UI/browser flow.

## Goal

Implement event creation, student seminar registration, supervisor approval, department head approval, and event publication.

## Scope

- Create weekly event.
- Create scheduled event.
- Event mode: offline, online, hybrid.
- Event status workflow.
- Student registration form.
- Google Drive link fields.
- Supervisor review.
- Department head final review.
- Revision request.
- Event calendar for authenticated users.
- Event detail page.
- Zoom link visible only after login.
- Approval timeline.
- Notifications for approval/revision.

## Out of scope

- Flyer generation.
- Attendance validation.
- Logbook.
- Zoom API.
- Google Drive API.

## Acceptance criteria

- Admin Departemen can create events only for own department.
- Student can register only when registration is open.
- Student cannot register after deadline.
- Supervisor can approve only assigned supervisee's registration.
- Department head can approve only own department.
- Event cannot be published before required approval.
- Event detail is not visible to guests.
- Authenticated civitas can see published events.

## Required tests

- Event CRUD permission tests.
- Registration validation tests.
- Approval workflow tests.
- Publish guard tests.
- Guest access denial tests.
