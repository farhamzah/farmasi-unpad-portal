# Review Prompt Template

```text
Task: Review the implementation for [task/PR name].

Read:
- AGENTS.md
- Relevant docs
- Relevant backlog task
- Changed files/diff

Review against:
1. Scope compliance.
2. Acceptance criteria.
3. Authorization and privacy.
4. Workflow correctness.
5. Test coverage.
6. Maintainability.
7. UI/UX if relevant.

Output:
- Approve or request changes.
- Blocking issues.
- Non-blocking suggestions.
- Missing tests.
- Risk areas.
- Concrete patch instructions if changes are needed.
```
