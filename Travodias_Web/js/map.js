/* ──────────────────────────────────────────────────────────────────────────
   TRAVODIAS TOURS & TRAVELS — THREE.JS 3D RELIEF MAP & ROUTE VISUALIZER
   ────────────────────────────────────────────────────────────────────────── */

document.addEventListener('DOMContentLoaded', () => {
  init3DMap();
});

let activeRouteMesh = null;
let activeFlowParticle = null;
let activeCurve = null;
let flowProgress = 0;

/* Mathematical Elevation Profile for Sri Lankan Relief Map */
function getHeightAt(x, y) {
  let h = 0.06; // base lowland height

  // Central Highlands Massif (broad dome)
  // Center around Nuwara Eliya / Central Province (0.0, -1.2)
  const dxH = x - 0.0;
  const dyH = y - (-1.2);
  const distH = Math.sqrt(dxH * dxH + dyH * dyH);
  if (distH < 2.0) {
    h += 0.35 * Math.pow(Math.cos((distH / 2.0) * Math.PI / 2), 2);
  }

  // Peaks Massif (inner higher range)
  const dxP = x - 0.15;
  const dyP = y - (-1.5);
  const distP = Math.sqrt(dxP * dxP + dyP * dyP);
  if (distP < 1.1) {
    h += 0.38 * Math.pow(Math.cos((distP / 1.1) * Math.PI / 2), 2);
  }

  // Ella Highlands / Mountain peak (south-east ridge)
  const dxElla = x - 0.626;
  const dyElla = y - 2.019;
  const distElla = Math.sqrt(dxElla * dxElla + dyElla * dyElla);
  if (distElla < 0.65) {
    h += 0.24 * Math.pow(Math.cos((distElla / 0.65) * Math.PI / 2), 2);
  }

  // Sigiriya Rock Plug (steep, vertical volcanic plug citadel)
  const dxSig = x - 0.055;
  const dySig = y - (-0.161);
  const distSig = Math.sqrt(dxSig * dxSig + dySig * dySig);
  if (distSig < 0.20) {
    h += 0.28 * Math.pow(Math.cos((distSig / 0.20) * Math.PI / 2), 1.6);
  }

  // Sacred Kandy Hills
  const dxKandy = x - (-0.199);
  const dyKandy = y - 1.172;
  const distKandy = Math.sqrt(dxKandy * dxKandy + dyKandy * dyKandy);
  if (distKandy < 0.85) {
    h += 0.18 * Math.pow(Math.cos((distKandy / 0.85) * Math.PI / 2), 2);
  }

  return h;
}

function init3DMap() {
  const canvas = document.getElementById('map-canvas');
  const stage = document.querySelector('.map-viewport-wrapper');
  const tooltipEl = document.getElementById('map-tooltip');
  
  if (!canvas || !stage || typeof THREE === 'undefined') return;

  const getW = () => stage.clientWidth;
  const getH = () => stage.clientHeight;

  const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
  renderer.setSize(getW(), getH());
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;

  const scene = new THREE.Scene();
  scene.fog = new THREE.FogExp2(0x04090f, 0.022);

  const camera = new THREE.PerspectiveCamera(40, getW() / getH(), 0.1, 100);
  camera.position.set(0, 10.5, 11.5);

  const provinceLines = [];
  const districtLines = [];

  /* Orbit Controls Setup */
  let controls = null;
  if (typeof THREE.OrbitControls !== 'undefined') {
    controls = new THREE.OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.06;
    controls.screenSpacePanning = false;
    controls.minDistance = 4.5;
    controls.maxDistance = 18;
    controls.maxPolarAngle = Math.PI / 2 - 0.05; // Do not go below water level
    controls.target.set(0, 0, -0.5);
    controls.update();
  } else {
    camera.lookAt(0, 0, -0.5);
  }

  // Zoom In, Zoom Out, and Reset View Controls Click Handlers
  const zoomInBtn = document.querySelector('.ctrl-zoom-in');
  const zoomOutBtn = document.querySelector('.ctrl-zoom-out');
  const resetBtn = document.querySelector('.ctrl-reset');
  const styleBtn = document.querySelector('.ctrl-style');

  // Map Style Theme switching configurations
  const mapStyles = [
    {
      name: 'Lush Emerald',
      terrainColor: 0x164d2d,
      coastColor: 0x28e870,
      boundaryColor: 0xc8a020,
      districtColor: 0xc8a020,
      oceanColor: 0x030b14,
      ambientColor: 0x506870,
      sunColor: 0xfff0d0,
      fillColor: 0x1a406a,
      goldColor: 0xc8a020,
      fogColor: 0x04090f
    },
    {
      name: 'Midnight Tech',
      terrainColor: 0x08152e,
      coastColor: 0x00f0ff,
      boundaryColor: 0x0077ff,
      districtColor: 0x00aaff,
      oceanColor: 0x010309,
      ambientColor: 0x111f3d,
      sunColor: 0x88ccff,
      fillColor: 0x48126b, // neon purple point light
      goldColor: 0x00f0ff,
      fogColor: 0x010309
    },
    {
      name: 'Golden Vintage',
      terrainColor: 0x1f1a14, // dark chocolate bronze metallic
      coastColor: 0xe0b72c,
      boundaryColor: 0xa8841c,
      districtColor: 0x7c6114,
      oceanColor: 0x080604,
      ambientColor: 0x3d3023,
      sunColor: 0xffe6a3,
      fillColor: 0x381f08,
      goldColor: 0xe0b72c,
      fogColor: 0x080604
    }
  ];

  let currentStyleIndex = 0;

  function applyMapStyle(styleIndex) {
    const style = mapStyles[styleIndex];
    if (!style) return;

    // 1. Update Terrain mesh material properties
    if (terrainMesh) {
      terrainMesh.material.color.setHex(style.terrainColor);
      
      // Update specular properties based on map style theme
      if (styleIndex === 0) {
        terrainMesh.material.roughness = 0.65;
        terrainMesh.material.metalness = 0.1;
      } else if (styleIndex === 1) {
        terrainMesh.material.roughness = 0.35;
        terrainMesh.material.metalness = 0.5; // cyber metallic look
      } else {
        terrainMesh.material.roughness = 0.25;
        terrainMesh.material.metalness = 0.85; // premium bronze/gold metal look
      }
      terrainMesh.material.needsUpdate = true;
    }

    // 2. Update Coastline
    if (coastlineLine) {
      coastlineLine.material.color.setHex(style.coastColor);
    }

    // 3. Update Province Boundaries
    provinceLines.forEach(line => {
      line.material.color.setHex(style.boundaryColor);
    });

    // 4. Update District Boundaries
    districtLines.forEach(line => {
      line.material.color.setHex(style.districtColor);
    });

    // 5. Update Ocean
    if (ocean) {
      ocean.material.color.setHex(style.oceanColor);
    }

    // 6. Update Lights & Fog colors
    ambientLight.color.setHex(style.ambientColor);
    sun.color.setHex(style.sunColor);
    fillLight.color.setHex(style.fillColor);
    goldLight.color.setHex(style.goldColor);
    scene.fog.color.setHex(style.fogColor);

    // 7. Update UI label
    const titleEl = document.querySelector('.map-ui-title');
    if (titleEl) {
      titleEl.innerHTML = `<i class="fa-solid fa-cube"></i> ${style.name}`;
    }
  }

  if (styleBtn) {
    styleBtn.addEventListener('click', () => {
      currentStyleIndex = (currentStyleIndex + 1) % mapStyles.length;
      applyMapStyle(currentStyleIndex);
    });
  }

  if (zoomInBtn) {
    zoomInBtn.addEventListener('click', () => {
      const target = controls ? controls.target : new THREE.Vector3(0, 0, -0.5);
      const dir = new THREE.Vector3().subVectors(camera.position, target);
      const currentDist = dir.length();
      const newDist = Math.max(controls ? controls.minDistance : 4.5, currentDist - 1.5);
      dir.setLength(newDist);
      const newPos = new THREE.Vector3().addVectors(target, dir);

      gsap.killTweensOf(camera.position);
      gsap.to(camera.position, {
        x: newPos.x,
        y: newPos.y,
        z: newPos.z,
        duration: 0.5,
        ease: 'power2.out',
        onUpdate: () => {
          if (controls) controls.update();
        }
      });
    });
  }

  if (zoomOutBtn) {
    zoomOutBtn.addEventListener('click', () => {
      const target = controls ? controls.target : new THREE.Vector3(0, 0, -0.5);
      const dir = new THREE.Vector3().subVectors(camera.position, target);
      const currentDist = dir.length();
      const newDist = Math.min(controls ? controls.maxDistance : 18, currentDist + 1.5);
      dir.setLength(newDist);
      const newPos = new THREE.Vector3().addVectors(target, dir);

      gsap.killTweensOf(camera.position);
      gsap.to(camera.position, {
        x: newPos.x,
        y: newPos.y,
        z: newPos.z,
        duration: 0.5,
        ease: 'power2.out',
        onUpdate: () => {
          if (controls) controls.update();
        }
      });
    });
  }

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      gsap.killTweensOf(camera.position);
      gsap.to(camera.position, {
        x: 0,
        y: 10.5,
        z: 11.5,
        duration: 1.0,
        ease: 'power2.out',
        onUpdate: () => {
          if (controls) controls.update();
        }
      });

      if (controls) {
        gsap.killTweensOf(controls.target);
        gsap.to(controls.target, {
          x: 0,
          y: 0,
          z: -0.5,
          duration: 1.0,
          ease: 'power2.out'
        });
      }
    });
  }

  /* Lights */
  const ambientLight = new THREE.AmbientLight(0x506870, 1.8);
  scene.add(ambientLight);

  const sun = new THREE.DirectionalLight(0xfff0d0, 3.2);
  sun.position.set(5, 16, 8);
  sun.castShadow = true;
  sun.shadow.mapSize.set(1024, 1024);
  sun.shadow.camera.left = sun.shadow.camera.bottom = -9;
  sun.shadow.camera.right = sun.shadow.camera.top = 9;
  scene.add(sun);

  const fillLight = new THREE.PointLight(0x1a406a, 2.5, 60);
  fillLight.position.set(-9, 5, -9);
  scene.add(fillLight);

  const goldLight = new THREE.PointLight(0xc8a020, 1.5, 50);
  goldLight.position.set(7, 5, 5);
  scene.add(goldLight);

  /* Ocean plane mesh */
  const ocean = new THREE.Mesh(
    new THREE.PlaneGeometry(22, 26),
    new THREE.MeshStandardMaterial({ color: 0x030b14, roughness: 0.92, metalness: 0.08 })
  );
  ocean.rotation.x = -Math.PI / 2;
  ocean.position.y = -0.1;
  ocean.receiveShadow = true;
  scene.add(ocean);

  const grid = new THREE.GridHelper(22, 30, 0x0a3855, 0x0a3855);
  grid.material.transparent = true;
  grid.material.opacity = 0.15;
  grid.position.y = -0.08;
  scene.add(grid);

  /* Geography outlines */
  const MAIN_OUTLINE = [
    [-1.074, 3.941], [-1.23, 3.928], [-1.428, 3.925], [-1.64, 3.863], [-1.783, 3.803],
    [-1.898, 3.695], [-1.972, 3.592], [-1.972, 3.454], [-1.912, 3.384], [-1.752, 3.346],
    [-1.678, 3.405], [-1.544, 3.395], [-1.393, 3.392], [-1.25, 3.305], [-1.219, 3.197],
    [-1.346, 3.086], [-1.414, 3.015], [-1.409, 2.899], [-1.305, 2.812], [-1.288, 2.682],
    [-1.384, 2.489], [-1.469, 2.324], [-1.571, 2.264], [-1.618, 2.351], [-1.7, 2.435],
    [-1.901, 2.498], [-2.063, 2.487], [-2.184, 2.432], [-2.293, 2.451], [-2.326, 2.413],
    [-2.241, 2.365], [-2.148, 2.367], [-2.021, 2.354], [-1.892, 2.297], [-1.758, 2.167],
    [-1.651, 2.009], [-1.678, 1.863], [-1.588, 1.711], [-1.651, 1.575], [-1.697, 1.39],
    [-1.766, 1.322], [-1.829, 1.2], [-1.837, 1.276], [-1.884, 1.366], [-1.945, 1.265],
    [-1.923, 1.132], [-1.909, 1.053], [-1.969, 0.928], [-2.054, 0.76], [-2.115, 0.684],
    [-2.096, 0.344], [-1.895, -0.372], [-1.936, -0.486], [-1.92, -0.66], [-1.807, -1.208],
    [-1.843, -1.295], [-1.868, -1.357], [-1.75, -1.777], [-1.868, -1.832], [-1.868, -1.903],
    [-1.815, -1.944], [-1.788, -2.072], [-1.568, -2.675], [-1.579, -2.808], [-1.505, -2.928],
    [-1.447, -3.141], [-1.387, -3.341], [-1.255, -3.603], [-1.046, -3.742], [-0.775, -3.857],
    [-0.483, -3.914], [-0.33, -3.941], [-0.253, -3.906], [-0.033, -3.881], [0.126, -3.778],
    [0.349, -3.657], [0.992, -3.463], [1.349, -3.308], [1.637, -3.111], [1.958, -2.8],
    [2.222, -2.279], [2.324, -1.709], [2.302, -1.458], [2.326, -1.12], [2.23, -0.862],
    [2.101, -0.434], [1.967, -0.246], [1.84, -0.108], [1.736, -0.042], [1.755, 0.069],
    [1.653, 0.175], [1.686, 0.246], [1.609, 0.271], [1.538, 0.358], [1.456, 0.54],
    [1.283, 1.168], [1.225, 1.32], [1.132, 1.32], [1.005, 1.252], [1.057, 1.352],
    [1.024, 1.428], [1.011, 1.537], [0.906, 1.719], [0.761, 1.96], [0.659, 2.004],
    [0.437, 2.316], [0.228, 2.817], [-0.346, 3.311], [-0.783, 3.655], [-0.923, 3.933]
  ];

  const ISLETS_OUTLINES = [
    [[-2.164, 3.368], [-2.179, 3.292], [-2.164, 3.243], [-2.068, 3.182], [-2.001, 3.189], [-1.986, 3.233], [-2.001, 3.315], [-2.076, 3.316], [-2.104, 3.365]],
    [[-1.457, 3.22], [-1.463, 3.209], [-1.456, 3.199], [-1.452, 3.184], [-1.447, 3.177], [-1.434, 3.175], [-1.432, 3.185], [-1.426, 3.199], [-1.427, 3.211], [-1.437, 3.22]]
  ];

  const terrainGroup = new THREE.Group();
  scene.add(terrainGroup);

  function buildTerrainTexture(baseHex, dr, dg, db) {
    const cv = document.createElement('canvas');
    cv.width = cv.height = 256;
    const ctx = cv.getContext('2d');
    ctx.fillStyle = baseHex;
    ctx.fillRect(0, 0, 256, 256);
    
    for (let i = 0; i < 2000; i++) {
      const x = Math.random() * 256;
      const y = Math.random() * 256;
      const r = Math.random() * 2 + 0.5;
      ctx.beginPath();
      ctx.arc(x, y, r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(${dr},${dg},${db},${0.04 + Math.random() * 0.08})`;
      ctx.fill();
    }
    const tex = new THREE.CanvasTexture(cv);
    tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
    tex.repeat.set(3, 5);
    return tex;
  }

  /* Extrude organic topographical 3D relief mesh */
  function extrudeDetailedTerrain(pts, baseDepth, hexColor, roughness, dr, dg, db) {
    const shape = new THREE.Shape();
    shape.moveTo(pts[0][0], pts[0][1]);
    for (let i = 1; i < pts.length; i++) shape.lineTo(pts[i][0], pts[i][1]);
    shape.closePath();

    const geometry = new THREE.ExtrudeGeometry(shape, {
      depth: baseDepth,
      bevelEnabled: true,
      bevelThickness: 0.03,
      bevelSize: 0.03,
      bevelSegments: 5
    });

    // Displace vertices on top surface based on heightmap algorithm
    const posAttr = geometry.attributes.position;
    for (let i = 0; i < posAttr.count; i++) {
      const x = posAttr.getX(i);
      const y = posAttr.getY(i);
      const z = posAttr.getZ(i);

      // Vertices with z near baseDepth represent the top/front face
      if (z > baseDepth - 0.01) {
        const elevation = getHeightAt(x, y);
        posAttr.setZ(i, z + elevation);
      }
    }
    geometry.computeVertexNormals();
    geometry.rotateX(-Math.PI / 2);

    const material = new THREE.MeshStandardMaterial({
      color: new THREE.Color(hexColor),
      map: buildTerrainTexture(hexColor, dr, dg, db),
      roughness,
      metalness: 0.1,
      flatShading: false,
      side: THREE.DoubleSide
    });

    const mesh = new THREE.Mesh(geometry, material);
    mesh.castShadow = true;
    mesh.receiveShadow = true;
    return mesh;
  }

  // Create unified organic 3D relief terrain
  const terrainMesh = extrudeDetailedTerrain(MAIN_OUTLINE, 0.25, '#164d2d', 0.65, 25, 95, 45);
  terrainGroup.add(terrainMesh);

  // Islets
  ISLETS_OUTLINES.forEach(pts => {
    const shape = new THREE.Shape();
    shape.moveTo(pts[0][0], pts[0][1]);
    for (let i = 1; i < pts.length; i++) shape.lineTo(pts[i][0], pts[i][1]);
    shape.closePath();
    const geometry = new THREE.ExtrudeGeometry(shape, { depth: 0.10, bevelEnabled: false });
    geometry.rotateX(-Math.PI / 2);
    const mesh = new THREE.Mesh(geometry, new THREE.MeshStandardMaterial({ color: 0x164d2d, roughness: 0.8, side: THREE.DoubleSide }));
    mesh.castShadow = true;
    terrainGroup.add(mesh);
  });

  // Glowing coastline line outline following top surface
  const vectorCoast = MAIN_OUTLINE.map(([x, y]) => {
    const h = 0.25 + getHeightAt(x, y) + 0.01;
    return new THREE.Vector3(x, h, -y);
  });
  vectorCoast.push(vectorCoast[0].clone());
  const coastlineLine = new THREE.Line(
    new THREE.BufferGeometry().setFromPoints(vectorCoast),
    new THREE.LineBasicMaterial({ color: 0x28e870, transparent: true, opacity: 0.55 })
  );
  terrainGroup.add(coastlineLine);

  /* Province Boundaries Map Overlay following organic Y-elevations */
  const PROVINCE_BOUNDARIES = [
    // Northern / North Central boundary
    [[-1.5, -2.1], [-1.2, -2.2], [-0.5, -2.1], [0.3, -2.0], [0.8, -1.8]],
    // North Western / North Central boundary
    [[-1.8, 0.2], [-1.3, 0.1], [-0.7, 0.0], [-0.3, 0.2]],
    // Central / Western boundary
    [[-1.8, 1.4], [-1.2, 1.3], [-0.8, 1.1], [-0.5, 1.3]],
    // Western / Southern boundary
    [[-1.8, 2.5], [-1.3, 2.4], [-0.9, 2.6], [-0.4, 2.8]],
    // Southern / Uva boundary
    [[-0.4, 3.2], [0.2, 3.1], [0.8, 3.1], [1.5, 3.1]],
    // Eastern / North Central boundary
    [[0.1, -1.2], [0.5, -1.0], [1.0, -0.9]],
    // Central / Uva boundary
    [[-0.2, 1.8], [0.2, 1.7], [0.5, 1.9]],
    // North Central / Eastern boundary
    [[0.3, -0.4], [0.7, -0.5], [1.3, -0.3]]
  ];

  PROVINCE_BOUNDARIES.forEach(boundary => {
    const pts = boundary.map(([bx, bz]) => {
      const h = 0.25 + getHeightAt(bx, bz) + 0.015;
      return new THREE.Vector3(bx, h, -bz);
    });
    const lineGeo = new THREE.BufferGeometry().setFromPoints(pts);
    const lineMat = new THREE.LineBasicMaterial({
      color: 0xc8a020,
      transparent: true,
      opacity: 0.45,
      linewidth: 1
    });
    const line = new THREE.Line(lineGeo, lineMat);
    terrainGroup.add(line);
    provinceLines.push(line);
  });

  /* District Boundaries Map Overlay following organic Y-elevations */
  const DISTRICT_BOUNDARIES = [
    // Colombo / Gampaha
    [[-1.8, 1.6], [-1.4, 1.7], [-1.0, 1.5]],
    // Colombo / Kalutara
    [[-1.8, 2.2], [-1.4, 2.2], [-1.0, 2.3]],
    // Galle / Matara
    [[-0.6, 3.8], [-0.5, 3.3], [-0.4, 3.0]],
    // Matara / Hambantota
    [[0.3, 3.8], [0.4, 3.3], [0.5, 2.9]],
    // Kandy / Matale
    [[-0.6, 0.5], [0.0, 0.4], [0.5, 0.6]],
    // Kandy / Nuwara Eliya
    [[-0.6, 1.4], [0.0, 1.5], [0.5, 1.4]],
    // Jaffna / Kilinochchi
    [[-1.5, -3.1], [-1.1, -3.0]]
  ];

  DISTRICT_BOUNDARIES.forEach(boundary => {
    const pts = boundary.map(([bx, bz]) => {
      const h = 0.25 + getHeightAt(bx, bz) + 0.012;
      return new THREE.Vector3(bx, h, -bz);
    });
    const lineGeo = new THREE.BufferGeometry().setFromPoints(pts);
    const lineMat = new THREE.LineDashedMaterial({
      color: 0xc8a020,
      transparent: true,
      opacity: 0.25,
      dashSize: 0.1,
      gapSize: 0.06
    });
    const line = new THREE.Line(lineGeo, lineMat);
    line.computeLineDistances();
    terrainGroup.add(line);
    districtLines.push(line);
  });

  /* Cities & Coordinates with custom elevations matching relief displacement */
  const CITIES = {
    colombo:  { x:-1.744, z: 1.899, py: 0.25 + getHeightAt(-1.744, 1.899), name: 'Colombo', lat: 6.9271, lon: 79.8612, province: 'Western Province', district: 'Colombo District' },
    kandy:    { x:-0.199, z: 1.172, py: 0.25 + getHeightAt(-0.199, 1.172), name: 'Kandy', lat: 7.2906, lon: 80.6337, province: 'Central Province', district: 'Kandy District' },
    sigiriya: { x: 0.055, z:-0.161, py: 0.25 + getHeightAt(0.055, -0.161), name: 'Sigiriya', lat: 7.9570, lon: 80.7603, province: 'Central Province', district: 'Matale District' },
    ella:     { x: 0.626, z: 2.019, py: 0.25 + getHeightAt(0.626, 2.019), name: 'Ella', lat: 6.8722, lon: 81.0477, province: 'Uva Province', district: 'Badulla District' },
    yala:     { x: 1.374, z: 3.008, py: 0.25 + getHeightAt(1.374, 3.008), name: 'Yala', lat: 6.3690, lon: 81.5173, province: 'Southern Province', district: 'Hambantota District' },
    galle:    { x:-1.024, z: 3.646, py: 0.25 + getHeightAt(-1.024, 3.646), name: 'Galle Fort', lat: 6.0535, lon: 80.2176, province: 'Southern Province', district: 'Galle District' },
    trinco:   { x: 0.964, z:-1.422, py: 0.25 + getHeightAt(0.964, -1.422), name: 'Trincomalee', lat: 8.5873, lon: 81.2152, province: 'Eastern Province', district: 'Trincomalee District' },
    jaffna:   { x:-1.415, z:-3.570, py: 0.25 + getHeightAt(-1.415, -3.570), name: 'Jaffna', lat: 9.6615, lon: 80.0255, province: 'Northern Province', district: 'Jaffna District' }
  };

  const CITY_TO_PROVINCE = {
    colombo: 'western',
    kandy: 'central',
    sigiriya: 'central',
    ella: 'uva',
    yala: 'southern',
    galle: 'southern',
    trinco: 'eastern',
    jaffna: 'northern'
  };

  const PROVINCES = {
    northern: { name: 'Northern', x: -0.8, z: -2.3, py: 0.25 + getHeightAt(-0.8, -2.3) },
    eastern: { name: 'Eastern', x: 0.9, z: 0.1, py: 0.25 + getHeightAt(0.9, 0.1) },
    central: { name: 'Central', x: 0.0, z: 0.6, py: 0.25 + getHeightAt(0.0, 0.6) },
    western: { name: 'Western', x: -1.5, z: 1.8, py: 0.25 + getHeightAt(-1.5, 1.8) },
    southern: { name: 'Southern', x: 0.3, z: 3.2, py: 0.25 + getHeightAt(0.3, 3.2) },
    northCentral: { name: 'North Central', x: -0.1, z: -0.8, py: 0.25 + getHeightAt(-0.1, -0.8) },
    northWestern: { name: 'North Western', x: -1.1, z: 0.3, py: 0.25 + getHeightAt(-1.1, 0.3) },
    uva: { name: 'Uva', x: 0.6, z: 1.9, py: 0.25 + getHeightAt(0.6, 1.9) },
    sabaragamuwa: { name: 'Sabaragamuwa', x: -0.7, z: 2.1, py: 0.25 + getHeightAt(-0.7, 2.1) }
  };

  const pins = {};

  function buildMapPin(cityKey, cityData) {
    const group = new THREE.Group();
    const material = new THREE.MeshStandardMaterial({
      color: 0xe0b72c,
      emissive: 0xd4a820,
      emissiveIntensity: 0.8,
      metalness: 0.6,
      roughness: 0.25
    });

    const stem = new THREE.Mesh(new THREE.CylinderGeometry(0.02, 0.02, 0.40, 8), material);
    stem.position.y = cityData.py + 0.20;
    stem.castShadow = true;
    group.add(stem);

    const head = new THREE.Mesh(new THREE.SphereGeometry(0.08, 16, 16), material);
    head.position.y = cityData.py + 0.40;
    head.castShadow = true;
    group.add(head);

    // Inner ring
    const ringGeo = new THREE.RingGeometry(0.10, 0.16, 32);
    ringGeo.rotateX(-Math.PI / 2);
    const ring = new THREE.Mesh(ringGeo, new THREE.MeshBasicMaterial({
      color: 0xc8a020, transparent: true, opacity: 0.6, side: THREE.DoubleSide
    }));
    ring.position.y = cityData.py + 0.003;
    group.add(ring);

    // Outer pulse ring
    const outerRingGeo = new THREE.RingGeometry(0.20, 0.26, 32);
    outerRingGeo.rotateX(-Math.PI / 2);
    const outerRing = new THREE.Mesh(outerRingGeo, new THREE.MeshBasicMaterial({
      color: 0xc8a020, transparent: true, opacity: 0.25, side: THREE.DoubleSide
    }));
    outerRing.position.y = cityData.py + 0.002;
    group.add(outerRing);

    group.position.set(cityData.x, 0, cityData.z);
    group.scale.set(0, 0, 0); // Hide initially
    group.userData = { ring, outerRing, active: false };
    
    return group;
  }

  // Generate pins
  Object.entries(CITIES).forEach(([k, c]) => {
    const pin = buildMapPin(k, c);
    pins[k] = pin;
    terrainGroup.add(pin);
  });

  /* 3D Floating Province Labels Sprites */
  const provinceSprites = {};
  
  function create3DLabel(text, x, y, z, color = '#ffffff') {
    const canvas = document.createElement('canvas');
    canvas.width = 256;
    canvas.height = 64;
    const ctx = canvas.getContext('2d');
    ctx.fillStyle = 'rgba(0,0,0,0)';
    ctx.fillRect(0, 0, 256, 64);
    
    ctx.font = 'bold 24px Outfit, sans-serif';
    ctx.fillStyle = color;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.shadowColor = 'rgba(0,0,0,0.85)';
    ctx.shadowBlur = 6;
    ctx.fillText(text.toUpperCase(), 128, 32);
    
    const texture = new THREE.CanvasTexture(canvas);
    const material = new THREE.SpriteMaterial({ map: texture, transparent: true });
    const sprite = new THREE.Sprite(material);
    sprite.position.set(x, y, z);
    sprite.scale.set(1.5, 0.375, 1);
    return sprite;
  }

  function initProvinceLabels() {
    Object.entries(PROVINCES).forEach(([key, p]) => {
      const sprite = create3DLabel(p.name, p.x, p.py + 0.75, p.z, '#e0b72c');
      sprite.material.opacity = 0.45;
      sprite.scale.set(1.1, 0.275, 1);
      terrainGroup.add(sprite);
      provinceSprites[key] = sprite;
    });
  }
  initProvinceLabels();

  function highlightProvince(activeProvKey) {
    Object.entries(provinceSprites).forEach(([key, sprite]) => {
      if (key === activeProvKey) {
        gsap.to(sprite.scale, { x: 1.45, y: 0.36, duration: 0.6, ease: 'power2.out' });
        gsap.to(sprite.material, { opacity: 1.0, duration: 0.6 });
      } else {
        gsap.to(sprite.scale, { x: 1.1, y: 0.275, duration: 0.6, ease: 'power2.out' });
        gsap.to(sprite.material, { opacity: 0.35, duration: 0.6 });
      }
    });
  }

  /* Tooltip Projector System */
  let activeCityKey = null;
  const tempV = new THREE.Vector3();

  function updateProjectedTooltip() {
    if (!activeCityKey || !pins[activeCityKey]) {
      tooltipEl.style.display = 'none';
      return;
    }
    const pin = pins[activeCityKey];
    const cityData = CITIES[activeCityKey];

    // Project WebGL coordinates to 2D view screen
    tempV.set(pin.position.x, cityData.py + 0.55, pin.position.z);
    tempV.project(camera);

    const width = renderer.domElement.clientWidth;
    const height = renderer.domElement.clientHeight;
    
    const x = (tempV.x * 0.5 + 0.5) * width;
    const y = (tempV.y * -0.5 + 0.5) * height;

    tooltipEl.style.left = `${x}px`;
    tooltipEl.style.top = `${y}px`;
    tooltipEl.style.display = 'block';

    tooltipEl.querySelector('.tooltip-name').textContent = cityData.name;
    tooltipEl.querySelector('.tooltip-region').textContent = `${cityData.province} · ${cityData.district}`;
    tooltipEl.querySelector('.tooltip-latlon').textContent = `${Math.abs(cityData.lat).toFixed(4)}° N · ${cityData.lon.toFixed(4)}° E`;
  }

  /* cinematic Camera fly-to focus visualizer */
  let isAnimatingCamera = false;

  function focusOnCity(cityKey) {
    const city = CITIES[cityKey];
    if (!city) return;

    isAnimatingCamera = true;
    
    if (controls) {
      gsap.killTweensOf(camera.position);
      gsap.killTweensOf(controls.target);

      // Smoothly orbit and zoom onto focused city
      gsap.to(controls.target, {
        x: city.x,
        y: city.py,
        z: city.z,
        duration: 1.4,
        ease: 'power2.out'
      });

      gsap.to(camera.position, {
        x: city.x + 0.7,
        y: city.py + 2.8,
        z: city.z + 3.4,
        duration: 1.4,
        ease: 'power2.out',
        onUpdate: () => {
          controls.update();
        },
        onComplete: () => {
          isAnimatingCamera = false;
        }
      });
    } else {
      gsap.killTweensOf(camera.position);
      gsap.to(camera.position, {
        x: city.x,
        y: city.py + 4,
        z: city.z + 4.5,
        duration: 1.4,
        ease: 'power2.out',
        onUpdate: () => {
          camera.lookAt(city.x, city.py, city.z);
        },
        onComplete: () => {
          isAnimatingCamera = false;
        }
      });
    }
  }

  /* 3D Curved Route Drawing Visualizer System with flowing light particles */
  window.highlightMapRoute = function(cityKeys) {
    if (!cityKeys || cityKeys.length < 2) {
      if (activeRouteMesh) {
        scene.remove(activeRouteMesh);
        activeRouteMesh = null;
      }
      if (activeFlowParticle) {
        scene.remove(activeFlowParticle);
        activeFlowParticle = null;
      }
      activeCurve = null;
      return;
    }

    const routePoints = [];
    cityKeys.forEach(key => {
      const city = CITIES[key.toLowerCase()];
      if (city) {
        // Position slightly above the terrain surface
        routePoints.push(new THREE.Vector3(city.x, city.py + 0.12, city.z));
      }
    });

    if (routePoints.length < 2) return;

    if (activeRouteMesh) scene.remove(activeRouteMesh);
    if (activeFlowParticle) scene.remove(activeFlowParticle);

    // Create a smooth spline curved path
    activeCurve = new THREE.CatmullRomCurve3(routePoints);
    if (cityKeys.length > 3 && cityKeys[0] === cityKeys[cityKeys.length - 1]) {
      activeCurve.closed = true;
    }

    const curvePoints = activeCurve.getPoints(80);
    const routeGeometry = new THREE.BufferGeometry().setFromPoints(curvePoints);
    const routeMaterial = new THREE.LineBasicMaterial({
      color: 0xe0b72c, // Glowing Gold
      linewidth: 3,
      transparent: true,
      opacity: 0.8
    });

    activeRouteMesh = new THREE.Line(routeGeometry, routeMaterial);
    scene.add(activeRouteMesh);

    // Flowing glowing bead along route
    const pGeo = new THREE.SphereGeometry(0.065, 8, 8);
    const pMat = new THREE.MeshBasicMaterial({ color: 0xffea80 });
    activeFlowParticle = new THREE.Mesh(pGeo, pMat);
    scene.add(activeFlowParticle);
    flowProgress = 0;

    // Briefly pulse pins along the route
    cityKeys.forEach(key => {
      const pin = pins[key.toLowerCase()];
      if (pin) {
        gsap.to(pin.scale, { x: 1.25, y: 1.25, z: 1.25, duration: 0.35, yoyo: true, repeat: 1 });
      }
    });
  };

  /* Default visualizer route on page load */
  setTimeout(() => {
    window.highlightMapRoute(['colombo', 'kandy', 'sigiriya', 'trinco', 'ella', 'yala', 'galle', 'colombo']);
  }, 1500);

  /* Map Render Loop */
  let pulseTimer = 0;
  function mapAnimate() {
    requestAnimationFrame(mapAnimate);
    pulseTimer += 0.008;

    // Passive terrain yaw swing
    terrainGroup.rotation.y = Math.sin(pulseTimer * 0.25) * 0.05;

    // Animate active pins
    Object.values(pins).forEach(pin => {
      if (!pin.userData.active) return;
      const wave = (Math.sin(pulseTimer * 3.8) + 1) * 0.5;
      pin.userData.ring.material.opacity = 0.25 + wave * 0.5;
      pin.userData.ring.scale.setScalar(1 + wave * 0.35);
      
      pin.userData.outerRing.material.opacity = 0.05 + wave * 0.2;
      pin.userData.outerRing.scale.setScalar(1 + wave * 0.85);
    });

    // Animate flowing travel route particle
    if (activeFlowParticle && activeCurve) {
      flowProgress += 0.007; // flow speed
      if (flowProgress > 1.0) flowProgress = 0.0;
      const point = activeCurve.getPointAt(flowProgress);
      activeFlowParticle.position.copy(point);
    }

    if (controls) {
      controls.update();
    }

    renderer.render(scene, camera);
    updateProjectedTooltip();
  }
  mapAnimate();

  /* ScrollTrigger Navigation Sync (Desktop Only) */
  if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined' && window.innerWidth > 1024) {
    document.querySelectorAll('.city-panel').forEach(panel => {
      const cityKey = panel.dataset.city;
      const pin = pins[cityKey];
      if (!pin) return;

      const enterHandler = () => {
        panel.classList.add('active');
        pin.userData.active = true;
        activeCityKey = cityKey;
        
        gsap.to(pin.scale, { x: 1.15, y: 1.15, z: 1.15, duration: 0.65, ease: 'back.out(2.4)' });

        focusOnCity(cityKey);

        const provKey = CITY_TO_PROVINCE[cityKey];
        if (provKey) {
          highlightProvince(provKey);
        }

        // Highlight segment focusing on active city panel
        if (cityKey === 'colombo') highlightMapRoute(['colombo', 'galle']);
        else if (cityKey === 'galle') highlightMapRoute(['colombo', 'galle', 'yala']);
        else if (cityKey === 'yala') highlightMapRoute(['galle', 'yala', 'ella']);
        else if (cityKey === 'ella') highlightMapRoute(['yala', 'ella', 'kandy']);
        else if (cityKey === 'kandy') highlightMapRoute(['ella', 'kandy', 'sigiriya']);
        else if (cityKey === 'sigiriya') highlightMapRoute(['kandy', 'sigiriya', 'trinco']);
        else if (cityKey === 'trinco') highlightMapRoute(['sigiriya', 'trinco', 'jaffna']);
        else if (cityKey === 'jaffna') highlightMapRoute(['trinco', 'jaffna', 'colombo']);
      };

      const leaveHandler = () => {
        panel.classList.remove('active');
        pin.userData.active = false;
        if (activeCityKey === cityKey) activeCityKey = null;
        
        gsap.to(pin.scale, { x: 0, y: 0, z: 0, duration: 0.35, ease: 'power2.in' });
      };

      ScrollTrigger.create({
        trigger: panel,
        start: 'top 65%',
        end: 'bottom 35%',
        onEnter: enterHandler,
        onEnterBack: enterHandler,
        onLeave: leaveHandler,
        onLeaveBack: leaveHandler
      });
    });
  }

  /* Mobile Horizontal Scroll Activator (Touch viewports <= 1024px) */
  if (window.innerWidth <= 1024) {
    const citiesContainer = document.querySelector('.map-scroll-cities');
    if (citiesContainer) {
      let scrollTimeout;
      citiesContainer.addEventListener('scroll', () => {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
          const containerRect = citiesContainer.getBoundingClientRect();
          const containerCenter = containerRect.left + containerRect.width / 2;
          
          let closestPanel = null;
          let closestDist = Infinity;
          
          document.querySelectorAll('.city-panel').forEach(panel => {
            const rect = panel.getBoundingClientRect();
            const panelCenter = rect.left + rect.width / 2;
            const dist = Math.abs(panelCenter - containerCenter);
            if (dist < closestDist) {
              closestDist = dist;
              closestPanel = panel;
            }
          });
          
          if (closestPanel && closestPanel.dataset.city !== activeCityKey) {
            const cityKey = closestPanel.dataset.city;
            activeCityKey = cityKey;
            
            document.querySelectorAll('.city-panel').forEach(p => p.classList.remove('active'));
            closestPanel.classList.add('active');
            
            Object.keys(pins).forEach(k => {
              const pin = pins[k];
              if (k === cityKey) {
                pin.userData.active = true;
                gsap.to(pin.scale, { x: 1.15, y: 1.15, z: 1.15, duration: 0.65, ease: 'back.out(2.4)' });
              } else {
                pin.userData.active = false;
                gsap.to(pin.scale, { x: 0, y: 0, z: 0, duration: 0.35, ease: 'power2.in' });
              }
            });

            focusOnCity(cityKey);

            const provKey = CITY_TO_PROVINCE[cityKey];
            if (provKey) {
              highlightProvince(provKey);
            }
            
            if (cityKey === 'colombo') highlightMapRoute(['colombo', 'galle']);
            else if (cityKey === 'galle') highlightMapRoute(['colombo', 'galle', 'yala']);
            else if (cityKey === 'yala') highlightMapRoute(['galle', 'yala', 'ella']);
            else if (cityKey === 'ella') highlightMapRoute(['yala', 'ella', 'kandy']);
            else if (cityKey === 'kandy') highlightMapRoute(['ella', 'kandy', 'sigiriya']);
            else if (cityKey === 'sigiriya') highlightMapRoute(['kandy', 'sigiriya', 'trinco']);
            else if (cityKey === 'trinco') highlightMapRoute(['sigiriya', 'trinco', 'jaffna']);
            else if (cityKey === 'jaffna') highlightMapRoute(['trinco', 'jaffna', 'colombo']);
          }
        }, 80);
      });
      
      // Settle on colombo initially on mobile
      setTimeout(() => {
        const colomboPanel = document.querySelector('.city-panel[data-city="colombo"]');
        if (colomboPanel) {
          colomboPanel.classList.add('active');
          const colomboPin = pins['colombo'];
          if (colomboPin) {
            colomboPin.userData.active = true;
            gsap.to(colomboPin.scale, { x: 1.15, y: 1.15, z: 1.15, duration: 0.65 });
          }
          focusOnCity('colombo');
          highlightProvince('western');
        }
      }, 500);
    }
  }

  // Resize listener
  window.addEventListener('resize', () => {
    const w = stage.clientWidth;
    const h = stage.clientHeight;
    if (!w || !h) return;
    renderer.setSize(w, h);
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
  });
}
