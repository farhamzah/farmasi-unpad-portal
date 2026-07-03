# 07 — UI Map

## UI principles

- Mobile-first for attendance and quick event access.
- Dashboard-first for each role.
- Clear status badges.
- Timeline for approval workflows.
- Avoid long unstructured forms.
- Use faculty branding and formal academic tone.

## Shared pages

- Login
- Forgot password
- Dashboard redirect by role
- Event calendar
- Event detail
- Profile
- Notifications

## Super Admin Fakultas pages

- Faculty dashboard
- Department management
- Study program management
- User management
- Student import
- Lecturer import
- Supervisor assignment import
- Role assignment
- Flyer template management
- Attendance policy settings
- Audit log

## Admin Departemen pages

- Department dashboard
- Event list
- Create/edit event
- Registration list
- Event scheduling
- Flyer preview/generate
- Attendance session management
- Upload Zoom report
- Attendance review/finalization
- Export event reports

## Kepala Departemen pages

- Department head dashboard
- Approval inbox
- Event calendar for department
- Registration detail for approval
- Event summary

## Pembimbing pages

- Supervisor dashboard
- Supervisee list
- Registration approval inbox
- Registration detail
- Logbook review inbox
- Logbook detail
- Student document links

## Mahasiswa pages

- Student dashboard
- Available events
- Event detail
- Seminar registration form
- Registration status timeline
- My attendance recap
- Guidance logbook list
- Create/edit guidance logbook
- Logbook detail
- My document links

## Key UX flows

### Student registration flow

1. Open event detail.
2. Click register.
3. Fill title, paper link, abstract, supervisor, Drive links.
4. Confirm Drive access checklist.
5. Submit.
6. See status timeline.

### Approval flow

1. Open approval inbox.
2. Review details and Drive links.
3. Approve or request revision.
4. Add comment.
5. System sends notification.

### Attendance flow

1. Open active event.
2. Click attendance.
3. Scan QR or click check-in if QR was scanned externally.
4. Browser requests location if required.
5. System shows validation result.
6. Participant checks out if required.

## UI tasks should include

- Desktop verification.
- Mobile verification.
- Empty state.
- Loading state if applicable.
- Validation state.
- Unauthorized state.
