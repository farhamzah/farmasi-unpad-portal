# Prompt — Gemini/Antigravity E2E Review

Recommended model/level: Antigravity with Gemini Pro.

```text
Task: Run an end-to-end browser review of the implemented flow.

Read:
- AGENTS.md
- docs/04-workflows.md
- docs/07-ui-map.md
- docs/08-testing-policy.md
- The relevant backlog file.

Goal:
Verify the implemented flow in a browser and report usability or functional issues.

Flow to test:
1. Login as Super Admin Fakultas.
2. Verify dashboard and master data access.
3. Login as Admin Departemen.
4. Create event or access event page depending on current epic.
5. Login as Mahasiswa.
6. Complete student-facing flow depending on current epic.
7. Login as Pembimbing.
8. Complete approval/review flow depending on current epic.
9. Login as Kepala Departemen.
10. Complete final approval flow depending on current epic.
11. Try unauthorized access where relevant.

Verification requirements:
- Desktop screenshot.
- Mobile screenshot.
- Validation error check.
- Success path check.
- Unauthorized path check.

Output format:
- What was tested.
- Screenshots/artifacts.
- Passed checks.
- Failed checks.
- UX issues.
- Blocking bugs.
- Suggested fixes.
```
