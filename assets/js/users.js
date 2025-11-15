// users.js
const userModal = document.getElementById('userModal');
const openUserCreate = document.getElementById('openUserCreate');
const userForm = document.getElementById('userForm');
const userTableBody = document.querySelector('#userTable tbody');

function escapeHTML(s){ return (s===null||s===undefined)?'':String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;'); }

if (openUserCreate) openUserCreate.addEventListener('click', ()=> {
  userForm.reset();
  userForm.password.required = true;
  document.getElementById('userModalTitle').innerText = 'Add User';
  userModal.style.display = 'flex';
});

window.closeUserModal = function(){ userModal.style.display='none'; }
window.addEventListener('click', e => { if (e.target === userModal) userModal.style.display='none'; });

async function loadUsers(){
  const res = await fetch('api.php?action=readUsers');
  const data = await res.json();
  userTableBody.innerHTML = '';
  if (!data.length) { userTableBody.innerHTML = '<tr><td colspan="6">No users found</td></tr>'; return; }
  data.forEach(u=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${u.id}</td><td>${escapeHTML(u.name)}</td><td>${escapeHTML(u.email)}</td><td>${u.role}</td><td>${escapeHTML(u.department_name||'')}</td>
      <td class="table-actions">
        <button onclick="editUser(${u.id})">✏️</button>
        <button onclick="deleteUser(${u.id})">🗑️</button>
      </td>`;
    userTableBody.appendChild(tr);
  });
}

userForm.addEventListener('submit', async e=>{
  e.preventDefault();
  const fd = new FormData(userForm);
  const action = fd.get('id') ? 'updateUser' : 'createUser';
  const res = await fetch('api.php?action='+action, { method:'POST', body: fd });
  const json = await res.json();
  alert(json.message || (json.success ? 'Saved' : 'Error'));
  if (json.success) { userModal.style.display='none'; loadUsers(); }
});

window.editUser = async function(id){
  const res = await fetch('api.php?action=readOneUser&id='+id);
  const u = await res.json();
  userForm.id.value = u.id;
  userForm.name.value = u.name;
  userForm.email.value = u.email;
  userForm.role.value = u.role;
  userForm.department_id.value = u.department_id || '';
  userForm.password.value = '';
  userForm.password.required = false;
  document.getElementById('userModalTitle').innerText = 'Edit User';
  userModal.style.display = 'flex';
}

window.deleteUser = async function(id){
  if (!confirm('Delete user?')) return;
  const res = await fetch('api.php?action=deleteUser&id='+id);
  const json = await res.json();
  alert(json.message || (json.success ? 'Deleted' : 'Error'));
  if (json.success) loadUsers();
}

document.addEventListener('DOMContentLoaded', loadUsers);
