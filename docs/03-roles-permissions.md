# 03 — Roles and Permissions

## Roles

1. Super Admin Fakultas
2. Admin Departemen
3. Kepala Departemen
4. Pembimbing
5. Mahasiswa
6. Sivitas Viewer

A user may have multiple roles, for example a lecturer can be both Pembimbing and Kepala Departemen.

## Permission principles

- Super Admin Fakultas can access all departments.
- Admin Departemen can manage only their assigned department.
- Kepala Departemen can approve only their department.
- Pembimbing can access only assigned supervisees.
- Mahasiswa can access only their own registration, attendance, and logbook data.
- Sivitas Viewer can see published events but not restricted student documents unless allowed by relationship/role.

## Permission matrix

| Feature | Super Admin Fakultas | Admin Departemen | Kepala Departemen | Pembimbing | Mahasiswa | Sivitas Viewer |
|---|---|---|---|---|---|---|
| Manage departments | Yes | No | No | No | No | No |
| Manage users | Yes | Limited department users | No | No | No | No |
| Import master data | Yes | Optional limited | No | No | No | No |
| Create event | Yes | Own department | No | No | No | No |
| Edit event | Yes | Own department | Limited after approval | No | No | No |
| Publish event | Yes | Own department after approval | No | No | No | No |
| Approve event/registration | Optional | No | Own department | Own supervisees | No | No |
| Register seminar | No | No | No | No | Yes | No |
| View event calendar | Yes | Yes | Yes | Yes | Yes | Yes |
| View Zoom link | Yes | Yes | Yes | Yes | Yes | Yes, if authenticated |
| Manage attendance | Yes | Own department | View own department | No | Own attendance only | Own attendance only |
| Manual attendance override | Yes | Own department | Optional view | No | No | No |
| Create logbook | No | No | No | No | Yes | No |
| Review logbook | No | No | View summary | Assigned supervisees | No | No |
| Manage flyer template | Yes | No | No | No | No | No |
| Generate flyer | Yes | Own department | No | No | No | No |
| View audit log | Yes | Own department limited | Own department limited | Own actions | Own actions | No |

## Authorization tests required

For each protected feature, test at least:

1. Allowed role can perform action.
2. Disallowed role cannot perform action.
3. Same role from another department cannot perform action.
4. User cannot access data by guessing another ID.

## Sensitive actions requiring audit log

- Role changes.
- Master data import.
- Event publish/unpublish/cancel.
- Registration approval/revision/rejection.
- Attendance manual override.
- Logbook approval/revision.
- Flyer regenerate after publication.
