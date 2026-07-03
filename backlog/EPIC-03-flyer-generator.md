# EPIC-03 — Flyer Generator

## Owner agent

Codex for backend/template rendering. Antigravity for preview UI.

## Recommended effort

Codex High for rendering/export and versioning. Antigravity Gemini Pro for visual verification.

## Goal

Generate event flyers from faculty templates using event and registration data.

## Scope

- Flyer template management by Super Admin Fakultas.
- Template fields/mapping.
- Generate flyer from event data.
- Preview flyer before publish.
- Export PNG.
- Export PDF.
- Store generated flyer archive.
- Regenerate flyer after event changes.
- Increment flyer version.

## Out of scope

- Canva integration.
- Free-form graphic design tool.
- Public internet flyer page.

## Acceptance criteria

- Only Super Admin can manage templates.
- Admin Departemen can generate flyer for own department event.
- Flyer includes required faculty template fields.
- Flyer can be previewed before event publication.
- Regeneration creates a new version or preserves previous output.
- Flyer does not expose Zoom link unless product owner explicitly changes this policy.

## Required tests

- Template permission tests.
- Generate flyer happy path.
- Missing required field error.
- Regeneration versioning test.
