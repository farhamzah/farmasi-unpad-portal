# 04 — Core Workflows

## Workflow A — Weekly department seminar

1. Admin Departemen creates weekly event.
2. Admin opens registration slots.
3. Mahasiswa submits registration.
4. Pembimbing reviews registration.
5. Pembimbing approves or requests revision.
6. Kepala Departemen gives final approval.
7. Admin schedules presenter order.
8. Admin generates flyer.
9. Admin publishes event.
10. Authenticated civitas users can view event.
11. Participants attend and validate attendance.
12. Admin finalizes attendance.
13. Event is archived.

## Workflow B — Scheduled department event

1. Admin Departemen creates scheduled event.
2. Admin fills time, mode, location, and Zoom link if needed.
3. Kepala Departemen approves event.
4. Admin generates flyer.
5. Admin publishes event.
6. Attendance is handled based on event mode.
7. Event is completed and archived.

## Workflow C — Student seminar registration

1. Student opens event detail.
2. Student clicks register.
3. Student fills title, paper/journal link, abstract, supervisor, and Drive links.
4. Student submits registration.
5. Supervisor receives notification.
6. Supervisor approves or requests revision.
7. Department head receives notification after supervisor approval.
8. Department head approves or requests revision.
9. Admin schedules the student.
10. Student can monitor the approval timeline.

## Workflow D — Onsite attendance

1. Admin opens attendance session.
2. System generates rotating QR token.
3. Participant scans QR while logged in.
4. System validates event time window.
5. System validates GPS radius if enabled.
6. System validates IP if enabled.
7. Participant checks in.
8. Participant checks out.
9. System calculates status.
10. Admin reviews problematic records.
11. Admin finalizes attendance.

## Workflow E — Online Zoom attendance

1. Event ends.
2. Admin uploads Zoom participant report.
3. System parses name, email, join/leave, and duration.
4. System matches report rows to users.
5. System sums duration if participant joined multiple times.
6. System compares duration to threshold.
7. Unmatched rows go to manual review.
8. Admin finalizes attendance.

## Workflow F — Guidance logbook

1. Student creates logbook entry.
2. Student fills date, mode, topic, summary, action items, deadline, and Drive links.
3. Student submits logbook.
4. Supervisor reviews.
5. Supervisor approves or requests revision.
6. Student revises if needed.
7. Approved logbook becomes official record.

## Workflow guardrails

- Do not allow publish before required approval is complete.
- Do not allow attendance finalization before event starts.
- Do not allow student to edit approved registration unless workflow reopens it.
- Do not allow student to edit approved logbook unless supervisor returns it for revision.
- Every status transition must be explicit and auditable.
