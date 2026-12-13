# FaucetList

**Live: [faucetlist.org](https://faucetlist.org)**

A tracker for cryptocurrency faucets. Add the faucets you use, start a timer when you claim, and
get a browser notification when each one is ready again.

- **No account needed.** Your list lives in your browser's `localStorage`.
- **Optional sign-in** (DirectSponsor account) syncs the list across devices.
- **Accurate timers** — worked out from the clock, so they stay right in background tabs.
- **Light pages**, plain PHP and vanilla JavaScript, no framework, no build step.

Pages: the tracker (`index.php`), a [guide](https://faucetlist.org/guide.html),
[about](https://faucetlist.org/about.html), a [demo](https://faucetlist.org/demo.html) and a
minimal [PTC page](https://faucetlist.org/ptc.html).

## Repo layout

| Path | What |
|---|---|
| `site/` | The web root, deployed as is |
| `docs/` | Ad system, Open Graph image, feature ideas |
| `deploy-to-directadmin.sh` | The deploy (rsync over SSH) |
| `TODO.md` | Pending work |
| `AGENTS.md` | Working notes for maintainers and coding agents |

Part of the [DirectSponsor](https://directsponsor.org) network.
