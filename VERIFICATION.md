# Release verification · 29 November 2026

- Installed the exact release ZIP in isolated WordPress 7.1.5 with PHP 8.5.3. WordPress Plugin Check: no errors found. PHP lint and JavaScript syntax checks passed.
- Tested two independent shortcode instances alongside four other tools in a real headless Chrome browser. Checked default attribution off and explicit attribution on.
- Tested calculations or editing, downloads, invalid inputs, safe literal user text, and relevant keyboard interaction. No JavaScript errors or external network requests during testing, including emoji/flag text. No automatic persistence.
- Captured and reviewed light/dark layouts at 1280px and 390px. No document overflow; wide tables scroll inside the tool.
- This is isolated headless Chrome testing, not a managed OpenClaw browser or a claim of cross-browser certification. WordPress.org directory submission and approval are separate and not claimed.
- No external APIs exist in this plugin, so consent, caching and stale API response tests are not applicable.
- ZIP SHA256: `de97028525205c2d741c29bbbfbb4b979ff3077ca483dd107f9b178759faa3e1`

Screenshots: [desktop light](docs/light-1280.png), [desktop dark](docs/dark-1280.png), [mobile light](docs/light-390.png), [mobile dark](docs/dark-390.png).

Uninstall/reinstall passed for the exact ZIP. Recorded MP4 walkthrough decoded successfully and its output frame was inspected. Public upload is pending GitHub repository-creation cooldown; no public ZIP hash verification is claimed yet.
