<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JatiWorks - API Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #f59e0b;
            --primary-hover: #d97706;
            --bg-base: #111827;
            --surface: rgba(31, 41, 55, 0.7);
            --surface-hover: rgba(55, 65, 81, 0.9);
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --danger: #ef4444;
            --success: #10b981;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            background: var(--bg-base);
            color: var(--text-main);
            min-height: 100vh;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(245, 158, 11, 0.1) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(245, 158, 11, 0.05) 0%, transparent 20%);
            overflow-x: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Glassmorphism Classes */
        .glass {
            background: var(--surface);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        /* Views */
        #app {
            width: 100%;
            max-width: 1200px;
            padding: 2rem;
            box-sizing: border-box;
            transition: opacity 0.3s ease;
        }

        .hidden { display: none !important; }

        /* Auth Screen */
        .auth-container {
            max-width: 400px;
            margin: auto;
            padding: 3rem 2rem;
            text-align: center;
            animation: slideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .auth-container h1 {
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-weight: 800;
            font-size: 2.5rem;
            letter-spacing: -1px;
        }

        .auth-container p { color: var(--text-muted); margin-bottom: 2rem; }

        input, textarea {
            width: 100%;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
            color: white;
            font-family: inherit;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
        }

        button {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
            font-family: inherit;
        }

        button:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        /* Dashboard Screen */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .header h1 {
            color: var(--primary);
            margin: 0;
            font-size: 2rem;
        }

        .header-actions button { width: auto; padding: 0.8rem 1.5rem; margin-left: 1rem; }
        .btn-outline { background: transparent; border: 1px solid var(--text-muted); box-shadow: none; }
        .btn-outline:hover { background: rgba(255,255,255,0.05); }

        /* Product Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .card {
            padding: 1.5rem;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            background: var(--surface-hover);
        }

        .card h3 { margin: 0 0 0.5rem 0; font-size: 1.25rem; font-weight: 600; }
        .card .price { color: var(--primary); font-weight: 800; font-size: 1.5rem; margin-bottom: 1rem; }
        .card .stock { display: inline-block; padding: 0.25rem 0.75rem; background: rgba(16, 185, 129, 0.2); color: var(--success); border-radius: 999px; font-size: 0.875rem; margin-bottom: 1rem; }
        .card .stock.low { background: rgba(239, 68, 68, 0.2); color: var(--danger); }
        
        .card p { color: var(--text-muted); font-size: 0.95rem; line-height: 1.5; flex-grow: 1; }

        .card-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }

        .btn-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); box-shadow: none; border: 1px solid rgba(239,68,68,0.2) }
        .btn-danger:hover { background: var(--danger); color: white; }

        .btn-edit { background: rgba(255, 255, 255, 0.05); box-shadow: none; }
        .btn-edit:hover { background: rgba(255,255,255,0.1); }

        /* Modal */
        .modal {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .modal.active { opacity: 1; pointer-events: auto; }
        
        .modal-content {
            width: 100%;
            max-width: 500px;
            padding: 2rem;
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }

        .modal.active .modal-content { transform: translateY(0); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .modal-header h2 { margin: 0; }
        
        .close { background: transparent; color: white; width: auto; box-shadow: none; padding: 0.5rem; font-size: 1.5rem; line-height: 1; }
        .close:hover { background: rgba(255,255,255,0.1); transform: none; }

        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* Loader */
        .loader {
            border: 3px solid rgba(255,255,255,0.1);
            border-top: 3px solid var(--primary);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: none;
            margin: auto;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Badge Role */
        .role-badge { display: inline-block; padding: 0.25rem 0.5rem; background: rgba(245, 158, 11, 0.2); color: var(--primary); border-radius: 4px; font-size: 0.75rem; text-transform: uppercase; font-weight: bold; margin-left: 0.5rem; }
    </style>
</head>
<body>

<div id="app">
    
    <!-- AUTH VIEW -->
    <div id="authView" class="glass auth-container hidden">
        <h1>JatiWorks</h1>
        <p id="authSubtitle">Login to your account</p>
        
        <form id="authForm">
            <input type="text" id="name" placeholder="Full Name" class="hidden">
            <input type="text" id="reg_address" placeholder="Alamat Pengiriman Default" class="hidden">
            <input type="email" id="email" placeholder="Email Address" required>
            <input type="password" id="password" placeholder="Password" required>
            <button type="submit" id="authSubmitBtn">Sign In</button>
            <div class="loader" id="authLoader"></div>
        </form>

        <p style="margin-top: 1.5rem; cursor: pointer; color: var(--primary);" id="toggleAuthMode">Don't have an account? Register</p>
        <div id="authError" style="color: var(--danger); margin-top: 1rem; font-size: 0.9rem;"></div>
    </div>

    <!-- DASHBOARD VIEW -->
    <div id="dashboardView" class="hidden">
        <div class="header">
            <div>
                <h1>JatiWorks Dashboard <span id="userRoleBadge" class="role-badge">Buyer</span></h1>
                <p id="welcomeMessage" style="color: var(--text-muted); margin: 0.5rem 0 0 0;">Manage your premium teak wood products</p>
            </div>
            <div class="header-actions">
                <button id="addBtn" onclick="openModal()" class="hidden">+ Add Product</button>
                <button class="btn-outline" onclick="logout()">Logout</button>
            </div>
        </div>

        <div id="productGrid" class="grid">
            <!-- Products injected by JS -->
        </div>
        <div class="loader" id="productLoader" style="margin-top: 3rem; width: 40px; height: 40px; border-width: 4px;"></div>
        
        <div id="ordersSection" class="hidden" style="margin-top: 4rem;">
            <div class="header">
                <div>
                    <h1 style="font-size: 1.8rem;">Daftar Pesanan (Monitoring)</h1>
                    <p style="color: var(--text-muted); margin: 0.5rem 0 0 0;">Pantau pesanan masuk dan alamat pengiriman</p>
                </div>
            </div>
            
            <div class="glass" style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                            <th style="padding: 1rem;">ID</th>
                            <th style="padding: 1rem;">Pembeli</th>
                            <th style="padding: 1rem;">Produk</th>
                            <th style="padding: 1rem;">Qty</th>
                            <th style="padding: 1rem;">Total Harga</th>
                            <th style="padding: 1rem;">Alamat Pengiriman</th>
                            <th style="padding: 1rem;">Status</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTableBody">
                        <!-- Orders injected by JS -->
                    </tbody>
                </table>
                <p id="noOrdersMessage" style="color:var(--text-muted); padding: 1rem; text-align:center; display:none;">Belum ada pesanan masuk.</p>
            </div>
        </div>
    </div>
</div>

<!-- MODAL FORM -->
<div class="modal" id="productModal">
    <div class="glass modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Add Product</h2>
            <button class="close" onclick="closeModal()">&times;</button>
        </div>
        <form id="productForm">
            <input type="hidden" id="productId">
            <input type="text" id="p_name" placeholder="Product Name (e.g. Meja Makan Jati)" required>
            <textarea id="p_desc" rows="3" placeholder="Description"></textarea>
            <input type="number" id="p_price" placeholder="Price (Rp)" required min="0" step="0.01">
            <input type="number" id="p_stock" placeholder="Stock Quantity" required min="0">
            <input type="file" id="p_image" accept="image/*" style="margin-bottom: 1rem;">
            <button type="submit">Save Product</button>
        </form>
    </div>
<!-- CHECKOUT MODAL -->
<div class="modal" id="checkoutModal">
    <div class="glass modal-content">
        <div class="modal-header">
            <h2 id="checkoutTitle">Checkout Pesanan</h2>
            <button class="close" onclick="closeCheckoutModal()">&times;</button>
        </div>
        <form id="checkoutForm">
            <input type="hidden" id="checkoutProductId">
            <div style="margin-bottom: 1rem; color: var(--text-muted);">
                <span id="checkoutProductName" style="color:white; font-weight:bold; font-size: 1.2rem;">Nama Produk</span><br>
                Harga Satuan: <span id="checkoutProductPrice" style="color:var(--primary); font-weight:bold;">Rp 0</span>
            </div>
            <input type="number" id="c_qty" placeholder="Jumlah (Quantity)" required min="1" value="1" oninput="calculateTotal()">
            <textarea id="c_address" rows="3" placeholder="Alamat Pengiriman Lengkap" required></textarea>
            
            <div style="margin-bottom: 1.5rem; text-align: right; font-size: 1.2rem;">
                Total Bayar: <span id="checkoutTotalPrice" style="color:var(--primary); font-weight:800;">Rp 0</span>
            </div>
            <button type="submit">Konfirmasi Pembelian</button>
        </form>
    </div>
</div>

<script>
    const API_URL = '/api';
    let isLoginMode = true;
    let currentUser = null;
    let productsData = [];
    
    // Auth Elems
    const authView = document.getElementById('authView');
    const dbView = document.getElementById('dashboardView');
    const authForm = document.getElementById('authForm');
    const toggleAuthMode = document.getElementById('toggleAuthMode');
    const nameInput = document.getElementById('name');
    const addressInput = document.getElementById('reg_address');
    const authSubmitBtn = document.getElementById('authSubmitBtn');
    const authSubtitle = document.getElementById('authSubtitle');
    const authError = document.getElementById('authError');
    const authLoader = document.getElementById('authLoader');
    
    // Product Elems
    const productGrid = document.getElementById('productGrid');
    const productModal = document.getElementById('productModal');
    const productForm = document.getElementById('productForm');

    // Init
    window.onload = async () => {
        const token = localStorage.getItem('access_token');
        if(token) {
            await fetchCurrentUser();
            showDashboard();
        } else {
            showAuth();
        }
    }

    async function fetchCurrentUser() {
        try {
            const res = await fetch(API_URL + '/user', {
                headers: { 'Authorization': 'Bearer ' + localStorage.getItem('access_token') }
            });
            if(!res.ok) throw new Error('Token invaid');
            currentUser = await res.json();
        } catch(e) {
            logout();
        }
    }

    function showAuth() {
        authView.classList.remove('hidden');
        dbView.classList.add('hidden');
    }

    function showDashboard() {
        authView.classList.add('hidden');
        dbView.classList.remove('hidden');
        
        document.getElementById('userRoleBadge').innerText = currentUser.role;
        if(currentUser.role === 'admin') {
            document.getElementById('addBtn').classList.remove('hidden');
            document.getElementById('ordersSection').classList.remove('hidden');
            document.getElementById('welcomeMessage').innerText = 'Selamat datang Admin, kelola inventaris Anda.';
        } else {
            document.getElementById('addBtn').classList.add('hidden');
            document.getElementById('ordersSection').classList.add('hidden');
            document.getElementById('welcomeMessage').innerText = 'Selamat berbelanja, ' + currentUser.name;
        }

        fetchProducts();
        if(currentUser.role === 'admin') {
            fetchOrders();
        }
    }

    // Toggle Login / Register
    toggleAuthMode.onclick = () => {
        isLoginMode = !isLoginMode;
        if(isLoginMode) {
            nameInput.classList.add('hidden');
            addressInput.classList.add('hidden');
            nameInput.required = false;
            authSubmitBtn.innerText = 'Sign In';
            authSubtitle.innerText = 'Login to your account';
            toggleAuthMode.innerText = "Don't have an account? Register";
        } else {
            nameInput.classList.remove('hidden');
            addressInput.classList.remove('hidden');
            nameInput.required = true;
            authSubmitBtn.innerText = 'Create Account';
            authSubtitle.innerText = 'Register for a new account';
            toggleAuthMode.innerText = "Already have an account? Login";
        }
    }

    // Authenticate
    authForm.onsubmit = async (e) => {
        e.preventDefault();
        authError.innerText = '';
        authSubmitBtn.style.display = 'none';
        authLoader.style.display = 'block';

        const endpoint = isLoginMode ? '/login' : '/register';
        const payload = {
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
        };
        if(!isLoginMode) {
            payload.name = nameInput.value;
            payload.address = addressInput.value;
        }

        try {
            const res = await fetch(API_URL + endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();

            if(!res.ok) throw new Error(data.message || data.error || 'Authentication failed. Email mungkin belum diregistrasi.');
            
            localStorage.setItem('access_token', data.access_token);
            currentUser = data.user;
            authForm.reset();
            showDashboard();
        } catch (error) {
            authError.innerText = error.message;
        } finally {
            authSubmitBtn.style.display = 'block';
            authLoader.style.display = 'none';
        }
    }

    // Logout
    async function logout() {
        try {
            await fetch(API_URL + '/logout', {
                method: 'POST',
                headers: { 'Authorization': 'Bearer ' + localStorage.getItem('access_token') }
            });
        } catch(e) {}
        localStorage.removeItem('access_token');
        showAuth();
    }

    // Fetch Products
    async function fetchProducts() {
        productGrid.innerHTML = '';
        document.getElementById('productLoader').style.display = 'block';
        try {
            const res = await fetch(API_URL + '/products', {
                headers: { 'Accept': 'application/json' }
            });
            productsData = await res.json();
            document.getElementById('productLoader').style.display = 'none';
            
            if(productsData.length === 0) {
                productGrid.innerHTML = '<p style="color:var(--text-muted); grid-column: 1/-1;">Belum ada produk.</p>';
                return;
            }

            productsData.forEach(p => {
                const isLow = p.stock < 5;
                const card = document.createElement('div');
                card.className = 'glass card';
                
                let actionsHTML = '';
                if(currentUser && currentUser.role === 'admin') {
                    actionsHTML = `
                        <button class="btn-edit" onclick="editProduct(${p.id}, '${p.name}', '${p.description || ''}', ${p.price}, ${p.stock})">Edit</button>
                        <button class="btn-danger" onclick="deleteProduct(${p.id})">Delete</button>
                    `;
                } else if(p.stock > 0) {
                    actionsHTML = `<button style="background:var(--success);" onclick="openCheckout(${p.id})">Beli Sekarang</button>`;
                } else {
                    actionsHTML = `<button disabled style="background:var(--text-muted); cursor:not-allowed;">Stok Habis</button>`;
                }

                let imageHTML = '';
                if(p.image_url) {
                    imageHTML = `<img src="${p.image_url}" alt="${p.name}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 1rem;">`;
                }

                card.innerHTML = `
                    ${imageHTML}
                    <h3>${p.name}</h3>
                    <div class="price">Rp ${parseFloat(p.price).toLocaleString('id-ID')}</div>
                    <div class="stock ${isLow ? 'low' : ''}">Tersedia: ${p.stock} Unit</div>
                    <p>${p.description || 'Tidak ada deskripsi'}</p>
                    <div class="card-actions">
                        ${actionsHTML}
                    </div>
                `;
                productGrid.appendChild(card);
            });
        } catch (error) {
            console.error(error);
        }
    }

    async function fetchOrders() {
        const tbody = document.getElementById('ordersTableBody');
        tbody.innerHTML = '';
        try {
            const res = await fetch(API_URL + '/orders', {
                headers: { 
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + localStorage.getItem('access_token') 
                }
            });
            const orders = await res.json();
            
            if(orders.length === 0) {
                document.getElementById('noOrdersMessage').style.display = 'block';
                return;
            } else {
                document.getElementById('noOrdersMessage').style.display = 'none';
            }

            orders.forEach(o => {
                const tr = document.createElement('tr');
                tr.style.borderBottom = '1px solid rgba(255,255,255,0.05)';
                tr.innerHTML = `
                    <td style="padding: 1rem;">#${o.id}</td>
                    <td style="padding: 1rem; color:var(--primary); font-weight:600;">${o.user ? o.user.name : 'Unknown User'}</td>
                    <td style="padding: 1rem;">${o.product ? o.product.name : 'Unknown Product'}</td>
                    <td style="padding: 1rem;">${o.quantity} unit</td>
                    <td style="padding: 1rem; color:var(--success); font-weight:bold;">Rp ${parseFloat(o.total_price).toLocaleString('id-ID')}</td>
                    <td style="padding: 1rem; max-width: 250px;">${o.shipping_address}</td>
                    <td style="padding: 1rem;">
                        <span style="padding: 0.2rem 0.5rem; background:rgba(255,255,255,0.1); border-radius:4px; font-size:0.8rem; text-transform:uppercase;">
                            ${o.status}
                        </span>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        } catch (error) {
            console.error(error);
        }
    }

    // Product Modal Logic
    function openModal() {
        productForm.reset();
        document.getElementById('productId').value = '';
        document.getElementById('modalTitle').innerText = 'Add Product';
        productModal.classList.add('active');
    }

    function closeModal() {
        productModal.classList.remove('active');
    }

    function editProduct(id, name, desc, price, stock) {
        document.getElementById('productId').value = id;
        document.getElementById('p_name').value = name;
        document.getElementById('p_desc').value = desc === 'null' ? '' : desc;
        document.getElementById('p_price').value = price;
        document.getElementById('p_stock').value = stock;
        document.getElementById('p_image').value = '';
        document.getElementById('modalTitle').innerText = 'Edit Product';
        productModal.classList.add('active');
    }

    // Save Product
    productForm.onsubmit = async (e) => {
        e.preventDefault();
        const id = document.getElementById('productId').value;
        
        const formData = new FormData();
        formData.append('name', document.getElementById('p_name').value);
        formData.append('description', document.getElementById('p_desc').value);
        formData.append('price', document.getElementById('p_price').value);
        formData.append('stock', document.getElementById('p_stock').value);
        
        const imageFile = document.getElementById('p_image').files[0];
        if (imageFile) {
            formData.append('image', imageFile);
        }

        const method = 'POST'; // Route update juga menggunakan POST di api.php
        const url = API_URL + (id ? `/products/${id}` : '/products');

        try {
            const res = await fetch(url, {
                method: method,
                headers: { 
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + localStorage.getItem('access_token')
                },
                body: formData
            });

            if(!res.ok) {
                if(res.status === 401) return logout(); // Token expired
                throw new Error('Gagal menyimpan produk');
            }

            closeModal();
            fetchProducts();
        } catch(e) {
            alert(e.message);
        }
    }

    // Delete Product
    async function deleteProduct(id) {
        if(!confirm('Anda yakin ingin menghapus produk ini?')) return;
        try {
            const res = await fetch(API_URL + `/products/${id}`, {
                method: 'DELETE',
                headers: { 
                    'Authorization': 'Bearer ' + localStorage.getItem('access_token')
                }
            });
            if(res.status === 401) return logout();
            fetchProducts();
        } catch(e) {
            console.error(e);
        }
    }

    // Checkout Logic
    const checkoutModal = document.getElementById('checkoutModal');
    let checkoutProductData = null;

    function openCheckout(id) {
        checkoutProductData = productsData.find(p => p.id === id);
        if(!checkoutProductData) return;
        
        document.getElementById('checkoutForm').reset();
        document.getElementById('checkoutProductId').value = id;
        document.getElementById('checkoutProductName').innerText = checkoutProductData.name;
        document.getElementById('checkoutProductPrice').innerText = 'Rp ' + parseFloat(checkoutProductData.price).toLocaleString('id-ID');
        document.getElementById('c_qty').max = checkoutProductData.stock;
        
        // Pre-fill user address if available
        if (currentUser && currentUser.address) {
            document.getElementById('c_address').value = currentUser.address;
        }

        calculateTotal();

        checkoutModal.classList.add('active');
    }

    function closeCheckoutModal() {
        checkoutModal.classList.remove('active');
    }

    function calculateTotal() {
        if(!checkoutProductData) return;
        const qty = parseInt(document.getElementById('c_qty').value) || 0;
        const total = qty * checkoutProductData.price;
        document.getElementById('checkoutTotalPrice').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.getElementById('checkoutForm').onsubmit = async (e) => {
        e.preventDefault();
        const payload = {
            product_id: document.getElementById('checkoutProductId').value,
            quantity: document.getElementById('c_qty').value,
            shipping_address: document.getElementById('c_address').value
        };

        try {
            const res = await fetch(API_URL + '/orders', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + localStorage.getItem('access_token')
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            
            if(!res.ok) {
                let msg = data.message;
                if(data.errors) msg += '\n' + Object.values(data.errors).join('\n');
                throw new Error(msg);
            }

            alert('Pemesanan Berhasil Disimpan! Tunggu proses lebih lanjut.');
            closeCheckoutModal();
            fetchProducts(); // Refresh stock
            if(currentUser.role === 'admin') fetchOrders(); // Update UI orders
        } catch(e) {
            alert(e.message);
        }
    }

</script>
</body>
</html>
