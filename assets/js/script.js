// script.js (employees)
const employeeModal = document.getElementById('employeeModal');
const openEmployeeCreate = document.getElementById('openEmployeeCreate');
const employeeForm = document.getElementById('employeeForm');
const employeeTableBody = document.querySelector('#employeeTable tbody');

function escapeHTML(s){ return (s===null||s===undefined)?'':String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;'); }

if (openEmployeeCreate) openEmployeeCreate.addEventListener('click', ()=> {
  employeeForm.reset();
  document.getElementById('employeeModalTitle').innerText = 'Add Employee';
  employeeModal.style.display = 'flex';
});

window.closeEmployeeModal = function(){ employeeModal.style.display='none'; }
window.addEventListener('click', e => { if (e.target === employeeModal) employeeModal.style.display='none'; });

async function loadEmployees(){
  const res = await fetch('api.php?action=read');
  const data = await res.json();
  employeeTableBody.innerHTML = '';
  if (!data.length) { employeeTableBody.innerHTML = '<tr><td colspan="6">No employees</td></tr>'; return; }
  data.forEach(emp=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${emp.id}</td><td>${escapeHTML(emp.name)}</td><td>${escapeHTML(emp.email)}</td><td>${escapeHTML(emp.department_name||'')}</td><td>${escapeHTML(emp.position||'')}</td>
      <td class="table-actions">
        <button onclick="editEmployee(${emp.id})">✏️</button>
        <button onclick="deleteEmployee(${emp.id})">🗑️</button>
      </td>`;
    employeeTableBody.appendChild(tr);
  });
}

employeeForm.addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData(employeeForm);
  const action = fd.get('id') ? 'updateEmployee' : 'createEmployee';
  const res = await fetch('api.php?action='+action, { method:'POST', body: fd });
  const json = await res.json();
  alert(json.message || (json.success ? 'Saved' : 'Error'));
  if (json.success) { employeeModal.style.display='none'; loadEmployees(); }
});

window.editEmployee = async function(id){
  const res = await fetch('api.php?action=readOneEmployee&id='+id);
  const emp = await res.json();
  employeeForm.id.value = emp.id;
  employeeForm.name.value = emp.name;
  employeeForm.email.value = emp.email;
  employeeForm.department_id.value = emp.department_id || '';
  employeeForm.position.value = emp.position || '';
  document.getElementById('employeeModalTitle').innerText = 'Edit Employee';
  employeeModal.style.display='flex';
}

window.deleteEmployee = async function(id){
  if (!confirm('Delete employee?')) return;
  const res = await fetch('api.php?action=deleteEmployee&id='+id);
  const json = await res.json();
  alert(json.message || (json.success ? 'Deleted' : 'Error'));
  if (json.success) loadEmployees();
}

document.addEventListener('DOMContentLoaded', loadEmployees);
