# 06 — Data Model V1

This is a conceptual schema. Coding agents may refine names according to framework conventions, but must preserve the business meaning.

## Core tables

### users

- id
- name
- email
- password
- status
- last_login_at
- created_at
- updated_at

### roles / permissions

Use a proven role-permission package or native policy approach.

Roles:

- super_admin_fakultas
- admin_departemen
- kepala_departemen
- pembimbing
- mahasiswa
- sivitas_viewer

### departments

- id
- name
- code
- status

### study_programs

- id
- name
- level: s1, s2, s3
- status

### student_profiles

- id
- user_id
- npm
- study_program_id
- department_id
- cohort_year
- status

### lecturer_profiles

- id
- user_id
- nidn_or_nip
- department_id
- status

### supervisor_assignments

- id
- student_profile_id
- lecturer_profile_id
- role: primary, co_supervisor
- status

### department_admin_assignments

- id
- user_id
- department_id
- status

### department_head_assignments

- id
- lecturer_profile_id
- department_id
- start_date
- end_date
- status

## Event tables

### events

- id
- department_id
- title
- event_type: weekly, scheduled
- category: paper_seminar, department_seminar, student_seminar, special_event
- mode: offline, online, hybrid
- location_name
- location_latitude
- location_longitude
- allowed_radius_meters
- allowed_ip_ranges
- zoom_link
- starts_at
- ends_at
- registration_opens_at
- registration_closes_at
- presenter_quota
- participant_quota
- status
- created_by
- published_at
- completed_at

### event_registrations

- id
- event_id
- student_profile_id
- title
- presentation_type
- journal_url
- doi
- abstract
- document_drive_url
- presentation_drive_url
- status
- submitted_at
- scheduled_order

### approvals

- id
- approvable_type
- approvable_id
- actor_user_id
- actor_role
- decision: approved, revision_requested, rejected
- comment
- decided_at

## Flyer tables

### flyer_templates

- id
- name
- template_type
- source_format: html, svg
- source_content
- is_active
- created_by

### flyers

- id
- event_id
- flyer_template_id
- output_png_path
- output_pdf_path
- generated_by
- generated_at
- version

## Attendance tables

### attendance_sessions

- id
- event_id
- method: onsite, zoom, hybrid
- opens_at
- closes_at
- qr_rotation_seconds
- require_location
- require_ip
- require_check_out
- zoom_duration_threshold_percent
- status: draft, open, closed, finalized

### attendance_records

- id
- attendance_session_id
- user_id
- check_in_at
- check_out_at
- ip_address
- latitude
- longitude
- location_valid
- ip_valid
- qr_valid
- zoom_duration_minutes
- status
- review_reason
- manual_override_by
- manual_override_reason
- finalized_at

### zoom_report_imports

- id
- event_id
- uploaded_by
- original_filename
- stored_path
- imported_at
- status
- summary_json

### zoom_report_rows

- id
- zoom_report_import_id
- raw_name
- raw_email
- join_time
- leave_time
- duration_minutes
- matched_user_id
- match_status

## Logbook tables

### guidance_logs

- id
- student_profile_id
- supervisor_id
- meeting_date
- mode: offline, online, hybrid
- topic
- summary
- supervisor_direction
- action_items
- deadline
- status
- submitted_at
- approved_at

### document_links

- id
- linkable_type
- linkable_id
- title
- document_type
- drive_url
- version_label
- access_confirmed_by_student
- created_by

## System tables

### notifications

- id
- user_id
- type
- title
- body
- data_json
- read_at

### audit_logs

- id
- actor_user_id
- action
- auditable_type
- auditable_id
- old_values_json
- new_values_json
- ip_address
- user_agent
- created_at

## Important constraints

- Use foreign keys where possible.
- Use indexes for department_id, user_id, status, starts_at, and event_id.
- Store document files outside the app in V1; save Drive URLs only.
- Store Zoom report upload for audit only if required by implementation; otherwise store parsed data and import summary.
