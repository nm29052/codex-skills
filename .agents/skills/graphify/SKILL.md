---
name: graphify
description: Build and query an offline structural graph of a local codebase when the user requests Graphify or a map of code relationships.
---

# Graphify for local code

This Codex adaptation uses the structural extraction and graph-query commands
from Graphify. Work in the repository or subdirectory the user asks to analyze.

1. Check that the `graphify` CLI is installed.
2. From that directory, run `GRAPHIFY_BACKEND=none graphify extract . --code-only`.
   Then run `GRAPHIFY_BACKEND=none graphify cluster-only .` to write the report.
3. Review `graphify-out/GRAPH_REPORT.md` and `graphify-out/graph.json`.
   For a relationship question, run `GRAPHIFY_BACKEND=none graphify query "<question>"`
   from the same directory. Verify important relationships against source files.

Keep generated graphs local. For this workflow, keep semantic providers,
uploads, hooks, watchers, and MCP servers disabled.

Adapted from [Graphify](https://github.com/Graphify-Labs/graphify/tree/9d5aaf128f36a4b58fdff617434b3fb114dbbd19/skills/graphify).
