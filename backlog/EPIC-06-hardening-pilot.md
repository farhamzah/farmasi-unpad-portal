# EPIC-06 — Hardening and Pilot

## Owner agent

Codex for technical hardening. Antigravity for UAT walkthrough. ChatGPT and Product Owner for review.

## Recommended effort

Codex Extra High for final security/permission review. Antigravity Gemini Pro for browser walkthrough.

## Goal

Prepare the system for pilot in one department.

## Scope

- Role and permission audit.
- Security review.
- Data validation review.
- Backup/restore checklist.
- UAT scenarios.
- Fix pilot blockers.
- Documentation for admin, student, supervisor, and department head.
- Staging deployment checklist.

## Acceptance criteria

- All critical tests pass.
- No known cross-role data leakage.
- No secrets in repo.
- UAT flow works for one full seminar.
- UAT flow works for one full logbook approval.
- Staging environment can be restored from backup.

## Required verification

- Login as every role.
- Complete weekly seminar flow.
- Complete attendance flow.
- Complete Zoom report import.
- Complete logbook flow.
- Attempt unauthorized cross-department access.
- Review audit log.
