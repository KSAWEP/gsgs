<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>عرض الفلة - ديارا المروج</title>
<style>
body{font-family:Arial, sans-serif;direction:rtl;padding:20px;background:#fafafa}
.container{max-width:1100px;margin:0 auto}
.header{display:flex;align-items:center;gap:15px}
.logo{width:90px;height:90px;border-radius:8px;object-fit:contain;background:#fff;border:1px solid #eee;padding:8px}
.card{background:#fff;padding:15px;border-radius:10px;box-shadow:0 6px 20px rgba(0,0,0,0.06);margin-top:15px}
.unit{display:flex;gap:15px;align-items:center;margin-bottom:12px}
.unit img{width:180px;height:120px;object-fit:cover;border-radius:8px}
.gallery{display:flex;gap:10px;flex-wrap:wrap}
.gallery img{width:150px;height:100px;object-fit:cover;border-radius:8px}
.buy-btn{background:#000;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none;display:inline-block;margin-top:10px}
.small{color:#666;font-size:0.9rem}
</style>
</head>
<body>
<div class="container">
  <div class="card header">
    <img id="companyLogoEl" class="logo" src="" alt="شعار">
    <div>
      <h1 id="projectNameEl">...</h1>
      <div id="companyNameEl" style="font-weight:700"></div>
      <div id="projectLocationEl" class="small"></div>
    </div>
    <div style="margin-left:auto">
      <a id="waBtn" class="buy-btn" href="#" target="_blank">تواصل عبر واتساب</a>
    </div>
  </div>

  <div class="card">
    <h3>عن المشروع</h3>
    <p id="projectDescriptionEl"></p>
  </div>

  <div class="card">
    <h3>الوحدات</h3>
    <div id="units"></div>
  </div>

  <div class="card">
    <h3>معرض الصور</h3>
    <div id="gallery" class="gallery"></div>
  </div>
</div>

<script>
async function refresh() {
  try {
    const r = await fetch('load.php');
    const data = await r.json();
    document.getElementById('projectNameEl').textContent = data.projectName || '';
    document.getElementById('companyNameEl').textContent = data.companyName || '';
    document.getElementById('projectLocationEl').textContent = data.projectLocation || '';
    document.getElementById('projectDescriptionEl').textContent = data.projectDescription || '';
    document.getElementById('companyLogoEl').src = data.companyLogo || '';

    const waLink = document.getElementById('waBtn');
    if (data.whatsappNumber) {
      waLink.href = 'https://wa.me/' + data.whatsappNumber.replace(/\D/g,'');
      waLink.style.display = 'inline-block';
    } else {
      waLink.style.display = 'none';
    }

    const unitsDiv = document.getElementById('units');
    unitsDiv.innerHTML = '';
    const u1 = document.createElement('div'); u1.className='unit';
    u1.innerHTML = `<img src="${data.unit1Image||''}" alt="unit1"><div><strong>فيلا 01</strong><div class="small">السعر: ${data.unit1Price||''}</div></div>`;
    const u2 = document.createElement('div'); u2.className='unit';
    u2.innerHTML = `<img src="${data.unit2Image||''}" alt="unit2"><div><strong>فيلا 02</strong><div class="small">السعر: ${data.unit2Price||''}</div></div>`;
    unitsDiv.appendChild(u1); unitsDiv.appendChild(u2);

    const galleryDiv = document.getElementById('gallery');
    galleryDiv.innerHTML = '';
    (data.gallery || []).forEach(url => {
      const img = document.createElement('img');
      img.src = url;
      galleryDiv.appendChild(img);
    });
  } catch (e) {
    console.error('Failed to load data', e);
  }
}

refresh();
</script>
</body>
</html>
