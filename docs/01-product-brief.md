# 01 — Product Brief

## Product name

Portal Seminar & Bimbingan Farmasi Unpad.

## Institution scope

Fakultas Farmasi Universitas Padjadjaran only.

## Core problem

Current seminar, event, attendance, flyer creation, and supervision logbook processes are still manual or scattered across forms, files, spreadsheets, and informal communication channels.

## Product goal

Create one internal web portal for department seminars and student supervision workflows.

## Primary outcomes

1. Department admins can create weekly and scheduled events.
2. Students can register for seminars.
3. Supervisors and department heads can approve registrations.
4. Faculty-template flyers can be generated automatically.
5. Authenticated civitas users can view event calendars and event details.
6. Attendance can be validated through QR, location, IP, and Zoom duration.
7. S1/S2/S3 students can maintain guidance logbooks.
8. Research documents and presentations are stored as Google Drive links.

## Primary users

- Super Admin Fakultas
- Admin Departemen
- Kepala Departemen
- Pembimbing
- Mahasiswa
- Sivitas Viewer

## V1 product position

V1 is a standalone internal web app. It must be integration-ready but not dependent on university-wide systems.

## V1 integration stance

Use local accounts and imported master data in V1. Prepare clean identifiers for future integration with PAuS/SSO, SIAT, Zoom API, and Google Drive API.

## Key product constraints

- Event visibility is limited to authenticated civitas users.
- Link Zoom is shown only after login.
- Document files are not uploaded to the app; Google Drive links are stored instead.
- Attendance needs stronger validation than a basic form.
- Faculty owns the data and the highest configuration role.

## Premium quality bar

The app must feel like an official academic system:

- Clean responsive UI.
- Clear workflow statuses.
- Role-specific dashboard.
- Audit trail for important actions.
- Strong authorization boundaries.
- Usable on mobile for attendance.
- Simple enough for department admins to use weekly.
