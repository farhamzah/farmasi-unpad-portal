# EPIC-05 — Guidance Logbook

## Owner agent

Codex for backend. Antigravity for student/supervisor UI.

## Recommended effort

Codex Medium for base CRUD, High for workflow authorization.

## Goal

Implement S1/S2/S3 guidance logbooks with supervisor review and Google Drive links.

## Scope

- Student creates draft logbook.
- Student submits logbook.
- Fields: date, mode, topic, summary, supervisor direction, action items, deadline.
- Document links through Google Drive URL.
- Student access confirmation checkbox.
- Supervisor comments.
- Supervisor approve or request revision.
- Logbook history.
- Export PDF basic.
- Dashboard counts for pending logbooks.

## Out of scope

- Google Drive API permission checker.
- AI summary.
- Advanced academic milestone analytics.

## Acceptance criteria

- Student can manage own draft logbooks.
- Student cannot edit approved logbook unless reopened.
- Supervisor can review only assigned supervisee's logbook.
- Other supervisors cannot access unrelated logbooks.
- Drive links are validated as URLs.
- Approval/revision writes audit log.

## Required tests

- Student create/submit tests.
- Supervisor approve/revision tests.
- Unauthorized access tests.
- Drive URL validation tests.
- Approved lock tests.
