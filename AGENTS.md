# csrflabs — CSRF Teaching PHP Project

## Project

A PHP demo project that illustrates CSRF vulnerabilities and protections (unsafe login with CSRF image injection vs safe login with CSRF tokens). Early stage — no source code committed yet.

## Language

All OpenSpec artifact content (proposals, specs, design, tasks) MUST be written in **Traditional Chinese (zh-TW)** per `openspec/project.md`.

## Source Structure

- `./src/` — PHP application code
- `openspec/` — OpenSpec project metadata
- `openspec/specs/` — Main specification files
- `openspec/changes/` — Active change containers (artifact-driven workflow)
- `openspec/changes/archive/` — Archived (completed) changes
- `.opencode/commands/` — Custom OpenCode slash commands (`/opsx-*`)
- `.opencode/skills/` — OpenSpec workflow skill files

## Developer Workflow

This project uses **OpenSpec** for change management. The `openspec` CLI is required.

| Command | Purpose |
|---------|---------|
| `/opsx-propose <name>` | Create a change + all artifacts at once |
| `/opsx-ff <name>` | Fast-forward: same as propose |
| `/opsx-new <name>` | Step through artifacts one at a time |
| `/opsx-continue <name>` | Create the next artifact for an existing change |
| `/opsx-apply <name>` | Implement tasks from a change |
| `/opsx-verify <name>` | Verify implementation matches artifacts |
| `/opsx-archive <name>` | Archive a completed change |
| `/opsx-bulk-archive` | Archive multiple changes at once |
| `/opsx-explore` | Explore/think mode (no implementation allowed) |
| `/opsx-sync <name>` | Sync delta specs to main specs |
| `/opsx-onboard` | Guided walkthrough of the full OpenSpec cycle |

**Artifact order** (spec-driven schema): `proposal → specs → design → tasks`.  
Use `openspec status --change "<name>" --json` to see current state.

## Environment

- **Runtime**: PHP (Docker-based, planned)
- **Session-based auth** with CSRF token protection
- All pages must include a security disclaimer
- Ideas go in `openspec/thinking.md`; clear after specs are finalised
