<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warmindo Digital - All in One</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #e74c3c;
            --primary-dark: #c0392b;
            --success: #27ae60;
            --info: #3498db;
            --dark: #2d3436;
            --light: #f9f9f9;
            --white: #ffffff;
            --shadow: 0 8px 30px rgba(0,0,0,0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: var(--light); color: var(--dark); overflow-x: hidden; }

        /* Navigasi Utama (Hanya untuk Demo/Development) */
        .dev-nav {
            position: fixed; top: 0; left: 0; width: 100%; background: #333; 
            padding: 5px; display: flex; justify-content: center; gap: 10px; z-index: 9999;
        }
        .btn-dev { background: #555; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; font-size: 10px; }
        .btn-dev.active { background: var(--primary); }

        /* Layouting Sections */
        section { display: none; min-height: 100vh; width: 100vw; padding: 20px; flex-direction: column; align-items: center; }
        section.active { display: flex; animation: fadeInPage 0.4s ease-out; }
        @keyframes fadeInPage { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        /* --- STYLE CUSTOMER SIDE --- */
        .top-nav { width: 100%; display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; max-width: 500px; }
        .btn-back { background: white; border: none; padding: 10px 18px; border-radius: 50px; font-weight: 600; cursor: pointer; box-shadow: var(--shadow); }
        #home { background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1612927608282-d28073a20d1c?q=80&w=1000&auto=format&fit=crop'); background-size: cover; background-position: center; justify-content: center; text-align: center; color: white; }
        .logo-circle { width: 120px; height: 120px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 5px solid var(--primary); margin: 0 auto 20px; font-size: 3.5rem; box-shadow: 0 0 25px rgba(231,76,60,0.5); animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        .meja-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 20px; }
        .meja-btn { width: 80px; height: 80px; background: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-weight: 800; cursor: pointer; box-shadow: var(--shadow); }
        .meja-btn.aktif { background: var(--primary); color: white; }
        .menu-container { width: 100%; max-width: 600px; padding-bottom: 120px; }
        .category-title { background: var(--primary); color: white; padding: 10px 20px; border-radius: 12px; margin: 25px 0 10px; font-weight: 600; }
        .menu-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .menu-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow); }
        .menu-img { width: 100%; height: 120px; object-fit: cover; background: #eee; }
        .controls { display: flex; justify-content: space-between; align-items: center; background: #f1f2f6; border-radius: 12px; padding: 6px; margin-top: 10px; }
        .btn-qty { border: none; width: 30px; height: 30px; border-radius: 8px; cursor: pointer; background: #dfe6e9; }
        .floating-cart { position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); width: 85%; max-width: 400px; background: var(--success); color: white; padding: 18px; border-radius: 50px; border: none; font-weight: 800; box-shadow: 0 15px 35px rgba(39,174,96,0.4); z-index: 1000; }

        /* --- STYLE ADMIN SIDE --- */
        .admin-header { background: var(--dark); color: white; padding: 20px; width: 100%; display: flex; justify-content: space-between; margin-bottom: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; width: 100%; max-width: 1000px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 15px; border-radius: 15px; box-shadow: var(--shadow); border-left: 5px solid var(--primary); }
        .admin-section { background: white; border-radius: 20px; padding: 20px; box-shadow: var(--shadow); width: 100%; max-width: 1000px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 0.85rem; }
        .img-preview { width: 40px; height: 40px; border-radius: 8px; object-fit: cover; }
        .btn { padding: 8px 12px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 0.75rem; }
        .btn-add { background: var(--success); color: white; }
        .btn-edit { background: var(--info); color: white; }
        .btn-del { background: var(--primary); color: white; }

        /* Modal */
        #modal-overlay { position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 2000; }
        .modal-content { background: white; padding: 25px; border-radius: 20px; width: 90%; max-width: 400px; }
        .form-group { margin-bottom: 15px; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 10px; }

        .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; }
        .badge-food { background: #ffeaa7; color: #d35400; }
        .badge-drink { background: #81ecec; color: #0984e3; }
    </style>
</head>
<body>

    <div class="dev-nav">
        <button class="btn-dev active" onclick="switchView('customer')">CUSTOMER VIEW</button>
        <button class="btn-dev" onclick="switchView('admin')">ADMIN VIEW</button>
    </div>

    <section id="home" class="active">
        <div class="logo-circle">🍜</div>
        <h1 style="font-size:2.5rem; font-weight:800; letter-spacing:2px;">WARMINDO</h1>
        <p style="font-weight:300; opacity:0.9; margin-bottom:30px;">Makan Mewah, Harga Ramah</p>
        <button class="btn-back" style="padding:15px 50px;" onclick="bukaHalaman('meja')">MULAI PESAN</button>
    </section>

    <section id="meja">
        <div class="top-nav">
            <button class="btn-back" onclick="bukaHalaman('home')">← Kembali</button>
            <h2 style="font-weight:800;">Nomor Meja</h2>
            <div style="width:80px"></div>
        </div>
        <div class="meja-grid" id="render-meja"></div>
    </section>

    <section id="menu">
        <div class="menu-container">
            <div class="top-nav">
                <button class="btn-back" onclick="bukaHalaman('meja')">← Ganti Meja</button>
                <b id="label-meja" style="color:var(--primary); background:white; padding:5px 15px; border-radius:50px; box-shadow:var(--shadow);">Meja: -</b>
                <div style="width:80px"></div>
            </div>
            <div id="render-menu-customer"></div>
        </div>
        <button class="floating-cart" id="cart-btn" onclick="bukaHalaman('bayar')" style="display:none;">
            🛒 LIHAT KERANJANG (<span id="cart-count">0</span> item)
        </button>
    </section>

    <section id="bayar">
        <div style="background: white; padding: 25px; border-radius: 25px; width: 100%; max-width: 450px; box-shadow: var(--shadow);">
            <h3 style="text-align:center;">🧾 STRUK PESANAN</h3>
            <hr style="margin:15px 0; border:1px dashed #eee;">
            <div id="item-summary"></div>
            <div style="background:#f8f9fa; padding:15px; border-radius:15px; margin-top:20px; text-align: center;">
                <h2 id="res-total" style="color:var(--primary);">Rp 0</h2>
            </div>
            <button onclick="kirimWhatsApp()" style="width:100%; background:#25d366; color:white; border:none; padding:15px; border-radius:50px; font-weight:600; margin-top:15px; cursor:pointer;">📲 KIRIM WHATSAPP</button>
        </div>
    </section>

    <section id="admin-panel">
        <div class="admin-header">
            <h2 style="font-weight: 800;">🍜 ADMIN WARMINDO</h2>
            <div id="admin-date" style="font-size: 0.8rem;"></div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card"><h3>Pendapatan</h3><p>Rp 1.250.000</p></div>
            <div class="stat-card" style="border-color: var(--info);"><h3>Pesanan</h3><p>42</p></div>
            <div class="stat-card" style="border-color: var(--success);"><h3>Menu Aktif</h3><p id="stat-menu-count">0</p></div>
        </div>

        <div class="admin-section">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h3 style="font-weight: 800;">Manajemen Menu</h3>
                <button class="btn btn-add" onclick="toggleModal(true)">+ Tambah Menu</button>
            </div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr>
                    </thead>
                    <tbody id="admin-menu-list"></tbody>
                </table>
            </div>
        </div>
    </section>

    <div id="modal-overlay">
        <div class="modal-content">
            <h3 style="margin-bottom: 15px;">Tambah Menu Baru</h3>
            <div class="form-group"><label>Nama Menu</label><input type="text" id="inp-nama"></div>
            <div class="form-group"><label>Kategori</label><select id="inp-kat"><option>MAKANAN</option><option>MINUMAN</option></select></div>
            <div class="form-group"><label>Harga (Rp)</label><input type="number" id="inp-harga"></div>
            <div style="display: flex; gap: 10px;">
                <button class="btn" style="flex:1; background:#eee;" onclick="toggleModal(false)">Batal</button>
                <button class="btn btn-add" style="flex:1;" onclick="simpanMenuAdmin()">Simpan</button>
            </div>
        </div>
    </div>

    <script>
        // ========== 1. DATABASE TUNGGAL (Shared Data) ==========
        let dataMenu = {
            "MAKANAN": [
                { nama: "Indomie Goreng Original", harga: 12000, img: "GAMBAR/indomie goreng.jpg", emoji: "🍜" },
                { nama: "MAGELANGAN", harga: 18000, img: "GAMBAR/Magelangan Warmindo.jpg", emoji: "🍳" }
            ],
            "MINUMAN": [
                { nama: "Es Teh Manis Jumbo", harga: 5000, img: "https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=300&q=80", emoji: "🧋" }
            ]
        };

        let keranjang = {};
        let noMeja = "-";
        const NO_WA = "6281233162453";

        // ========== 2. LOGIC NAVIGASI ==========
        function switchView(view) {
            document.querySelectorAll('section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.btn-dev').forEach(b => b.classList.remove('active'));
            
            if(view === 'customer') {
                document.getElementById('home').classList.add('active');
                document.querySelectorAll('.btn-dev')[0].classList.add('active');
            } else {
                document.getElementById('admin-panel').classList.add('active');
                document.querySelectorAll('.btn-dev')[1].classList.add('active');
                renderAdminTable();
            }
        }

        function bukaHalaman(id) {
            document.querySelectorAll('section').forEach(s => {
                if(s.id !== 'admin-panel') s.classList.remove('active');
            });
            document.getElementById(id).classList.add('active');
            if(id === 'bayar') updateKalkulasi();
        }

        // ========== 3. RENDER CUSTOMER SIDE ==========
        function initCustomerMeja() {
            const grid = document.getElementById('render-meja');
            for (let i = 1; i <= 9; i++) {
                const btn = document.createElement('div');
                btn.className = 'meja-btn';
                btn.innerText = i;
                btn.onclick = () => {
                    noMeja = i;
                    document.getElementById('label-meja').innerText = "Meja: " + i;
                    bukaHalaman('menu');
                };
                grid.appendChild(btn);
            }
        }

        function renderMenuCustomer() {
            const container = document.getElementById('render-menu-customer');
            container.innerHTML = "";
            for (let kat in dataMenu) {
                let html = `<div class="category-title">${kat}</div><div class="menu-grid">`;
                dataMenu[kat].forEach(item => {
                    const idSafe = item.nama.replace(/\s+/g, '');
                    const qty = keranjang[item.nama] || 0;
                    html += `
                        <div class="menu-card">
                            <img src="${item.img}" class="menu-img" onerror="this.src='https://via.placeholder.com/150'">
                            <div style="padding:10px;">
                                <h4 style="font-size:0.8rem;">${item.nama}</h4>
                                <b style="color:var(--primary);">Rp ${item.harga.toLocaleString()}</b>
                                <div class="controls">
                                    <button class="btn-qty" onclick="updateQty('${kat}', '${item.nama}', -1)">-</button>
                                    <span id="qty-${idSafe}">${qty}</span>
                                    <button class="btn-qty" style="background:var(--primary); color:white;" onclick="updateQty('${kat}', '${item.nama}', 1)">+</button>
                                </div>
                            </div>
                        </div>`;
                });
                container.innerHTML += html + `</div>`;
            }
        }

        function updateQty(kat, nama, change) {
            if(!keranjang[nama]) keranjang[nama] = 0;
            keranjang[nama] += change;
            if(keranjang[nama] <= 0) delete keranjang[nama];
            renderMenuCustomer();
            updateKalkulasi();
        }

        function updateKalkulasi() {
            let total = 0, count = 0, summary = "";
            const allMenu = [...dataMenu.MAKANAN, ...dataMenu.MINUMAN];
            
            for(let n in keranjang) {
                const item = allMenu.find(m => m.nama === n);
                const sub = item.harga * keranjang[n];
                total += sub; count += keranjang[n];
                summary += `<div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                    <span>${n} x${keranjang[n]}</span><b>Rp ${sub.toLocaleString()}</b>
                </div>`;
            }
            document.getElementById('cart-btn').style.display = count > 0 ? 'block' : 'none';
            document.getElementById('cart-count').innerText = count;
            document.getElementById('res-total').innerText = "Rp " + total.toLocaleString();
            document.getElementById('item-summary').innerHTML = summary || "Keranjang kosong";
        }

        function kirimWhatsApp() {
            let msg = `*PESANAN MEJA ${noMeja}*\n---\n`;
            for(let n in keranjang) msg += `- ${n} (x${keranjang[n]})\n`;
            msg += `---\n*Total: ${document.getElementById('res-total').innerText}*`;
            window.open(`https://wa.me/${NO_WA}?text=${encodeURIComponent(msg)}`);
        }

        // ========== 4. RENDER ADMIN SIDE ==========
        function renderAdminTable() {
            const tbody = document.getElementById('admin-menu-list');
            tbody.innerHTML = "";
            let totalAktif = 0;
            for(let kat in dataMenu) {
                dataMenu[kat].forEach((item, index) => {
                    totalAktif++;
                    tbody.innerHTML += `
                        <tr>
                            <td><img src="${item.img}" class="img-preview" onerror="this.src='https://via.placeholder.com/50'"></td>
                            <td><b>${item.nama}</b></td>
                            <td><span class="badge ${kat==='MAKANAN'?'badge-food':'badge-drink'}">${kat}</span></td>
                            <td>Rp ${item.harga.toLocaleString()}</td>
                            <td>
                                <button class="btn btn-del" onclick="hapusMenu('${kat}', ${index})">Hapus</button>
                            </td>
                        </tr>`;
                });
            }
            document.getElementById('stat-menu-count').innerText = totalAktif;
        }

        function toggleModal(show) { document.getElementById('modal-overlay').style.display = show ? 'flex' : 'none'; }

        function simpanMenuAdmin() {
            const nama = document.getElementById('inp-nama').value;
            const kat = document.getElementById('inp-kat').value;
            const harga = parseInt(document.getElementById('inp-harga').value);
            
            if(nama && harga) {
                dataMenu[kat].push({ nama, harga, img: "", emoji: "🍲" });
                toggleModal(false);
                renderAdminTable(); // Refresh Admin
                renderMenuCustomer(); // Refresh Customer
                alert("Menu Berhasil Ditambah!");
            }
        }

        function hapusMenu(kat, index) {
            if(confirm("Hapus menu ini?")) {
                dataMenu[kat].splice(index, 1);
                renderAdminTable();
                renderMenuCustomer();
            }
        }

        // ========== INIT RUN ==========
        document.getElementById('admin-date').innerText = new Date().toLocaleDateString('id-ID', {weekday:'long', day:'numeric', month:'long'});
        initCustomerMeja();
        renderMenuCustomer();
    </script>
</body>
</html>