console.log("Aktualitates JS darbojas!");

let edit = false;
let ckEditor = null;

ClassicEditor
  .create(document.querySelector('#pilns_apraksts_editor'), {
    toolbar: ['heading', '|', 'bold', 'italic', 'underline', '|',
              'bulletedList', 'numberedList', '|', 'link', 'blockQuote', '|',
              'undo', 'redo'],
    placeholder: 'Ievadiet pilno aprakstu...',
  })
  .then(editor => {
    ckEditor = editor;
  })
  .catch(err => {
    console.error('CKEditor inicializācijas kļūda:', err);
  });

document.querySelector('#new-btn').addEventListener('click', showModal);
document.querySelector('#closeModalBtn').addEventListener('click', hideModal);
document.addEventListener('click', handleTableClick);
document.querySelector('#pieteikumuForma').addEventListener('submit', handleFormSubmit);

document.querySelector('#cancelDelete').addEventListener('click', () => {
  document.querySelector('#deleteModal').style.display = 'none';
});

document.querySelector('#confirmDelete').addEventListener('click', async (e) => {
  const id = e.target.getAttribute('data-id');
  if (id) {
    await deletePieteikums(id);
    await fetchPieteikumi();
    document.querySelector('#deleteModal').style.display = 'none';
  }
});

document.querySelector('#attela_augsupielade').addEventListener('change', function () {
  const file = this.files[0];
  const wrap = document.querySelector('#imagePreviewWrap');
  const preview = document.querySelector('#imagePreview');
  const label = document.querySelector('#currentImageLabel');

  if (file) {
    const reader = new FileReader();
    reader.onload = (e) => {
      preview.src = e.target.result;
      label.textContent = file.name;
      wrap.style.display = 'block';
    };
    reader.readAsDataURL(file);
  } else {
    wrap.style.display = 'none';
  }
});

fetchPieteikumi();

function showModal() {
  document.querySelector('#modal-admin').style.display = 'flex';
}

function hideModal() {
  document.querySelector('#modal-admin').style.display = 'none';
  document.querySelector('#virsraksts').value = '';
  document.querySelector('#iss_apraksts').value = '';
  document.querySelector('#statuss').value = 'melnraksts';
  document.querySelector('#piet_ID').value = '';
  document.querySelector('#attela_augsupielade').value = '';
  document.querySelector('#imagePreviewWrap').style.display = 'none';
  document.querySelector('#currentImageLabel').textContent = '';
  document.querySelector('#formError').style.display = 'none';
  document.querySelector('#modalTitle').textContent = 'Pievienot aktualitāti';

  if (ckEditor) {
    ckEditor.setData('');
  }

  edit = false;
}

async function fetchPieteikumi() {
  try {
    const response = await fetch('api/aktualitates-api.php');
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    const pieteikumi = await response.json();

    let template = '';
    pieteikumi.forEach(p => {
      const imgHtml = p.attels
        ? `<img src="${p.attels}" alt="attēls" style="width:50px;height:35px;object-fit:cover;border-radius:4px;">`
        : '<span style="color:#aaa;">—</span>';

      template += `
        <tr data-id="${p.aktualitates_id}">
          <td>${p.aktualitates_id}</td>
          <td>${p.virsraksts}</td>
          <td>${imgHtml}</td>
          <td>${p.autors ?? '—'}</td>
          <td>${p.statuss}</span></td>
          <td>${formatDate(p.datums)}</td>
          <td>
            <a class="pieteikums-item btn-edit" title="Rediģēt"><i class="fa fa-edit"></i></a>
            <a class="pieteikums-delete btn-delete" title="Dzēst"><i class="fa fa-trash"></i></a>
          </td>
        </tr>`;
    });
    document.querySelector('#pieteikumi').innerHTML = template;
  } catch (err) {
    console.error('fetchPieteikumi kļūda:', err);
    showTableError('Neizdevās ielādēt datus! Pārbaudiet savienojumu un mēģiniet vēlreiz.');
  }
}

async function handleTableClick(e) {
  const editBtn = e.target.closest('.pieteikums-item');
  const deleteBtn = e.target.closest('.pieteikums-delete');

  if (editBtn) {
    e.preventDefault();
    const id = editBtn.closest('tr').getAttribute('data-id');
    await editPieteikums(id);
  }

  if (deleteBtn) {
    e.preventDefault();
    const id = deleteBtn.closest('tr').getAttribute('data-id');
    await deletePieteikumsModal(id);
  }
}

async function editPieteikums(id) {
  try {
    const response = await fetch(`api/aktualitates-api.php?id=${id}`);
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    const p = await response.json();

    document.querySelector('#virsraksts').value = p.virsraksts;
    document.querySelector('#iss_apraksts').value = p.iss_apraksts;
    document.querySelector('#statuss').value = p.statuss;
    document.querySelector('#piet_ID').value = p.aktualitates_id;
    document.querySelector('#modalTitle').textContent = 'Rediģēt aktualitāti';

    if (ckEditor) {
      ckEditor.setData(p.pilns_apraksts || '');
    }

    if (p.attels) {
      document.querySelector('#imagePreview').src = p.attels;
      document.querySelector('#currentImageLabel').textContent = 'Pašreizējais attēls: ' + p.attels;
      document.querySelector('#imagePreviewWrap').style.display = 'block';
    }

    edit = true;
    showModal();
  } catch (err) {
    console.error('editPieteikums kļūda:', err);
    alert('Neizdevās ielādēt aktualitāti! Mēģiniet vēlreiz.');
  }
}

async function handleFormSubmit(e) {
  e.preventDefault();

  const errorBox = document.querySelector('#formError');
  errorBox.style.display = 'none';

  const pilnsApraksts = ckEditor ? ckEditor.getData() : '';

  if (!pilnsApraksts.trim()) {
    errorBox.textContent = 'Lūdzu, aizpildiet pilno aprakstu!';
    errorBox.style.display = 'block';
    return;
  }

  const id = document.querySelector('#piet_ID').value;
  const fileInput = document.querySelector('#attela_augsupielade');


  if (!edit && fileInput.files.length === 0) {
    errorBox.textContent = 'Lūdzu, augšupielādējiet titulbildi!';
    errorBox.style.display = 'block';
    return;
  }

  const formData = new FormData();
  formData.append('virsraksts', document.querySelector('#virsraksts').value);
  formData.append('iss_apraksts', document.querySelector('#iss_apraksts').value);
  formData.append('pilns_apraksts', pilnsApraksts);
  formData.append('statuss', document.querySelector('#statuss').value);

  if (fileInput.files.length > 0) {
    formData.append('attela_augsupielade', fileInput.files[0]);
  }


  const url = edit
    ? `api/aktualitates-api.php?id=${id}&_method=PUT`
    : 'api/aktualitates-api.php';

  const submitBtn = document.querySelector('#pieteikumuForma button[type="submit"]');
  submitBtn.disabled = true;
  submitBtn.textContent = 'Saglabā...';

  try {
    const response = await fetch(url, {
      method: 'POST',
      body: formData

    });

    const result = await response.json();

    if (!response.ok) {
      errorBox.textContent = result.error || 'Kļūda saglabājot datus.';
      errorBox.style.display = 'block';
      return;
    }

    hideModal();
    await fetchPieteikumi();
  } catch (err) {
    console.error('handleFormSubmit kļūda:', err);
    if (!navigator.onLine) {
      errorBox.textContent = 'Nav interneta savienojuma. Pārbaudiet tīklu un mēģiniet vēlreiz.';
    } else {
      errorBox.textContent = 'Neizdevās saglabāt. Mēģiniet vēlreiz.';
    }
    errorBox.style.display = 'block';
  } finally {
    submitBtn.disabled = false;
    submitBtn.innerHTML = 'Saglabāt';
  }
}

async function deletePieteikumsModal(id) {
  try {
    const response = await fetch(`api/aktualitates-api.php?id=${id}`);
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    const p = await response.json();
    document.querySelector('#deleteMessage span').textContent = p.virsraksts;
    document.querySelector('#confirmDelete').setAttribute('data-id', id);
    document.querySelector('#deleteModal').style.display = 'flex';
  } catch (err) {
    console.error('deletePieteikumsModal kļūda:', err);
    alert('Neizdevās ielādēt aktualitāti!');
  }
}

async function deletePieteikums(id) {
  try {
    const response = await fetch(`api/aktualitates-api.php?id=${id}`, { method: 'DELETE' });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
  } catch (err) {
    console.error('deletePieteikums kļūda:', err);
    alert('Neizdevās dzēst aktualitāti! Mēģiniet vēlreiz.');
  }
}

function formatDate(date) {
  return new Date(date).toLocaleString('lv-LV');
}

function showTableError(msg) {
  document.querySelector('#pieteikumi').innerHTML =
    `<tr><td colspan="7" style="text-align:center;color:#c0392b;padding:20px;">${msg}</td></tr>`;
}