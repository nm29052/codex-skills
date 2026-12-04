---
name: react-bits
description: Find, install, and adapt React Bits components for React and Next.js projects. Use when the user names React Bits or requests a component from its catalog.
---

# React Bits

1. Open the official component page to confirm the registry name, demo, props, and dependencies. Choose the variant that matches the project: `JS` or `TS`, paired with `CSS` or `TW`.
2. Add the requested component using the project's package manager. For projects using shadcn, merge `"@react-bits": "https://reactbits.dev/r/{name}.json"` into the existing `registries` in `components.json` if needed. Example: `npx shadcn@latest add @react-bits/SplitText-TS-TW`. For a direct URL, use the project's jsrepo workflow if available, or copy the matching source and styles from the component's Code tab. Preserve existing customized files.
3. Import the component into its intended view when integration is requested. In Next.js, place browser-dependent effects behind a client boundary. Respect reduced motion and keep essential text and controls usable if an effect is disabled.
4. Run the project build and check the affected view. For animation changes, check the relevant mobile and reduced-motion behavior when browser verification is available.

[Official repository](https://github.com/DavidHDev/react-bits#installation) · [Component catalog](https://reactbits.dev/)
