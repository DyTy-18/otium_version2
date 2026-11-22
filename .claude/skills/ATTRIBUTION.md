# Skill attribution

Third-party skills in `.claude/skills/`. They were copied on 2026-11-20 from
[claude-webkit](https://github.com/Hainrixz/claude-webkit) (commit
`b624d8244ff075547cdda9ce3d4523440665a18c`), which in turn vendors them from the
upstreams listed below. They are knowledge tools only: they don't change the project
workflow (see the "Skills" section of `CLAUDE.md`).

## claude-webkit

MIT License. Copyright (c) 2026 Enrique Rocha (@soyenriquerocha), tododeia.com.

The `<!-- Copyright ... tododeia.com ... -->` comment at the top of each `SKILL.md`
comes from claude-webkit and is kept as its copyright notice. Nothing else from
claude-webkit (its CLAUDE.md workflow, footer credit, deploy script, permissions or
other skills) is used in this project.

> Permission is hereby granted, free of charge, to any person obtaining a copy of this
> software and associated documentation files (the "Software"), to deal in the Software
> without restriction, including without limitation the rights to use, copy, modify,
> merge, publish, distribute, sublicense, and/or sell copies of the Software, and to
> permit persons to whom the Software is furnished to do so, subject to the following
> conditions: The above copyright notice and this permission notice shall be included in
> all copies or substantial portions of the Software.
>
> THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED,
> INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A
> PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT
> HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF
> CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR
> THE USE OR OTHER DEALINGS IN THE SOFTWARE.

## Skills

| Skill | Upstream | License | Changes made here |
|---|---|---|---|
| `frontend-design` | Anthropic, `frontend-design` | Apache 2.0, see `frontend-design/NOTICE.md` | None. On motion, `animate` / `emil-design-eng` take precedence over `reference/motion-design.md` (see `CLAUDE.md`). |
| `humanizer` | Based on [Wikipedia: Signs of AI writing](https://en.wikipedia.org/wiki/Wikipedia:Signs_of_AI_writing) | Distributed under claude-webkit's MIT license | None. |
| `seo-audit` | Distributed with claude-webkit | Distributed under claude-webkit's MIT license | None. |
| `vercel-react-best-practices` | Vercel | MIT (frontmatter) | None. Only applies to React/Next code; this project is Blade. |
| `web-design-guidelines` | Vercel, [web-interface-guidelines](https://github.com/vercel-labs/web-interface-guidelines) | MIT | None. Downloads its rules from GitHub each time it runs. |
| `animate` | [emilkowalski/skills](https://github.com/emilkowalski/skills) `e879241` | MIT, see `LICENSE.txt` | One line: component guidance points at Blade + Alpine.js instead of shadcn/ui. See `animate/NOTICE.md`. |
| `emil-design-eng` | emilkowalski/skills `e879241` | MIT, see `LICENSE.txt` | claude-webkit replaced the "Initial Response" section with "Attribution". See `emil-design-eng/NOTICE.md`. |
| `review-animations` | emilkowalski/skills `e879241` | MIT, see `LICENSE.txt` | None. Manual only (`disable-model-invocation: true`). |
| `find-animation-opportunities` | emilkowalski/skills `e879241` | MIT, see `LICENSE.txt` | None. |

## Not copied, on purpose

`shadcn-ui`, `building-components` (no shadcn here), `apple-design` (recommends system
fonts), `ui-ux-pro-max` (installed globally), `playwright-cli`,
`chrome-bridge-automation`, `web-reader`, `deep-research`, `prototype`,
`improve-animations`, `animation-vocabulary`, `vercel-deploy`. Also not used:
claude-webkit's 6-phase workflow and auto-pilot, the footer credit, the deploy script,
and its `settings.local.json` permissions.
