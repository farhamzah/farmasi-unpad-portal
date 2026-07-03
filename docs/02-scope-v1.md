# 02 — Scope V1

## In scope

### Authentication and users

- Local login.
- User management.
- Role-based access control.
- Import users from CSV/Excel.
- Mapping users to student or lecturer profiles.

### Master data

- Departments.
- Study programs.
- Student levels: S1, S2, S3.
- Students.
- Lecturers.
- Supervisor assignments.
- Department admins.
- Department heads.

### Events

- Weekly department events.
- Scheduled department events.
- Online, offline, and hybrid modes.
- Event calendar for authenticated users.
- Event detail page.
- Zoom link shown only to authenticated users.

### Seminar registration

- Student registration for event/seminar slots.
- Presentation title.
- Journal/DOI/article link for paper seminar.
- Abstract/summary.
- Supervisor selection.
- Google Drive document link.
- Google Drive presentation link.
- Status timeline.

### Approval

- Supervisor review.
- Department head final review.
- Approve, reject, or request revision.
- Configurable approval policy in later refinement.
- Audit trail for approval actions.

### Flyer generation

- Faculty-template flyer generator.
- Preview before publish.
- Export PNG/PDF.
- Store generated flyer for event archive.

### Attendance

- Dynamic QR attendance.
- Check-in/check-out.
- Event time window validation.
- Location validation.
- IP validation.
- Manual override with reason.
- Upload Zoom report CSV/XLSX.
- Match Zoom participants to users.
- Calculate Zoom duration.
- Attendance export.

### Logbook

- Guidance logbook for S1/S2/S3.
- Topic, summary, action items, deadline.
- Google Drive links.
- Supervisor comments.
- Supervisor approval/revision.
- Logbook export PDF basic.

### Notifications

- In-app notifications.
- Email notifications.
- Approval/revision/event reminder triggers.

### Reporting basic

- Event list export.
- Attendance list export.
- Student attendance recap.
- Guidance logbook export.

## Out of scope for V1

- PAuS/SSO integration.
- SIAT integration.
- Zoom API auto meeting creation or auto attendance pull.
- Google Drive API permission checker.
- Google Calendar integration.
- Accreditation dashboard.
- Advanced analytics.
- Native mobile app.
- AI-generated supervision summaries.
- WhatsApp notification.
- Certificate generation, unless added as V1.5.

## V1 success criteria

V1 is successful if one pilot department can run weekly seminar workflow end-to-end:

1. Admin creates event.
2. Student registers.
3. Supervisor approves.
4. Department head approves.
5. Flyer is generated.
6. Event is published.
7. Participants attend and are validated.
8. Attendance is exported.
9. Student logbook can be submitted and approved.
