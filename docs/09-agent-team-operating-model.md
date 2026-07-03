# 09 — Agent Team Operating Model

## Human and AI roles

### Product Owner

The user is Product Owner and final decision maker.

Responsibilities:

- Confirm academic rules.
- Confirm department structure.
- Confirm approval rules.
- Confirm attendance policy.
- Approve scope changes.
- Approve final UAT.

### ChatGPT project architect

ChatGPT is product architect, technical planner, prompt writer, and reviewer.

Responsibilities:

- Convert business needs into specs.
- Create backlog and acceptance criteria.
- Write prompts for coding agents.
- Review code output, diffs, screenshots, and test results.
- Keep V1 scope controlled.

### Codex

Codex is the primary implementation agent for repository-based coding.

Best for:

- Project setup.
- Backend logic.
- Database migrations.
- Authorization policies.
- Tests.
- Parser/import/export.
- PR review.
- Security and permission checks.

Recommended effort:

- Medium: daily implementation, CRUD, small fixes.
- High: database schema, authorization, approval workflows, attendance logic.
- Extra High/xhigh: final architecture/security review, large refactor, difficult debugging.

### Google Antigravity

Antigravity is UI/browser/E2E implementation and verification agent.

Best for:

- Running app locally.
- UI pages.
- Responsive checks.
- Browser verification.
- Screenshot/walkthrough artifacts.
- End-to-end manual checks.

Recommended level:

- Gemini Pro for UI implementation and browser-based verification.
- Medium/lower level for simple copy, small UI adjustments, and repetitive checks.

### Claude

Claude is optional independent reviewer or secondary coding assistant.

Best for:

- Architecture review.
- Requirement consistency review.
- Long-form documentation review.
- Complex code review.

Recommended model:

- Sonnet for normal code review and implementation suggestions.
- Opus for difficult architecture, security, or cross-module reasoning.

### Gemini outside Antigravity

Gemini is optional for long-context review, docs review, or UI/e2e reasoning.

Recommended model:

- Gemini Pro for long-context codebase and documentation review.
- Medium/lower level for quick summaries and copy.

## Operating rule

Only one primary agent should modify a branch at a time.

Do not let multiple agents edit the same branch simultaneously.

Recommended flow:

1. ChatGPT writes task prompt.
2. Codex or Antigravity executes in a feature branch.
3. Agent reports changed files, tests, and screenshots if applicable.
4. ChatGPT reviews result.
5. Product Owner approves or requests revision.
6. Merge only after tests and review.

## Agent assignment by module

| Module | Primary agent | Secondary reviewer |
|---|---|---|
| Project setup | Codex High | ChatGPT |
| Auth/role | Codex High | Claude Sonnet or ChatGPT |
| Master data | Codex Medium | ChatGPT |
| Event backend | Codex High | ChatGPT |
| Event UI | Antigravity Gemini Pro | ChatGPT |
| Approval workflow | Codex High | Claude Opus if difficult |
| Flyer backend | Codex High | ChatGPT |
| Flyer UI preview | Antigravity Gemini Pro | ChatGPT |
| Attendance logic | Codex High/Extra High | Claude Opus or ChatGPT |
| Attendance UI/mobile | Antigravity Gemini Pro | ChatGPT |
| Zoom report parser | Codex High | ChatGPT |
| Logbook backend | Codex Medium/High | ChatGPT |
| Logbook UI | Antigravity Gemini Pro | ChatGPT |
| Security review | Codex Extra High + Claude Opus | ChatGPT |
| UAT walkthrough | Antigravity Gemini Pro | Product Owner + ChatGPT |

## Cost/control rule

Use the smallest capable model/effort for the task:

- Medium for straightforward implementation.
- High for cross-role rules and workflow logic.
- Extra High/Opus only when the risk is high or the task spans many modules.
