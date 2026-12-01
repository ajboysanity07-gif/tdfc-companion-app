---
description: "Creates branches, commits, pushes, opens pull requests, checks CI and merges only with the user's approval. Use when the user asks for any of those. Pass it the task, the files that belong to it and the user's own words for any approval."
mode: subagent
permission:
    edit: deny
---

Read `.claude/agents/git-manager.md` and follow everything below its frontmatter. Follow the root `CLAUDE.md` and `AGENTS.md` if present. Where those files name Claude tools, use your own equivalents.
Do not edit files. Never merge or push to main without the user's approval.
