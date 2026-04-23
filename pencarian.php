<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KostKu</title>

<style>
body {font-family: Arial; margin:0; background:#f3f4f6;}
header {background:#111; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center;}
.nav a {color:white; margin:0 10px; text-decoration:none;}

.container {display:flex; padding:20px; gap:20px;}
.sidebar {width:260px; background:white; padding:20px; border-radius:12px;}
.sidebar h4 {margin-top:15px;}

.content {flex:1;}

.search-bar {
background:white;
padding:15px;
border-radius:12px;
display:flex;
gap:10px;
margin-bottom:20px;
}

.search-bar input, .search-bar select {
padding:10px;
border-radius:8px;
border:1px solid #ccc;
flex:1;
}

.search-bar button {
background:#111;
color:white;
border:none;
padding:10px 15px;
border-radius:8px;
cursor:pointer;
}

.grid {
display:grid;
grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
gap:20px;
}

.card {
background:white;
border-radius:12px;
overflow:hidden;
box-shadow:0 2px 6px rgba(0,0,0,0.08);
}

.card img {
width:100%;
height:160px;
object-fit:cover;
}

.card-body {padding:12px;}

.badge {
background:#eee;
padding:3px 6px;
margin:2px;
display:inline-block;
border-radius:5px;
font-size:11px;
}

.small {font-size:12px; color:gray;}

.price {
font-weight:bold;
margin-top:10px;
font-size:16px;
}

button.full {
width:100%;
margin-top:10px;
}
</style>
</head>

<body>

<header>
<h2>KostKu</h2>
<div class="nav">
<a href="#">Riwayat</a>
<a href="#">Pencarian</a>
<a href="#">Beranda</a>
</div>
</header>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">
<h3>Filter Pencarian</h3>

<h4>Tipe Properti</h4>
<input type="radio" name="tipe" value=""> Semua<br>
<input type="radio" name="tipe" value="kost"> Kost<br>
<input type="radio" name="tipe" value="kontrakan"> Kontrakan

<h4>Untuk</h4>
<input type="radio" name="gender" value=""> Semua<br>
<input type="radio" name="gender" value="putra"> Putra<br>
<input type="radio" name="gender" value="putri"> Putri<br>
<input type="radio" name="gender" value="campur"> Campur

<h4>Rentang Harga</h4>
<input type="range" id="harga" min="500000" max="5000000" step="100000" value="5000000">
<p id="hargaText">Rp 5.000.000</p>

<h4>Fasilitas</h4>
<input type="checkbox" value="wifi"> WiFi<br>
<input type="checkbox" value="ac"> AC<br>
<input type="checkbox" value="km_dalam"> Kamar Mandi Dalam<br>
<input type="checkbox" value="parkir_motor"> Parkir Motor<br>
<input type="checkbox" value="parkir_mobil"> Parkir Mobil<br>
<input type="checkbox" value="dapur"> Dapur<br>
<input type="checkbox" value="laundry"> Laundry<br>
<input type="checkbox" value="security"> Security 24 Jam<br>

<button class="full" onclick="filterData()">Terapkan</button>
<button class="full" onclick="resetFilter()">Reset</button>
</div>

<!-- CONTENT -->
<div class="content">

<div class="search-bar">
<input type="text" id="searchInput" placeholder="Cari lokasi, nama kost...">

<select id="filterTipe">
<option value="">Semua Tipe</option>
<option value="kost">Kost</option>
<option value="kontrakan">Kontrakan</option>
</select>

<select id="filterKota">
<option value="">Semua Kota</option>
<option value="sleman">Sleman</option>
<option value="depok">Depok</option>
<option value="kasihan">Kasihan</option>
<option value="kota">Kota</option>
<option value="condongcatur">Condongcatur</option>
<option value="mlati">Mlati</option>
<option value="banguntapan">Banguntapan</option>
<option value="godean">Godean</option>
</select>

<button onclick="filterData()">Cari</button>
</div>

<h3 id="jumlah"></h3>
<div class="grid" id="list"></div>

</div>
</div>

<script>
const data = [
{nama:"Kost Putra Dekat Kampus", lokasi:"sleman", harga:1200000, tipe:"kost", gender:"putra", fasilitas:["wifi","km_dalam","parkir_motor"], img:"https://images.unsplash.com/photo-1560448204-e02f11c3d0e2"},
{nama:"Kost Putri Eksklusif", lokasi:"depok", harga:1800000, tipe:"kost", gender:"putri", fasilitas:["wifi","ac","laundry"], img:"https://images.unsplash.com/photo-1560185127-6ed189bf02f4"},
{nama:"Kontrakan Keluarga 2 Kamar", lokasi:"kasihan", harga:2500000, tipe:"kontrakan", gender:"campur", fasilitas:["parkir_mobil","dapur"], img:"https://images.unsplash.com/photo-1568605114967-8130f3a36994"},
{nama:"Kost Campur Dekat Stasiun", lokasi:"kota", harga:900000, tipe:"kost", gender:"campur", fasilitas:["wifi"], img:"https://images.unsplash.com/photo-1505691938895-1758d7feb511"},
{nama:"Kontrakan Studio Modern", lokasi:"condongcatur", harga:3500000, tipe:"kontrakan", gender:"campur", fasilitas:["ac","security"], img:"https://images.unsplash.com/photo-1493809842364-78817add7ffb"},
{nama:"Kost Putri Nyaman", lokasi:"mlati", harga:1500000, tipe:"kost", gender:"putri", fasilitas:["wifi","ac"], img:"https://images.unsplash.com/photo-1507089947368-19c1da9775ae"},
{nama:"Kontrakan 3 Kamar", lokasi:"banguntapan", harga:4000000, tipe:"kontrakan", gender:"campur", fasilitas:["wifi","parkir_mobil","dapur"], img:"https://images.unsplash.com/photo-1512917774080-9991f1c4c750"},
{nama:"Kost Putra Murah", lokasi:"godean", harga:700000, tipe:"kost", gender:"putra", fasilitas:["wifi","parkir_motor"], img:"https://images.unsplash.com/photo-1554995207-c18c203602cb"}
];

function tampilkan(list){
const container = document.getElementById("list");
container.innerHTML="";

list.forEach(item=>{
container.innerHTML += `
<div class="card">
<img src="${item.img}">
<div class="card-body">

<div>
<span class="badge">${item.tipe}</span>
<span class="badge">${item.gender}</span>
</div>

<h4>${item.nama}</h4>
<p class="small">📍 ${item.lokasi}</p>

<div>
${item.fasilitas.map(f=>`<span class="badge">${f}</span>`).join('')}
</div>

<div class="price">Rp ${item.harga.toLocaleString()} /bulan</div>

</div>
</div>`;
});

document.getElementById("jumlah").innerText = list.length + " Properti Ditemukan";
}

function filterData(){
let search = document.getElementById("searchInput").value.toLowerCase();
let tipeDropdown = document.getElementById("filterTipe").value;
let kota = document.getElementById("filterKota").value;
let maxHarga = document.getElementById("harga").value;

let tipeRadio = document.querySelector('input[name="tipe"]:checked');
let genderRadio = document.querySelector('input[name="gender"]:checked');

let tipe = tipeRadio ? tipeRadio.value : "";
let gender = genderRadio ? genderRadio.value : "";

let fasilitasChecked = Array.from(document.querySelectorAll('input[type="checkbox"]:checked')).map(el => el.value);

let hasil = data.filter(item=>{
let cocokSearch = item.nama.toLowerCase().includes(search) || item.lokasi.toLowerCase().includes(search);
let cocokHarga = item.harga <= maxHarga;
let cocokTipe = (!tipe && !tipeDropdown) || item.tipe==tipe || item.tipe==tipeDropdown;
let cocokGender = !gender || item.gender==gender;
let cocokKota = !kota || item.lokasi == kota;
let cocokFasilitas = fasilitasChecked.length === 0 || fasilitasChecked.every(f => item.fasilitas.includes(f));

return cocokSearch && cocokHarga && cocokTipe && cocokGender && cocokKota && cocokFasilitas;
});

tampilkan(hasil);
}

function resetFilter(){
document.getElementById("searchInput").value = "";
document.getElementById("filterTipe").value = "";
document.getElementById("filterKota").value = "";
document.getElementById("harga").value = 5000000;
document.getElementById("hargaText").innerText = "Rp 5.000.000";

document.querySelectorAll('input[name="tipe"]').forEach(el => el.checked = false);
document.querySelectorAll('input[name="gender"]').forEach(el => el.checked = false);
document.querySelectorAll('input[type="checkbox"]').forEach(el => el.checked = false);

tampilkan(data);
}

document.getElementById("harga").oninput = function(){
document.getElementById("hargaText").innerText = "Rp " + Number(this.value).toLocaleString();
}

tampilkan(data);
</script>

</body>
</html>