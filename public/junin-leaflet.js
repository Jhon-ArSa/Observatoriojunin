const mapContainer = document.getElementById('junin-map');
if (typeof L === 'undefined') {
  const fallback = document.createElement('script');
  fallback.src = '/junin-map.js';
  document.body.append(fallback);
} else {
  fetch('/junin.geojson').then(response => {
    if (!response.ok) throw new Error('No se pudieron cargar los límites.');
    return response.json();
  }).then(data => {
    mapContainer.replaceChildren();
    const map = L.map(mapContainer, { scrollWheelZoom: false, zoomSnap: 0.25 });
    const streets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    document.querySelector('.terrain-legend').hidden = true;
    const tileNotice = document.createElement('p');
    tileNotice.className = 'map-tile-notice';
    tileNotice.hidden = true;
    tileNotice.textContent = 'No se pudo cargar el mapa de fondo. Comprueba tu conexión a internet.';
    document.querySelector('.map-info').append(tileNotice);
    let failedTiles = 0;
    streets.on('tileerror', () => { if (++failedTiles >= 3) tileNotice.hidden = false; });
    streets.on('tileload', () => { failedTiles = 0; tileNotice.hidden = true; });
    const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
      maxZoom: 19,
      attribution: 'Imágenes &copy; Esri y colaboradores'
    });
    L.control.layers({ 'Mapa territorial': streets, 'Vista satelital': satellite }).addTo(map);
    const provinceSelect = document.getElementById('map-province');
    const districtSelect = document.getElementById('map-district');
    const title = document.getElementById('map-name');
    const detail = document.getElementById('map-detail');
    const description = document.getElementById('signal-description');
    const categorySelect = document.getElementById('signal-category');
    const categories = { mineria: 'Minería', sociales: 'Sociales', agroindustria: 'Agroindustria' };
  const categoryByDistrict = {
    '120101': 'agroindustria', '120401': 'sociales', '120901': 'sociales',
    '120601': 'agroindustria', '120301': 'sociales', '120104': 'sociales',
    '120124': 'sociales', '120201': 'sociales', '120202': 'agroindustria',
    '120302': 'sociales', '120402': 'agroindustria', '120501': 'agroindustria',
    '120602': 'sociales', '120701': 'sociales', '120801': 'mineria', '120902': 'sociales'
  };
    const name = value => value.toLocaleLowerCase('es').replace(/(^|[\s-])\p{L}/gu, letter => letter.toLocaleUpperCase('es'));
    const provinces = [...new Set(data.features.map(f => f.properties.nombre_provincia))].sort((a,b) => a.localeCompare(b, 'es'));
    provinces.forEach(p => provinceSelect.add(new Option(name(p), p)));
    const maskPane = map.createPane('region-mask');
    maskPane.style.zIndex = '350';
    maskPane.style.pointerEvents = 'none';
    const world = [[-85, -180], [-85, 180], [85, 180], [85, -180]];
    const regionRings = data.features.flatMap(feature => {
      const polygons = feature.geometry.type === 'Polygon' ? [feature.geometry.coordinates] : feature.geometry.coordinates;
      return polygons.map(polygon => polygon[0].map(([lng, lat]) => [lat, lng]));
    });
    L.polygon([world, ...regionRings], {
      pane: 'region-mask', stroke: false, fillColor: '#123a33', fillOpacity: 1,
      fillRule: 'evenodd', interactive: false
    }).addTo(map);
    const districts = new Map();
    const boundaries = L.geoJSON(data, {
      style: { color: '#245b84', weight: 1.2, fillColor: '#73a8cd', fillOpacity: .15 },
      onEachFeature(feature, layer) {
        districts.set(feature.properties.ubigeo, layer);
        layer.bindTooltip(name(feature.properties.nombre), { sticky: true });
        layer.on('click', () => {
          provinceSelect.value = feature.properties.nombre_provincia;
          updateDistricts();
          districtSelect.value = feature.properties.ubigeo;
          updateSelection();
        });
      }
    }).addTo(map);
    const fullBounds = boundaries.getBounds();
    map.fitBounds(fullBounds, { padding: [15, 15] });
    function updateDistricts() {
      districtSelect.replaceChildren(new Option('Todos los distritos', ''));
      data.features.filter(f => f.properties.nombre_provincia === provinceSelect.value)
        .sort((a,b) => a.properties.nombre.localeCompare(b.properties.nombre, 'es'))
        .forEach(f => districtSelect.add(new Option(name(f.properties.nombre), f.properties.ubigeo)));
      districtSelect.disabled = !provinceSelect.value;
    }
    const markers = [];
    const examples = [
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
    (window.additionalDemoSignals || []).forEach(signal => {
      examples.push(signal);
      categoryByDistrict[signal.district] = signal.category;
    });
    examples.forEach(signal => {
      const feature = data.features.find(f => f.properties.ubigeo === signal.district);
      const district = districts.get(signal.district);
      if (!feature || !district) return;
      const category = categoryByDistrict[signal.district];
      const icon = L.divIcon({ className: 'map-star-icon', html: '<span aria-hidden="true"></span>', iconSize: [30, 30], iconAnchor: [15, 15] });
      const marker = L.marker(district.getBounds().getCenter(), { icon, title: 'Señal simulada: ' + signal.label, keyboard: true });
      marker.bindTooltip(signal.label);
      marker.on('click', () => {
        document.getElementById('signal-category-name').textContent = 'Señal simulada · ' + categories[category];
        document.getElementById('signal-title').textContent = signal.label;
        document.getElementById('signal-place').textContent = name(feature.properties.nombre) + ', ' + name(feature.properties.nombre_provincia);
        document.getElementById('signal-text').textContent = signal.description;
        description.hidden = false;
      });
      markers.push({ marker, feature, category });
    });
    function updateSelection() {
      description.hidden = true;
      const province = provinceSelect.value, district = districtSelect.value;
      boundaries.eachLayer(layer => {
        const props = layer.feature.properties;
        layer.setStyle({
          color: props.ubigeo === district ? '#c77d08' : '#245b84',
          weight: props.ubigeo === district ? 3 : 1.2,
          fillOpacity: props.ubigeo === district ? .32 : .12
        });
      });
      let count = 0;
      markers.forEach(({marker, feature, category}) => {
        const visible = (!province || feature.properties.nombre_provincia === province) && (!district || feature.properties.ubigeo === district) && (!categorySelect.value || categorySelect.value === category);
        if (visible) { marker.addTo(map); count++; } else { marker.remove(); }
        if (marker.getElement()) marker.getElement().dataset.category = category;
      });
      document.getElementById('signals-count').textContent = count + (count === 1 ? ' señal visible' : ' señales visibles') + ' en el mapa';
      document.getElementById('signals-empty').hidden = count > 0;
      const selected = districts.get(district);
      const provinceLayers = [...districts.values()].filter(layer => layer.feature.properties.nombre_provincia === province);
      if (selected) {
        title.textContent = name(selected.feature.properties.nombre);
        detail.textContent = 'Distrito · provincia de ' + name(province) + '. Consulta las cifras censales en la fuente INEI.';
        map.fitBounds(selected.getBounds(), { padding: [25,25], maxZoom: 12 });
      } else if (province) {
        title.textContent = name(province);
        detail.textContent = 'Provincia · ' + provinceLayers.length + ' distritos. Consulta las cifras censales en la fuente INEI.';
        map.fitBounds(L.featureGroup(provinceLayers).getBounds(), { padding: [20,20] });
      } else {
        title.textContent = 'Región Junín';
        detail.textContent = '9 provincias · 125 distritos';
        map.fitBounds(fullBounds, { padding: [15,15] });
      }
    }
    provinceSelect.addEventListener('change', () => { updateDistricts(); updateSelection(); });
    districtSelect.addEventListener('change', updateSelection);
    categorySelect.addEventListener('change', updateSelection);
    document.getElementById('map-reset').addEventListener('click', () => {
      provinceSelect.value = ''; categorySelect.value = ''; updateDistricts(); updateSelection();
    });
    updateSelection();
    if (typeof ResizeObserver !== 'undefined') new ResizeObserver(() => map.invalidateSize()).observe(mapContainer);
  }).catch(() => { mapContainer.textContent = 'No fue posible cargar el mapa. Actualiza la página para intentarlo de nuevo.'; });
}
