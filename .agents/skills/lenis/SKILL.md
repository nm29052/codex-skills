---
name: lenis
description: Install, integrate, or troubleshoot Lenis smooth scrolling for websites. Use when the user names Lenis or asks for smooth wheel scrolling across a page. For anchor-only scrolling, use the existing navigation behavior or native CSS when sufficient.
---

# Lenis

Follow the project's package manager and lockfile. Install the official `lenis` package (npm example: `npm install lenis`). A request to install alone ends after verifying the dependency. Initialize Lenis when the task also calls for smooth scrolling.

- Locate the existing scroll owner, app entry point, and animation loop before integrating. Reuse an existing Lenis instance.
- For vanilla JS, import `Lenis` from `lenis` and the stylesheet from `lenis/dist/lenis.css`. Use `new Lenis({ autoRaf: true })` when Lenis owns its frame loop. In React, use the `lenis/react` adapter when appropriate. Initialize only on the client and clean up on unmount.
- When integrating with an existing GSAP ScrollTrigger loop, use `lenis.on('scroll', ScrollTrigger.update)` and let the GSAP ticker call `lenis.raf(time * 1000)`. Use one frame loop and remove the ticker callback on teardown.
- Verify reduced-motion behavior against the installed version. Preserve native touch and keyboard scrolling, anchor navigation, and nested scroll areas where the project uses them.
- Run the project build. For integrations, check wheel scrolling and existing navigation in the browser when available.

[Official Lenis documentation](https://github.com/darkroomengineering/lenis#readme)
