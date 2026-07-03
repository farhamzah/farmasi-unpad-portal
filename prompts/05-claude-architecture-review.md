# Prompt — Claude Architecture Review

Recommended model: Claude Sonnet for normal review; Claude Opus for difficult cross-module/security review.

```text
You are reviewing the architecture of Portal Seminar & Bimbingan Farmasi Unpad.

Context:
This is an internal faculty web app for department events, seminar registration, approvals, flyer generation, attendance validation, and S1/S2/S3 guidance logbooks.

Read these files:
- AGENTS.md
- docs/01-product-brief.md
- docs/02-scope-v1.md
- docs/03-roles-permissions.md
- docs/04-workflows.md
- docs/05-technical-stack.md
- docs/06-data-model-v1.md
- docs/08-testing-policy.md

Review focus:
1. Are the modules separated correctly?
2. Are there missing entities or relationships?
3. Are the role boundaries clear enough?
4. Are there risky authorization gaps?
5. Are workflow statuses complete and not overcomplicated?
6. Is the V1 scope realistic?
7. What should be simplified before coding?
8. What should be deferred to V1.5/V2?

Output format:
- Executive summary.
- Critical risks.
- Recommended schema changes.
- Recommended workflow changes.
- Tests that must be added.
- Questions for Product Owner.
```
