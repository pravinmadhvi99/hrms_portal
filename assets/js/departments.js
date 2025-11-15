// departments.js
const openDepartmentCreate = document.getElementById('openDepartmentCreate');
const departmentModal = document.getElementById('departmentModal');
const departmentForm = document.getElementById('departmentForm');
const departmentTableBody = document.querySelector('#departmentTable tbody');

function openDept() {
  departmentForm.reset();
  document.getElementById('departmentModalTitle').innerText = 'Add Department';
  departmentModal.style.display = 'flex';
}
function closeDepartmentModal(){ departmentModal.style.display='none' }
window.closeDepartmentModal = closeDepartmentModal;

if (openDepartmentCreate) openDepartmentCreate.addEventListener('click', openDept);
window.addEventListener('click', e => { if (e.target === departmentModal) closeDepartmentModal(); });

async function loadDepartments() {
  const res = await fetch('api.php?action=readDepartments');
  const data = await res.json();
  const tbody = departmentTableBody;
  tbody.innerHTML = '';
  if (!data.length) { tbody.innerHTML = '<tr><td colspan="4">No departments</td></tr>'; return; }
  data.forEach(d => {
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${d.id}</td><td>${escapeHTML(d.name)}</td><td>${escapeHTML(d.description||'')}</td>
      <td class="table-actions">
        <button onclick="editDepartment(${d.id})">✏️</button>
        <button onclick="deleteDepartment(${d.id})">🗑️</button>
      </td>`;
    tbody.appendChild(tr);
  });
}
function escapeHTML(s){ return (s===null||s===undefined)?'':String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;'); }

departmentForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(departmentForm);
  const id = fd.get('id');
  const action = id ? 'updateDepartment' : 'createDepartment';
  const res = await fetch('api.php?action='+action, { method:'POST', body: fd });
  const json = await res.json();
  alert(json.message || (json.success ? 'Saved' : 'Error'));
  if (json.success) { closeDepartmentModal(); loadDepartments(); }
});

window.editDepartment = async function(id){
  const res = await fetch('api.php?action=readOneDepartment&id='+id);
  const d = await res.json();
  departmentForm.id.value = d.id;
  departmentForm.name.value = d.name;
  departmentForm.description.value = d.description;
  document.getElementById('departmentModalTitle').innerText = 'Edit Department';
  departmentModal.style.display='flex';
}

window.deleteDepartment = async function(id){
  if (!confirm('Delete department?')) return;
  const res = await fetch('api.php?action=deleteDepartment&id='+id);
  const json = await res.json();
  alert(json.message || (json.success ? 'Deleted' : 'Error'));
  if (json.success) loadDepartments();
}

document.addEventListener('DOMContentLoaded', loadDepartments);
