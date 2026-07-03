# EPIC-04 — Attendance

## Owner agent

Codex primary for logic. Antigravity primary for mobile/browser verification.

## Recommended effort

Codex High or Extra High for QR/location/IP/Zoom duration rules. Antigravity Gemini Pro for UI flow.

## Goal

Implement reliable attendance validation for offline, online, and hybrid events.

## Scope

### Onsite attendance

- Attendance session creation.
- Dynamic QR token.
- QR rotation.
- Check-in.
- Check-out.
- Time window validation.
- GPS/location validation.
- IP validation.
- Status calculation.
- Manual review.
- Manual override with reason.

### Zoom attendance

- Upload Zoom participant report.
- Parse CSV/XLSX.
- Match participants to users.
- Sum duration across multiple joins.
- Validate minimum duration threshold.
- Manual match unmatched rows.

### Reporting

- Attendance list.
- Export Excel/PDF.
- Finalize/lock attendance.

## Out of scope

- Zoom API direct integration.
- Face recognition.
- Biometric attendance.

## Acceptance criteria

- Attendance cannot be submitted outside active session window.
- QR token expires/rotates.
- Location/IP validation affects status.
- Manual override requires reason and audit log.
- Zoom report import calculates duration correctly.
- Unmatched Zoom participants are visible in review list.
- Finalized attendance cannot be changed except by Super Admin or defined override policy.

## Required tests

- QR validity tests.
- Time window tests.
- IP range tests.
- Location validation tests.
- Zoom duration tests.
- Manual override audit tests.
- Finalization lock tests.
