const container = document.getElementById('junin-map');
const provinceSelect = document.getElementById('map-province');
const districtSelect = document.getElementById('map-district');
const title = document.getElementById('map-name');
const detail = document.getElementById('map-detail');
const ns = 'http://www.w3.org/2000/svg';

fetch('/junin.geojson').then(response => {
  if (!response.ok) throw new Error('No se pudo cargar el mapa');
  return response.json();
}).then(data => {
  const features = data.features;
  const provinces = [...new Set(features.map(f => f.properties.nombre_provincia))].sort((a,b) => a.localeCompare(b, 'es'));
  const name = value => value.toLocaleLowerCase('es').replace(/(^|[\s-])\p{L}/gu, letter => letter.toLocaleUpperCase('es'));
  provinces.forEach(p => provinceSelect.add(new Option(name(p), p)));
  let minX = Infinity, maxX = -Infinity, minY = Infinity, maxY = -Infinity;
  function points(coordinates) {
    if (typeof coordinates[0] === 'number') {
      minX = Math.min(minX, coordinates[0]); maxX = Math.max(maxX, coordinates[0]);
      minY = Math.min(minY, coordinates[1]); maxY = Math.max(maxY, coordinates[1]);
    } else coordinates.forEach(points);
  }
  features.forEach(f => points(f.geometry.coordinates));
  const scale = Math.min(730 / (maxX-minX), 480 / (maxY-minY));
  const project = ([x,y]) => [(x-minX)*scale+20, (maxY-y)*scale+20];
  const svg = document.createElementNS(ns,'svg');
  svg.setAttribute('viewBox', `0 0 ${(maxX-minX)*scale+40} ${(maxY-minY)*scale+40}`);
  svg.setAttribute('preserveAspectRatio', 'xMidYMid meet');
  svg.setAttribute('role','group'); svg.setAttribute('aria-label','Mapa interactivo de distritos de Junín');
  const definitions = document.createElementNS(ns, 'defs');
  const terrainGradient = document.createElementNS(ns, 'linearGradient');
  terrainGradient.id = 'terrain-gradient';
  terrainGradient.setAttribute('gradientUnits', 'userSpaceOnUse');
  terrainGradient.setAttribute('x1', '20');
  terrainGradient.setAttribute('x2', String((maxX - minX) * scale + 20));
  [['0%', '#b5c6cb'], ['42%', '#b5c6cb'], ['72%', '#89bea9'], ['100%', '#68a88c']].forEach(([offset, color]) => {
    const stop = document.createElementNS(ns, 'stop');
    stop.setAttribute('offset', offset);
    stop.setAttribute('stop-color', color);
    terrainGradient.append(stop);
  });
  definitions.append(terrainGradient);
  svg.append(definitions);
  const paths = [];
  features.forEach((feature) => {
    const polygons = feature.geometry.type === 'Polygon' ? [feature.geometry.coordinates] : feature.geometry.coordinates;
    const path = document.createElementNS(ns,'path');
    path.setAttribute('d',polygons.flatMap(polygon => polygon.map(ring => ring.map((coord,i) => {
      const [x,y]=project(coord); return `${i?'L':'M'}${x.toFixed(2)},${y.toFixed(2)}`;
    }).join(' ')+' Z')).join(' '));
    path.setAttribute('fill-rule','evenodd');
    path.setAttribute('tabindex','0'); path.setAttribute('role','button');
    path.setAttribute('aria-label',`${name(feature.properties.nombre)}, provincia de ${name(feature.properties.nombre_provincia)}`);
    const tooltip = document.createElementNS(ns,'title'); tooltip.textContent=path.getAttribute('aria-label'); path.append(tooltip);
    function choose(){provinceSelect.value=feature.properties.nombre_provincia; updateDistricts(); districtSelect.value=feature.properties.ubigeo; render();}
    path.addEventListener('click',choose); path.addEventListener('keydown', e => {if(e.key==='Enter'||e.key===' '){e.preventDefault();choose();}});
    svg.append(path); paths.push([path,feature]);
  });
  container.replaceChildren(svg);
  const simulations = [
    {district:'120101', label:'Ganadería y territorio', description:'Ejemplo de preocupación por la ubicación del ganado en zonas de pastoreo.'},
    {district:'120401', label:'Agua para la comunidad', description:'Ejemplo de inquietud sobre la disponibilidad de agua.'},
    {district:'120901', label:'Acceso a servicios', description:'Ejemplo de necesidad de mejorar los servicios locales.'},
    {district:'120601', label:'Producción agrícola', description:'Ejemplo sobre dificultades para comercializar productos agrícolas.'},
    {district:'120301', label:'Transporte y conectividad', description:'Ejemplo sobre acceso y transporte entre localidades.'},
    {district:'120104', label:'Caminos rurales', description:'Ejemplo ficticio sobre dificultades de tránsito durante la temporada de lluvias.'},
    {district:'120124', label:'Acceso a salud', description:'Ejemplo ficticio sobre el traslado de familias hacia un centro de salud.'},
    {district:'120201', label:'Gestión de residuos', description:'Ejemplo ficticio sobre la recolección de residuos en una zona urbana.'},
    {district:'120202', label:'Riego para cultivos', description:'Ejemplo ficticio sobre la distribución de agua para parcelas agrícolas.'},
    {district:'120302', label:'Protección de quebradas', description:'Ejemplo ficticio sobre la conservación de una quebrada cercana a viviendas.'},
    {district:'120402', label:'Comercialización agrícola', description:'Ejemplo ficticio sobre dificultades para transportar productos al mercado.'},
    {district:'120501', label:'Pastos y ganadería', description:'Ejemplo ficticio sobre la disponibilidad de pastos para el ganado.'},
    {district:'120602', label:'Agua para consumo', description:'Ejemplo ficticio sobre la continuidad del servicio de agua en una comunidad.'},
    {district:'120701', label:'Espacios para jóvenes', description:'Ejemplo ficticio sobre la necesidad de espacios educativos y recreativos.'},
    {district:'120801', label:'Entorno minero y ambiente', description:'Ejemplo ficticio sobre inquietudes ambientales relacionadas con la actividad minera.'},
    {district:'120902', label:'Seguridad vial', description:'Ejemplo ficticio sobre el tránsito peatonal cerca de una institución educativa.'}
  ];
  const categorySelect = document.getElementById('signal-category');
  const categoryNames = { mineria: 'Minería', sociales: 'Sociales', agroindustria: 'Agroindustria' };
  const categoryByDistrict = {
    '120101': 'agroindustria', '120401': 'sociales', '120901': 'sociales',
    '120601': 'agroindustria', '120301': 'sociales', '120104': 'sociales',
    '120124': 'sociales', '120201': 'sociales', '120202': 'agroindustria',
    '120302': 'sociales', '120402': 'agroindustria', '120501': 'agroindustria',
    '120602': 'sociales', '120701': 'sociales', '120801': 'mineria', '120902': 'sociales'
  };
  (window.additionalDemoSignals || []).forEach(signal => {
    simulations.push(signal);
    categoryByDistrict[signal.district] = signal.category;
  });
  const markers = [];
  simulations.forEach(signal => {
    const category = categoryByDistrict[signal.district];
    const entry = paths.find(([, feature]) => feature.properties.ubigeo === signal.district);
    if (!entry) return;
    const [path, feature] = entry;
    const box = path.getBBox();
    const marker = document.createElementNS(ns, 'circle');
    const centerX = box.x + box.width / 2, centerY = box.y + box.height / 2;
    marker.setAttribute('cx', centerX);
    marker.setAttribute('cy', centerY);
    marker.setAttribute('r', '4');
    marker.setAttribute('class', 'signal-marker');
    marker.dataset.category = category;
    marker.setAttribute('tabindex', '0');
    marker.setAttribute('role', 'button');
    marker.setAttribute('aria-label', `Señal simulada: ${signal.label}, ${name(feature.properties.nombre)}`);
    const markerTitle = document.createElementNS(ns, 'title');
    markerTitle.textContent = `Señal simulada: ${signal.label}`;
    marker.append(markerTitle);
    function selectSignal() {
      markers.forEach(([otherMarker]) => otherMarker.classList.remove('is-active'));
      marker.classList.add('is-active');
      const description = document.getElementById('signal-description');
      document.getElementById('signal-category-name').textContent = `Señal simulada · ${categoryNames[category]}`;
      document.getElementById('signal-title').textContent = signal.label;
      document.getElementById('signal-place').textContent = `${name(feature.properties.nombre)}, ${name(feature.properties.nombre_provincia)}`;
      document.getElementById('signal-text').textContent = signal.description;
      description.hidden = false;
    }
    marker.addEventListener('click', selectSignal);
    marker.addEventListener('keydown', event => {
      if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); selectSignal(); }
    });
    svg.append(marker);
    markers.push([marker, feature, category]);
  });
  function updateDistricts() {
    districtSelect.replaceChildren(new Option('Todos los distritos',''));
    const districts=features.filter(f=>f.properties.nombre_provincia===provinceSelect.value).sort((a,b)=>a.properties.nombre.localeCompare(b.properties.nombre,'es'));
    districts.forEach(f=>districtSelect.add(new Option(name(f.properties.nombre),f.properties.ubigeo)));
    districtSelect.disabled=!provinceSelect.value;
  }
  function render(){
    document.getElementById('signal-description').hidden = true;
    const province=provinceSelect.value, district=districtSelect.value;
    paths.forEach(([path,f])=>{
      path.classList.toggle('dimmed',!!province && f.properties.nombre_provincia!==province);
      path.classList.toggle('selected',district===f.properties.ubigeo);
      path.classList.toggle('in-province',!!province && f.properties.nombre_provincia===province);
    });
    let count = 0;
    markers.forEach(([marker, feature, category]) => {
      const visible = (!province || feature.properties.nombre_provincia === province) && (!district || feature.properties.ubigeo === district) && (!categorySelect.value || categorySelect.value === category);
      marker.style.display = visible ? '' : 'none';
      marker.classList.remove('is-active');
      if (visible) count++;
    });
    document.getElementById('signals-count').textContent = `${count} ${count === 1 ? 'señal visible' : 'señales visibles'} en el mapa`;
    document.getElementById('signals-empty').hidden = count > 0;
    const selected=features.find(f=>f.properties.ubigeo===district);
    title.textContent=selected?name(selected.properties.nombre):province?name(province):'Región Junín';
    detail.textContent=selected?`Distrito · provincia de ${name(province)}`:province?`Provincia · ${features.filter(f=>f.properties.nombre_provincia===province).length} distritos`:`9 provincias · ${features.length} distritos`;
    const visible=paths.filter(([p,f])=>!province || f.properties.nombre_provincia===province);
    const target=selected?paths.find(([p,f])=>f.properties.ubigeo===district):null;
    const boxes=(target?[target]:visible).map(([p])=>p.getBBox());
    const x=Math.min(...boxes.map(b=>b.x)), y=Math.min(...boxes.map(b=>b.y));
    const right=Math.max(...boxes.map(b=>b.x+b.width)), bottom=Math.max(...boxes.map(b=>b.y+b.height));
    const padding = selected ? 25 : 20;
    const viewWidth = right - x + padding * 2;
    const viewHeight = bottom - y + padding * 2;
    svg.setAttribute('viewBox', `${x-padding} ${y-padding} ${viewWidth} ${viewHeight}`);
    svg.style.aspectRatio = `${viewWidth} / ${viewHeight}`;
  }
  provinceSelect.addEventListener('change',()=>{updateDistricts();render();});
  districtSelect.addEventListener('change',render);
  categorySelect.addEventListener('change', render);
  document.getElementById('map-reset').addEventListener('click',()=>{provinceSelect.value='';categorySelect.value='';updateDistricts();render();});
  render();
}).catch(()=>{container.textContent='No fue posible cargar el mapa. Actualiza la página para intentarlo de nuevo.';});
