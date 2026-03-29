<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ระบบจัดการสมาชิก</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container my-5">
  <h2 class="mb-4 text-center">เพิ่มสมาชิก</h2>

  <form id="memberForm" class="row g-3 mb-5">
    <div class="col-md-3">
      <input type="text" id="member_id" class="form-control" placeholder="รหัส" required />
    </div>
    <div class="col-md-4">
      <input type="text" id="fullname" class="form-control" placeholder="ชื่อ-นามสกุล" required />
    </div>
    <div class="col-md-3">
      <input type="text" id="faculty" class="form-control" placeholder="คณะ" required />
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn btn-primary">เพิ่ม</button>
    </div>
  </form>

  <h2 class="mb-4">รายการสมาชิก</h2>

  <table class="table table-striped table-bordered bg-white shadow-sm">
    <thead class="table-primary">
      <tr>
        <th>รหัส</th>
        <th>ชื่อ-นามสกุล</th>
        <th>คณะ</th>
        <th>วันที่เพิ่ม</th>
        <th>จัดการ</th>
      </tr>
    </thead>
    <tbody id="list"></tbody>
  </table>
</div>

<!-- Modal แก้ไขข้อมูล -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">แก้ไขสมาชิก</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="ปิด"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="edit_id" />
        <div class="mb-3">
          <label for="edit_member_id" class="form-label">รหัส</label>
          <input type="text" id="edit_member_id" class="form-control" required />
        </div>
        <div class="mb-3">
          <label for="edit_fullname" class="form-label">ชื่อ-นามสกุล</label>
          <input type="text" id="edit_fullname" class="form-control" required />
        </div>
        <div class="mb-3">
          <label for="edit_faculty" class="form-label">คณะ</label>
          <input type="text" id="edit_faculty" class="form-control" required />
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
        <button type="submit" class="btn btn-success">บันทึก</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
let editModal = new bootstrap.Modal(document.getElementById('editModal'));

async function load() {
  let res = await fetch('action/member_action.php?action=fetch');
  let data = await res.json();

  let tbody = document.getElementById('list');
  tbody.innerHTML = '';

  data.forEach(m => {
    tbody.innerHTML += `
      <tr>
        <td>${m.member_id}</td>
        <td>${m.fullname}</td>
        <td>${m.faculty}</td>
        <td>${new Date(m.created_at).toLocaleString('th-TH')}</td>
        <td>
          <button class="btn btn-warning btn-sm me-2" onclick="openEdit(${m.id}, '${escapeHtml(m.member_id)}', '${escapeHtml(m.fullname)}', '${escapeHtml(m.faculty)}')">แก้ไข</button>
          <button class="btn btn-danger btn-sm" onclick="del(${m.id})">ลบ</button>
        </td>
      </tr>
    `;
  });
}

// ป้องกันปัญหาอักขระพิเศษใน JS string
function escapeHtml(text) {
  return text.replace(/'/g, "\\'").replace(/"/g, '&quot;');
}

document.getElementById('memberForm').addEventListener('submit', async e => {
  e.preventDefault();

  let form = new FormData();
  form.append('member_id', document.getElementById('member_id').value);
  form.append('fullname', document.getElementById('fullname').value);
  form.append('faculty', document.getElementById('faculty').value);

  await fetch('action/member_action.php?action=insert', {
    method: 'POST',
    body: form
  });

  e.target.reset();
  load();
});

function openEdit(id, member_id, fullname, faculty) {
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_member_id').value = member_id;
  document.getElementById('edit_fullname').value = fullname;
  document.getElementById('edit_faculty').value = faculty;

  editModal.show();
}

document.getElementById('editForm').addEventListener('submit', async e => {
  e.preventDefault();

  let form = new FormData();
  form.append('id', document.getElementById('edit_id').value);
  form.append('member_id', document.getElementById('edit_member_id').value);
  form.append('fullname', document.getElementById('edit_fullname').value);
  form.append('faculty', document.getElementById('edit_faculty').value);

  await fetch('action/member_action.php?action=update', {
    method: 'POST',
    body: form
  });

  editModal.hide();
  load();
});

async function del(id) {
  if(confirm('คุณต้องการลบข้อมูลนี้จริงหรือไม่?')) {
    let form = new FormData();
    form.append('id', id);

    await fetch('action/member_action.php?action=delete', {
      method: 'POST',
      body: form
    });
    load();
  }
}

load();
</script>

</body>
</html>