# EPIC-00 — Project Setup

## Owner agent

Codex.

## Recommended effort

Codex High for first setup, Medium for follow-up fixes.

## Goal

Create the initial Laravel project foundation with database, auth scaffold, test runner, code quality baseline, and project documentation wired into the repo.

## Scope

- Initialize Laravel project.
- Configure PostgreSQL.
- Configure Inertia + React + Tailwind.
- Add local auth scaffold.
- Add `.env.example`.
- Add Docker or local setup instructions.
- Add basic CI/test command if applicable.
- Add base layout and dashboard placeholder.
- Add role constants or role package setup placeholder.
- Add seeders/factories for dummy users.

## Out of scope

- Full role permission implementation.
- Event management.
- Registration.
- Flyer generation.
- Attendance.
- Logbook.
- External integrations.

## Acceptance criteria

- App can run locally.
- Database migration can run cleanly.
- Tests can run.
- Dummy users can be seeded.
- Login works for a dummy user.
- README setup instructions are correct.
- No secrets are committed.

## Required tests

- Basic application test.
- Login page loads.
- Dummy authenticated user can access dashboard.

## Report format

After completion, report:

- Setup commands used.
- Changed files.
- Migrations created.
- Tests run and result.
- Any environment assumption.
