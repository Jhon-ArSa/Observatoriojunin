const form = document.querySelector('#survey');
const steps = [...form.querySelectorAll('.step')];
const select = id => document.getElementById(id);
let index = Math.max(0, steps.findIndex(step => [...step.querySelectorAll('[name]')].some(el => el.name.replace('[]','') === firstError)));
function display() {
  steps.forEach((step,i) => { step.hidden = i !== index; document.querySelectorAll('#steps li')[i].classList.toggle('current',i === index); });
  select('prev').hidden = index === 0; select('next').hidden = index === steps.length-1; select('submit').hidden = !select('next').hidden;
}
function updateDistrict(prefix, initial) {
  const district = select(prefix+'distrito');
  district.replaceChildren(new Option('Selecciona un distrito',''));
  for (const name of territories[select(prefix+'provincia').value] || []) district.add(new Option(name,name));
  district.value = initial || '';
}
for (const prefix of ['', 'res_']) {
  updateDistrict(prefix,select(prefix+'distrito').dataset.old);
  select(prefix+'provincia').onchange = () => updateDistrict(prefix,'');
}
function conditionals() {
  for (const box of form.querySelectorAll('.other')) {
    const field = box.closest('.field');
    const active = [...field.querySelectorAll('option:checked,input[type=checkbox]:checked')].some(el => ['Otros','Otro'].includes(el.value));
    box.hidden = !active; box.firstElementChild.disabled = !active; box.firstElementChild.required = active;
  }
  const checks = [...form.querySelectorAll('[name="afectados[]"]')];
  checks[0].setCustomValidity(checks.some(el=>el.checked)?'':'Selecciona al menos una opción.');
  select('contact-tip').hidden = select('conversar').value !== 'Sí' || !!(select('whatsapp').value || select('email').value);
}
form.addEventListener('input',conditionals);
select('next').onclick=()=>{const bad=steps[index].querySelector(':invalid');if(bad){bad.reportValidity();return;}index++;display();form.scrollIntoView();};
select('prev').onclick=()=>{index--;display();form.scrollIntoView();};
select('clear').onclick=()=>{if(confirm('¿Borrar todas tus respuestas?'))location.assign('/participar');};
form.addEventListener('submit',e=>{if(index<steps.length-1){e.preventDefault();select('next').click();}});
conditionals(); display();
