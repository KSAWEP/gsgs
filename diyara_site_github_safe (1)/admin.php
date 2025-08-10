<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>لوحة إدارة - ديارا المروج</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
body{font-family:Arial, sans-serif;direction:rtl;padding:20px;background:#f7f7f7}
.container{max-width:1000px;margin:0 auto;background:#fff;padding:20px;border-radius:10px}
.input, textarea{width:100%;padding:10px;margin:8px 0;border-radius:6px;border:1px solid #ddd;direction:rtl}
.btn{background:#000;color:#fff;padding:10px 14px;border-radius:8px;border:none;cursor:pointer}
.row{display:flex;gap:10px;flex-wrap:wrap}
label{font-weight:600;margin-top:8px}
.header{display:flex;align-items:center;justify-content:space-between;gap:10px}
.logo-small{width:50px;height:50px;object-fit:contain}
.notice{background:#fff3cd;padding:10px;border-radius:8px;margin-bottom:10px;border:1px solid #ffeeba}
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <h2>لوحة الإدارة - ديارا المروج</h2>
    <div id="adminActions"></div>
  </div>

  <div id="loginBox">
    <label>كلمة المرور</label>
    <input type="password" id="adminPassword" class="input" placeholder="أدخل كلمة المرور">
    <button id="loginBtn" class="btn">دخول</button>
    <p id="loginMsg" style="color:red"></p>
    <div class="notice">بعد الدخول يمكنك تعديل البيانات ثم الضغط على حفظ ليتم عرضها فورًا لجميع الزوار.</div>
  </div>

  <div id="adminPanel" style="display:none;">
    <h3>معلومات المشروع</h3>
    <label>اسم المشروع</label><input id="projectName" class="input">
    <label>الموقع</label><input id="projectLocation" class="input">
    <label>الوصف</label><textarea id="projectDescription" class="input" rows="4"></textarea>
    <label>اسم الشركة</label><input id="companyName" class="input">
    <label>شعار الشركة (رابط)</label><input id="companyLogo" class="input">
    <label>رقم WhatsApp (بصيغة بلد+رقم)</label><input id="whatsappNumber" class="input">

    <h3>الوحدات</h3>
    <label>سعر فيلا 01</label><input id="unit1Price" class="input">
    <label>صورة فيلا 01 (رابط)</label><input id="unit1Image" class="input">
    <label>سعر فيلا 02</label><input id="unit2Price" class="input">
    <label>صورة فيلا 02 (رابط)</label><input id="unit2Image" class="input">

    <h3>معرض الصور (روابط مفصولة بفواصل)</h3>
    <textarea id="gallery" class="input" rows="3"></textarea>

    <div style="margin-top:15px;">
      <button id="saveBtn" class="btn">حفظ التغييرات</button>
      <button id="logoutBtn" class="btn" style="background:#666;margin-right:10px;">خروج</button>
      <p id="saveMsg" style="color:green"></p>
    </div>
  </div>
</div>

<script>
let csrf = '';

document.getElementById('loginBtn').addEventListener('click', async () => {
  const pw = document.getElementById('adminPassword').value;
  const r = await fetch('login.php', {
    method: 'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({password: pw})
  });
  const j = await r.json();
  if (r.ok) {
    csrf = j.csrf || '';
    document.getElementById('loginBox').style.display='none';
    document.getElementById('adminPanel').style.display='block';
    document.getElementById('adminActions').innerHTML = '<button onclick="window.location.href=&quot;index.php&quot;" class="btn" style="margin-left:8px">عرض الموقع</button>';
    loadData();
  } else {
    document.getElementById('loginMsg').textContent = j.error || 'خطأ في الدخول';
  }
});

async function loadData(){
  const r = await fetch('load.php');
  const data = await r.json();
  document.getElementById('projectName').value = data.projectName || '';
  document.getElementById('projectLocation').value = data.projectLocation || '';
  document.getElementById('projectDescription').value = data.projectDescription || '';
  document.getElementById('companyName').value = data.companyName || '';
  document.getElementById('companyLogo').value = data.companyLogo || '';
  document.getElementById('whatsappNumber').value = data.whatsappNumber || '';
  document.getElementById('unit1Price').value = data.unit1Price || '';
  document.getElementById('unit2Price').value = data.unit2Price || '';
  document.getElementById('unit1Image').value = data.unit1Image || '';
  document.getElementById('unit2Image').value = data.unit2Image || '';
  document.getElementById('gallery').value = (data.gallery || []).join(',');
}

document.getElementById('saveBtn').addEventListener('click', async () => {
  const payload = {
    data: {
      projectName: document.getElementById('projectName').value,
      projectLocation: document.getElementById('projectLocation').value,
      projectDescription: document.getElementById('projectDescription').value,
      companyName: document.getElementById('companyName').value,
      companyLogo: document.getElementById('companyLogo').value,
      whatsappNumber: document.getElementById('whatsappNumber').value,
      unit1Price: document.getElementById('unit1Price').value,
      unit2Price: document.getElementById('unit2Price').value,
      unit1Image: document.getElementById('unit1Image').value,
      unit2Image: document.getElementById('unit2Image').value,
      gallery: document.getElementById('gallery').value.split(',').map(s=>s.trim()).filter(Boolean)
    },
    csrf: csrf
  };

  const r = await fetch('save.php', {
    method: 'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify(payload)
  });
  const j = await r.json();
  if (r.ok) {
    document.getElementById('saveMsg').textContent = 'تم الحفظ';
  } else {
    document.getElementById('saveMsg').textContent = j.error || 'خطأ في الحفظ';
  }
});

document.getElementById('logoutBtn').addEventListener('click', () => {
  window.location.href = 'logout.php';
});
</script>
</body>
</html>
