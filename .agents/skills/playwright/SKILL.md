---
name: playwright
description: Use Microsoft Playwright for browser automation, functional web testing, and reproducing UI behavior when the user requests Playwright or a browser test that benefits from a script.
---

# Microsoft Playwright

Use the project's existing Playwright setup and browser configuration when available. For standalone scripts on this Windows machine, the bundled npm runtime is in `runtime` relative to this file. Run scripts from that directory via stdin with PowerShell (for example, pipe a here-string to `node`), or import `runtime/node_modules/playwright` by absolute path from a script elsewhere. This avoids installing dependencies in the user's project for a one-off check.

Chromium is installed in Playwright's normal Windows browser cache. If the expected binary is missing, run `npm.cmd ci` from the runtime directory if dependencies are missing, then run `.\node_modules\.bin\playwright.cmd install chromium` there. For a setup check, launch Chromium, navigate to https://example.com/, verify HTTP 200 and the title Example Domain, and close the browser in a finally block.

For functional tests, prefer role or label locators and web-first assertions. Use a fresh browser context when testing anonymously. Report observed results and identify when execution occurred in a different environment from the user's machine.
