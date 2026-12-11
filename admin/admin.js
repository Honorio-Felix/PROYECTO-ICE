(() => {
  const cfg = window.ICE_ADMIN_CONFIG;
  if (!cfg) return;
  const $ = (s) => document.querySelector(s);
  const head = $('#tableHead'), body = $('#tableBody'), editor = $('#editor');
  const form = $('#recordForm'), notice = $('#notice');
  let records = [], editingId = null;

  const esc = (v) => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const endpoint = (id) => `${cfg.apiUrl}?modulo=${encodeURIComponent(cfg.endpoint)}${id ? `&id=${encodeURIComponent(id)}` : ''}`;

  function showNotice(message, ok=false) {
    notice.textContent = message;
    notice.className = `mb-5 rounded-xl border px-4 py-3 text-sm ${ok ? 'border-ice-jade/30 bg-ice-jade/10 text-ice-night' : 'border-red-200 bg-red-50 text-red-700'}`;
    notice.classList.remove('hidden');
  }
  async function request(url, options={}) {
    const headers = {'Accept':'application/json', ...(options.headers || {})};
    if (options.body) {
      headers['Content-Type'] = 'application/json';
      headers['X-CSRF-Token'] = cfg.csrf;
    }
    const response = await fetch(url, {...options, headers, credentials:'same-origin'});
    let data;
    try { data = await response.json(); } catch (_) { throw new Error('El servidor devolvió una respuesta no válida.'); }
    if (!response.ok || data.estado === false) throw new Error(data.mensaje || `Error HTTP ${response.status}`);
    return data;
  }
  function renderTable() {
    head.innerHTML = Object.entries(cfg.columns).map(([,label]) => `<th class="px-4 py-3 font-semibold">${esc(label)}</th>`).join('') + '<th class="px-4 py-3 text-right">Acciones</th>';
    if (!records.length) {
      body.innerHTML = `<tr><td colspan="${Object.keys(cfg.columns).length+1}" class="px-5 py-10 text-center text-slate-500">No hay registros para mostrar.</td></tr>`;
      return;
    }
    body.innerHTML = records.map(row => `<tr class="hover:bg-slate-50">${Object.keys(cfg.columns).map(key => `<td class="max-w-xs px-4 py-3 align-top text-slate-600">${esc(row[key] ?? '—')}</td>`).join('')}<td class="whitespace-nowrap px-4 py-3 text-right"><button data-edit="${esc(row[cfg.id])}" class="mr-3 font-semibold text-ice-blue hover:underline">Editar</button><button data-delete="${esc(row[cfg.id])}" class="font-semibold text-red-600 hover:underline">Eliminar</button></td></tr>`).join('');
  }
  async function load() {
    body.innerHTML = `<tr><td colspan="${Object.keys(cfg.columns).length+1}" class="p-5 text-slate-500">Cargando...</td></tr>`;
    try {
      const data = await request(endpoint());
      records = Array.isArray(data.datos) ? data.datos : [];
      renderTable();
    } catch (e) {
      body.innerHTML = `<tr><td class="p-5 text-red-600">${esc(e.message)}</td></tr>`;
      showNotice(e.message);
    }
  }
  function fieldMarkup(field, value='') {
    const required = field.required ? 'required' : '';
    const maxlength = field.maxlength ? `maxlength="${field.maxlength}"` : '';
    const common = `name="${esc(field.name)}" id="f_${esc(field.name)}" ${required} ${maxlength} class="w-full rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-ice-blue focus:ring-4 focus:ring-ice-blue/10"`;
    if (field.type === 'textarea') return `<textarea ${common} rows="3" placeholder="${esc(field.label)}">${esc(value ?? '')}</textarea>`;
    if (field.type === 'select') return `<select ${common}>${(field.options || []).map(v => `<option value="${esc(v)}" ${String(value)===v?'selected':''}>${esc(v)}</option>`).join('')}</select>`;
    return `<input ${common} type="${esc(field.type || 'text')}" value="${esc(value ?? '')}" ${field.type==='number'?'min="1"':''} placeholder="${esc(field.label)}">`;
  }
  function openEditor(record=null) {
    editingId = record ? record[cfg.id] : null;
    $('#editorTitle').textContent = editingId ? 'Editar registro' : 'Nuevo registro';
    form.innerHTML = cfg.fields.map(field => `<label class="block text-sm font-semibold text-slate-700">${esc(field.label)}${field.required?' *':''}<span class="mt-2 block">${fieldMarkup(field, record ? record[field.name] : (field.type==='select'?field.options?.[0]:''))}</span></label>`).join('') +
      `<div class="flex flex-wrap gap-3 sm:col-span-2"><button type="submit" class="rounded-xl bg-ice-blue px-5 py-3 text-sm font-bold text-white hover:bg-ice-night">${editingId?'Guardar cambios':'Crear registro'}</button><button type="button" id="cancelForm" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600">Cancelar</button></div>`;
    editor.classList.remove('hidden');
    $('#cancelForm').addEventListener('click', closeEditor);
    editor.scrollIntoView({behavior:'smooth',block:'start'});
  }
  function closeEditor() { editor.classList.add('hidden'); form.reset(); editingId=null; }
  $('#newRecord').addEventListener('click', () => openEditor());
  $('#closeEditor').addEventListener('click', closeEditor);
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const payload = {};
    for (const field of cfg.fields) {
      const input = form.elements[field.name];
      if (!input) continue;
      const value = input.value.trim();
      if (field.type === 'number' && value !== '') payload[field.name] = Number(value);
      else {
        const nullable = ['brochure','horas','observaciones'].includes(field.name);
        payload[field.name] = value === '' ? (nullable ? null : '') : value;
      }
    }
    // Estados se exigen únicamente al actualizar según las reglas de la API.
    if (!editingId) {
      if (cfg.endpoint === 'solicitudes') delete payload.estado;
      if (cfg.endpoint === 'matriculas') delete payload.estado;
    }
    try {
      const data = await request(endpoint(editingId), {method: editingId ? 'PUT':'POST', body:JSON.stringify(payload)});
      showNotice(data.mensaje || 'Operación realizada correctamente.', true);
      closeEditor();
      await load();
    } catch (e) { showNotice(e.message); }
  });
  body.addEventListener('click', async (event) => {
    const edit = event.target.closest('[data-edit]');
    const del = event.target.closest('[data-delete]');
    if (edit) {
      const row = records.find(r => String(r[cfg.id]) === edit.dataset.edit);
      if (row) openEditor(row);
    }
    if (del) {
      const id = del.dataset.delete;
      if (!window.confirm('¿Seguro que deseas eliminar este registro? Esta acción no se puede deshacer.')) return;
      try {
        const data = await request(endpoint(id), {method:'DELETE', headers:{'X-CSRF-Token':cfg.csrf}});
        showNotice(data.mensaje || 'Registro eliminado.', true);
        await load();
      } catch (e) { showNotice(e.message); }
    }
  });
  load();
})();
