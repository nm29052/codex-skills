---
name: threejs
description: Build 3D on the web with three.js (r187) — scenes, product viewers, glTF models, interactive 3D landing sections, particles, shaders/TSL, post-processing, WebGPU or WebGL. Use when the user asks for three.js, Three, WebGL/WebGPU 3D, a 3D scene, model viewer or 3D effect on a web page. For 3D inside a rendered video, use the hyperframes skill (references/types/3d.md) instead.
---

# three.js (r187)

Based on the official repo mrdoob/three.js at version 0.187.0. The API changes every release (monthly), so when something here disagrees with the installed version, trust the installed `node_modules/three` source and the official examples.

References in this skill:
- `references/addons.md` — every addon import path (controls, loaders, post-processing, TSL nodes…). Check it before importing an addon; do not guess paths.
- `references/examples-index.md` — names of all official examples. Find the closest one and read its source before writing non-trivial code.

## 1. Pick the setup

**Project with a build tool (default):**
```bash
npm install three@0.187.0
npm install -D vite
npx vite          # dev server; `npx vite build` → dist/ for production
```

**Single HTML file / no build (quick demos, embeds):** import map, every path pinned to the *same* version from the *same* CDN:
```html
<script type="importmap">
{ "imports": {
  "three": "https://cdn.jsdelivr.net/npm/three@0.187.0/build/three.module.js",
  "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.187.0/examples/jsm/"
} }
</script>
<script type="module">
  import * as THREE from 'three';
  import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
</script>
```
Must be served over http (`npx serve .`), not opened as `file://` — loaders fail otherwise.

TypeScript: `npm i -D @types/three`.

## 2. Pick the renderer

| | `WebGLRenderer` (`import * as THREE from 'three'`) | `WebGPURenderer` (`import * as THREE from 'three/webgpu'`) |
|---|---|---|
| Status | Stable, maintained, no big new features | Where new work happens; falls back to WebGL 2 automatically |
| Custom shaders | `ShaderMaterial`, `onBeforeCompile` | Node materials + TSL only (`three/tsl`) — ShaderMaterial/onBeforeCompile NOT supported |
| Post-processing | `EffectComposer` + passes (`three/addons/postprocessing/…`) | `RenderPipeline` + TSL nodes (`three/addons/tsl/display/…`) — EffectComposer NOT supported |

Default: `WebGLRenderer` for ordinary sites, product viewers and anything copying older code/tutorials; `WebGPURenderer` when the user asks for WebGPU, TSL, compute, or effects only it has (SSGI, SSS, new DoF). Never mix the two import styles in one app.

WebGPU import map adds: `"three/webgpu": ".../build/three.webgpu.js"`, `"three/tsl": ".../build/three.tsl.js"`, and maps `"three"` to `three.webgpu.js` too.

## 3. Baseline app (WebGL)

```js
import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

const canvas = document.querySelector('#c');
const renderer = new THREE.WebGLRenderer({ canvas, antialias: true });
renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
renderer.toneMapping = THREE.ACESFilmicToneMapping;

const scene = new THREE.Scene();
const camera = new THREE.PerspectiveCamera(45, 2, 0.1, 100);
camera.position.set(3, 2, 5);

const controls = new OrbitControls(camera, renderer.domElement);
controls.enableDamping = true;

scene.add(new THREE.HemisphereLight(0xffffff, 0x444444, 1.5));
const sun = new THREE.DirectionalLight(0xffffff, 2);
sun.position.set(5, 10, 5);
scene.add(sun);

const mesh = new THREE.Mesh(
  new THREE.BoxGeometry(1, 1, 1),
  new THREE.MeshStandardMaterial({ color: 0x44aa88, roughness: 0.5 })
);
scene.add(mesh);

function resize() {
  const w = canvas.clientWidth, h = canvas.clientHeight;
  if (canvas.width !== Math.floor(w * renderer.getPixelRatio()) ||
      canvas.height !== Math.floor(h * renderer.getPixelRatio())) {
    renderer.setSize(w, h, false);        // false: CSS controls the size
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
  }
}

const timer = new THREE.Timer();
renderer.setAnimationLoop((t) => {
  timer.update(t);
  resize();
  mesh.rotation.y += timer.getDelta() * 0.5;
  controls.update();
  renderer.render(scene, camera);
});
```
CSS: `html,body{margin:0;height:100%} #c{width:100%;height:100%;display:block}`.

WebGPU version: same code with `import * as THREE from 'three/webgpu'` and `new THREE.WebGPURenderer({ antialias: true })`. Use `renderer.setAnimationLoop` (it waits for async init); if rendering outside it, `await renderer.init()` first.

## 4. Rules that prevent the common bugs

**Color**
- Color textures (albedo/`map`, `emissiveMap`, sprites, PNG/JPEG UI): `texture.colorSpace = THREE.SRGBColorSpace`. Data textures (normal, roughness, metalness, AO): leave as `NoColorSpace`. GLTFLoader sets these for you.
- Output is sRGB by default (`renderer.outputColorSpace`). With WebGL `EffectComposer`, end the chain with `OutputPass` or colors/tone mapping are wrong.

**Sizing**
- Size the canvas with CSS; resize the drawing buffer from `clientWidth/clientHeight` as above. Stretched objects = forgot `camera.aspect` + `updateProjectionMatrix()`. Blurry = forgot pixel ratio. Cap pixel ratio at 2 for performance.

**Memory** — three.js never frees GPU memory on its own. `scene.remove(mesh)` frees nothing. Call `geometry.dispose()`, `material.dispose()`, `texture.dispose()` (separate from material), `renderTarget.dispose()`, `controls.dispose()`, `renderer.dispose()` when tearing down (SPA route change, React unmount). Check leaks with `renderer.info.memory`.

```js
function disposeTree(root) {
  root.traverse((o) => {
    o.geometry?.dispose();
    const mats = Array.isArray(o.material) ? o.material : o.material ? [o.material] : [];
    for (const m of mats) {
      for (const v of Object.values(m)) if (v?.isTexture) v.dispose();
      m.dispose();
    }
  });
}
```

**Performance**
- Static scene → render on demand: no loop; call `render()` on `controls` `'change'`, on resize, after loads.
- Many copies of one object → `InstancedMesh` (or `BatchedMesh` for different geometries), not thousands of meshes. Merge static geometry with `BufferGeometryUtils.mergeGeometries`.
- Shadows are expensive: enable only on lights/objects that need them, keep `shadow.mapSize` ≤ 2048, tighten the shadow camera frustum.
- Reuse geometries/materials; don't create objects inside the render loop.
- Keep `near/far` ratio sane (e.g. 0.1 / 1000) to avoid z-fighting; use `logarithmicDepthBuffer` only if really needed.

**Lighting/materials**
- `MeshStandardMaterial` / `MeshPhysicalMaterial` need light or an environment map; black object = no light. Fast good-looking default: `scene.environment = pmrem.fromScene(new RoomEnvironment()).texture` (`environments/RoomEnvironment.js`) or an HDR via `HDRLoader` + `PMREMGenerator`.
- Transparent objects sorting wrong → set `depthWrite: false`, adjust `renderOrder`, or use `alphaTest` for cut-outs.

## 5. Loading models (glTF/GLB is the format to use)

```js
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { DRACOLoader } from 'three/addons/loaders/DRACOLoader.js';
import { KTX2Loader } from 'three/addons/loaders/KTX2Loader.js';
import { MeshoptDecoder } from 'three/addons/libs/meshopt_decoder.module.js';

const draco = new DRACOLoader().setDecoderPath('https://cdn.jsdelivr.net/npm/three@0.187.0/examples/jsm/libs/draco/gltf/');
const ktx2 = new KTX2Loader().setTranscoderPath('https://cdn.jsdelivr.net/npm/three@0.187.0/examples/jsm/libs/basis/').detectSupport(renderer);
const loader = new GLTFLoader().setDRACOLoader(draco).setKTX2Loader(ktx2).setMeshoptDecoder(MeshoptDecoder);

const gltf = await loader.loadAsync('/models/product.glb');
scene.add(gltf.scene);

// animations
const mixer = new THREE.AnimationMixer(gltf.scene);
gltf.animations.forEach((clip) => mixer.clipAction(clip).play());
// in the loop: mixer.update(delta)
```
Frame the model: compute `new THREE.Box3().setFromObject(gltf.scene)`, center it, and set camera distance from its size. Show progress with `THREE.LoadingManager`. Compress big models with `npx gltf-transform optimize in.glb out.glb` before shipping.

## 6. Interaction

- Click/hover on objects: `THREE.Raycaster` with normalized pointer coords from the canvas rect (`(x / rect.width) * 2 - 1`, `-(y / rect.height) * 2 + 1`).
- HTML labels attached to 3D points: `CSS2DRenderer` (`renderers/CSS2DRenderer.js`).
- Scroll-driven scenes: map scroll progress (0..1) to camera/object state each frame and lerp; don't move things in the scroll handler directly.
- Controls: `OrbitControls` (product viewer), `MapControls`, `PointerLockControls` (FPS), `TransformControls` (editor), `DragControls`.

## 7. Post-processing

**WebGL:**
```js
import { EffectComposer } from 'three/addons/postprocessing/EffectComposer.js';
import { RenderPass } from 'three/addons/postprocessing/RenderPass.js';
import { UnrealBloomPass } from 'three/addons/postprocessing/UnrealBloomPass.js';
import { OutputPass } from 'three/addons/postprocessing/OutputPass.js';

const composer = new EffectComposer(renderer);
composer.addPass(new RenderPass(scene, camera));
composer.addPass(new UnrealBloomPass(new THREE.Vector2(w, h), 0.6, 0.4, 0.85));
composer.addPass(new OutputPass());        // always last
// loop: composer.render(); on resize: composer.setSize(w, h)
```

**WebGPU (r187 name is `RenderPipeline`; `PostProcessing` is the older name):**
```js
import * as THREE from 'three/webgpu';
import { pass } from 'three/tsl';
import { bloom } from 'three/addons/tsl/display/BloomNode.js';

const pipeline = new THREE.RenderPipeline(renderer);
const scenePass = pass(scene, camera);
pipeline.outputNode = scenePass.add(bloom(scenePass, 0.6, 0.4, 0.85));
// loop: pipeline.render() instead of renderer.render()
```
Tone mapping + color space are applied automatically at the end; set `pipeline.outputColorTransform = false` and use `renderOutput()` only when an effect (FXAA, LUT) must run after them.

## 8. Shaders

- WebGL: `ShaderMaterial` (three.js injects common uniforms/attributes) or `RawShaderMaterial`; small tweaks to built-ins via `material.onBeforeCompile`.
- WebGPU: node materials (`MeshStandardNodeMaterial`, etc.) with TSL — JavaScript functions that compile to WGSL or GLSL:
```js
import { Fn, uv, sin, time, vec3, color } from 'three/tsl';
const mat = new THREE.MeshStandardNodeMaterial();
mat.colorNode = Fn(() => color(0x2266ff).mul(sin(time.add(uv().x.mul(10))).mul(0.5).add(0.5)))();
```
Look at the `webgpu_tsl_*` and `webgpu_compute_*` entries in `references/examples-index.md` for patterns.

## 9. Using it inside frameworks

- React: prefer `@react-three/fiber` + `@react-three/drei` when the project is already React; same three.js rules apply (dispose, colorSpace, instancing).
- Vue/Svelte/plain SPA: create the renderer on mount, `setAnimationLoop(null)` + dispose everything on unmount.

## 10. Before saying it's done

1. Open the page in a real browser (playwright skill if available): canvas fills its container, no console errors, nothing stretched or black.
2. Resize the window and check aspect/sharpness.
3. Check `renderer.info.render.calls` (draw calls) and frame rate on the heaviest view; aim under a few hundred draw calls for mobile.
4. If there is teardown/navigation, confirm `renderer.info.memory` drops back.
