// Ejemplos ficticios para explorar filtros y ubicaciones del mapa.
window.additionalDemoSignals = [
  ...['120802','120803','120804','120805','120806','120807','120808','120809','120810','120405','120502','120703'].map((district, index) => ({
    district, category: 'mineria',
    label: ['Agua y entorno minero', 'Monitoreo ambiental', 'Diálogo territorial', 'Cuidado del suelo'][index % 4],
    description: 'Señal ficticia para practicar la revisión de inquietudes relacionadas con minería y territorio. No describe un hecho real.'
  })),
  ...['120107','120114','120117','120119','120121','120125','120203','120205','120210','120303','120304','120305','120403','120404','120503','120603','120604','120605','120702','120903'].map((district, index) => ({
    district, category: 'sociales',
    label: ['Acceso a salud', 'Agua y saneamiento', 'Educación comunitaria', 'Seguridad y transporte', 'Espacios públicos'][index % 5],
    description: 'Señal ficticia sobre necesidades de la comunidad, creada únicamente para probar el mapa y sus filtros.'
  })),
  ...['120105','120106','120108','120111','120112','120113','120120','120122','120126','120127','120128','120204','120206','120209','120211','120306','120406','120504','120606','120607','120608','120609','120704','120707','120904'].map((district, index) => ({
    district, category: 'agroindustria',
    label: ['Riego y cultivos', 'Comercialización de cosechas', 'Producción ganadera', 'Conectividad agrícola', 'Asistencia técnica rural'][index % 5],
    description: 'Señal ficticia sobre actividades agropecuarias y acceso a mercados, creada para probar la plataforma.'
  }))
];

const signalCategorySelect = document.getElementById('signal-category');
const signalFilterButtons = document.querySelectorAll('[data-signal-filter]');
function updateSignalFilterButtons() {
  signalFilterButtons.forEach(button => {
    button.setAttribute('aria-pressed', String(button.dataset.signalFilter === signalCategorySelect.value));
  });
}
signalFilterButtons.forEach(button => {
  button.addEventListener('click', () => {
    signalCategorySelect.value = button.dataset.signalFilter;
    signalCategorySelect.dispatchEvent(new Event('change'));
    updateSignalFilterButtons();
  });
});
signalCategorySelect.addEventListener('change', updateSignalFilterButtons);
document.getElementById('map-reset').addEventListener('click', () => queueMicrotask(updateSignalFilterButtons));
