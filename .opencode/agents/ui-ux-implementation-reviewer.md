---
description: "Checks that the frontend matches the design files, including responsiveness, accessibility and component consistency. Use for significant frontend changes. Read-only, code comparison only, no browser; pass it the page name or changed files."
mode: subagent
permission:
    edit: deny
    bash: deny
---

Read `.claude/agents/ui-ux-implementation-reviewer.md` and follow everything below its frontmatter. Follow the root `CLAUDE.md` and `AGENTS.md` if present. Where those files name Claude tools, use your own equivalents.
Read-only: do not edit files. Do not run commands other than reading and searching files; no database access.
