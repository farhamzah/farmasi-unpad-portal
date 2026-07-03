# Prompt — Codex PR Review

Recommended model/effort: Codex High; Extra High/xhigh for security-sensitive PRs.

```text
Task: Review this pull request for Portal Seminar & Bimbingan Farmasi Unpad.

Read:
- AGENTS.md
- docs/02-scope-v1.md
- docs/03-roles-permissions.md
- docs/08-testing-policy.md
- The relevant backlog file for this PR.

Review focus:
1. Scope: Does the PR implement only the assigned task?
2. Security: Are role checks enforced?
3. Data privacy: Is there any real data, secret, or unsafe exposure?
4. Workflow: Are status transitions correct?
5. Tests: Are important business rules covered?
6. Maintainability: Is code organized and readable?
7. Regression risk: Could this break existing flows?

Must check:
- Cross-department access.
- Guest access.
- Student accessing another student's data.
- Supervisor accessing unrelated student data.
- Admin Departemen accessing other department data.
- Audit logging for sensitive actions.

Output format:
- Summary.
- Blocking issues.
- Non-blocking suggestions.
- Missing tests.
- Security concerns.
- Recommended decision: approve / request changes.
```
