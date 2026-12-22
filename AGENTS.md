# Notes for coding agents

WordPress block theme (`themes/nabu-unofficial/`) and companion plugin
(`plugins/nabu-unofficial-content/`) for local NABU groups. No build step.

**Setting up a website for a group, not changing the code?** Follow the
installation in `README.md` (or `docs/server.md` with SSH). No checkout-based
test instance, no code changes.

## Pick the lightest check that covers the change

| Change | Check |
|---|---|
| Docs, wording, comments | Read it again. No test instance. |
| Small CSS or `theme.json` tweak | No new instance. Look at it in one that is already running, if there is one. |
| PHP logic | Syntax check (`docs/entwicklung.md`, needs only Docker); an instance if behaviour in WordPress is in question. |
| Blocks, templates, patterns, scaffold, settings pages | Test instance. |

Before setting one up, look for a running one: `docker ps`. Instances mount
the theme and plugin of the checkout they were started from, so changes there
show at once and `setup.sh` need not run again. Only if there is none:
`NABU_INSTANCE=clean ./scripts/setup.sh`. The scaffold on an empty site needs
an instance without demo content.

## Rules

- Code, comments and commit messages in English; everything users see in
  German, addressing them as "Sie".
- No group's name, address or logo in theme or plugin files. Group data comes
  from Settings → NABU Gruppe through the block bindings source `nabu/group`.
- Pages load nothing from other servers; third-party embeds only after a click.
- Content types and fields belong in the plugin, appearance in the theme. Each
  must survive the other being inactive.
- The scaffold only creates what is missing. It never overwrites pages or
  settings someone has changed.
- Never commit or publish `scripts/sample-data/`: texts and photos of another
  group. That includes screenshots showing them.
- The `staging` instance is a copy of a real website: do not reset it or fill
  it with demo content.
- Commit, push, tag and `scripts/deploy.sh` only when asked. A `v*` tag
  publishes a release that websites may install by themselves.

## Where to look

- `README.md` — for users who install theme and plugin; not technical, keep it
  that way
- `docs/redaktion.md` — for editors; update it when something they see changes
- `docs/entwicklung.md` — repository layout, test instances, releases
- `docs/server.md` — installation and deployment over SSH
