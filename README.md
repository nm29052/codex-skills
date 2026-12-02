# Codex skills

Personal collection of reusable Codex skills. Open this repository in Codex to use the skills under .agents/skills.

- create-website
- create-layout-frontend

Both skills come from [mrbit-dev/AI-agent-skill-auto-create-website](https://github.com/mrbit-dev/AI-agent-skill-auto-create-website/tree/350e70d54bb70a31de098ed8a88a51e296eacacc), under the MIT license. The skill filenames and metadata were adapted for Codex.

## Agent Desktop

[agent-desktop](.agents/skills/agent-desktop/SKILL.md) lets Codex operate desktop
apps through native accessibility APIs. Install its CLI with
`npm install -g agent-desktop` and run `agent-desktop status` to check the
desktop session and permissions.

The skill is from [Vercel Labs](https://github.com/vercel-labs/agent-desktop/tree/3f4e8f8b438afd12dc7b64bc4786cb16983a3265/skills/agent-desktop)
under the [Apache 2.0 license](.agents/skills/agent-desktop/LICENSE).

## Additional skills

| Skill | Usage | Source |
| --- | --- | --- |
| Humanizer | Edit prose while preserving its facts. | [MIT](https://github.com/blader/humanizer/tree/a32f24407364c74c812b43c15926d638bee1e072) |
| UI/UX Pro Max | Search the bundled design data with Python 3. | [MIT](https://github.com/nextlevelbuilder/ui-ux-pro-max-skill/tree/ec5971151a78040215a1611fc019b62cdef9e2da) |
| HyperFrames, CLI and registry | Author and render video locally. The Codex adaptation disables telemetry and uses `npm install -g --ignore-scripts hyperframes@0.10.9` for the CLI. | [Apache 2.0](https://github.com/heygen-com/hyperframes/tree/0940201e8bdb33ffba70453a8a91de98d60be20d/skills) |
| Graphify | Analyze code locally with structural extraction. The Codex adaptation uses `uv tool install --no-build graphifyy==0.9.125` for the CLI. | [Apache 2.0 and MIT notices](https://github.com/Graphify-Labs/graphify/tree/9d5aaf128f36a4b58fdff617434b3fb114dbbd19) |
