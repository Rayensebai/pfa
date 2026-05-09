const API_BASE = '/php-mvc-project/public/api';
document.addEventListener('DOMContentLoaded', ()=>{
  const form = document.getElementById('signup-form');
  const msg = document.getElementById('signup-msg');
  form.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const fd = new FormData(form);
    const payload = {
      mail: fd.get('mail'), nom: fd.get('nom'), prenom: fd.get('prenom'),
      password: fd.get('password'), role: fd.get('role')
    };
    const res = await fetch(API_BASE + '/utilisateurs', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify(payload)});
    const j = await res.json();
    if (res.ok) { msg.textContent = 'Compte créé — connectez-vous.'; form.reset(); }
    else { msg.textContent = j.error || 'Erreur'; }
  });
});
