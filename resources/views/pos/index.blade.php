@extends('layouts.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/pos/style.css') }}">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-dakki-blue fw-bold mb-0">Point of Sale</h4>
    </div>

    <form action="{{ route('pos.store') }}" method="POST" id="posForm">
        @csrf

        <!-- Hidden Inputs for logic -->
        <input type="hidden" name="payment_method" id="paymentMethod" value="cash">
        <div id="hiddenCartInputs"></div>

        <div class="pos-container">
            <!-- LEFT COLUMN: TRANSACTION INFO & PAYMENT -->
            <div class="pos-left">
                <div class="section-title">
                    <i></i> Transaction Info
                </div>

                <div class="info-grid">
                    <div>
                        <div class="info-label">Cashier</div>
                        <div class="info-value">DCCI Manager</div>
                    </div>
                    <div>
                        <div class="info-label">Branch</div>
                        <select name="branch_id" class="form-select form-select-sm fw-bold border-0 p-0 shadow-none"
                            style="background:transparent;">
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="info-label mt-3 mb-2 fw-bold text-dark">Payment Method</div>
                <div class="payment-toggle">
                    <button type="button" class="btn-pay-method active" id="btnCash"
                        onclick="setPayment('cash')">Cash</button>
                    <button type="button" class="btn-pay-method" id="btnCard" onclick="setPayment('card')">Card</button>
                </div>

                <div class="info-label fw-bold text-dark mb-2">Amount Tendered (₱)</div>
                <input type="number" step="0.01" name="amount_tendered" id="amountTendered"
                    class="form-control form-control-lg mb-3" value="0.00" oninput="calculateTotals()">

                <div class="change-box">
                    <div class="change-label">CHANGE</div>
                    <div class="change-value" id="changeDisplay">₱0.00</div>
                </div>

                <div class="totals-row">
                    <span>Subtotal (Excl. VAT)</span>
                    <span id="subtotalDisplay">₱0.00</span>
                </div>
                <div class="totals-row">
                    <span>VAT (12%)</span>
                    <span id="vatDisplay">₱0.00</span>
                </div>

                <div class="totals-final">
                    <span>TOTAL</span>
                    <span id="totalDisplay">₱0.00</span>
                </div>

                <button type="button" class="btn-process" onclick="processOrder()">PROCESS ORDER</button>
                <button type="button" class="btn-clear" onclick="clearCart()">Clear Cart</button>
            </div>

            <!-- RIGHT COLUMN: SEARCH & CART -->
            <div class="pos-right">

                <div class="search-bar">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search item name or code..."
                        onkeyup="filterProducts()">

                    <!-- Search Dropdown -->
                    <div class="search-results" id="searchResults">
                    </div>
                </div>

                <table class="table cart-table mb-0" id="cartTable" style="display: none;">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Item Description</th>
                            <th style="width: 20%; text-align: center;">Qty</th>
                            <th style="width: 15%; text-align: right;">Price</th>
                            <th style="width: 15%; text-align: right;">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cartBody">
                    </tbody>
                </table>

                <div class="empty-cart" id="emptyCart">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z" />
                    </svg>
                    <p>Cart is currently empty. Search for items to add.</p>
                </div>

            </div>
        </div>
    </form>

    <script>
        // Load Products from Laravel to JS
        const products = @json($products);
        let cart = [];
        const VAT_RATE = 0.12;

        // Search Functionality
        function filterProducts() {
            let query = document.getElementById('searchInput').value.toLowerCase();
            let resultsDiv = document.getElementById('searchResults');

            if (query.length < 1) {
                resultsDiv.style.display = 'none';
                return;
            }

            let filtered = products.filter(p => p.name.toLowerCase().includes(query) || p.item_code.toLowerCase().includes(query));

            resultsDiv.innerHTML = '';
            if (filtered.length > 0) {
                filtered.forEach(p => {
                    resultsDiv.innerHTML += `
                        <div class="search-item" onclick="addToCart(${p.id}, '${p.name.replace(/'/g, "\\'")}', ${p.price})">
                            <span><strong>${p.item_code}</strong> - ${p.name}</span>
                            <span class="text-success fw-bold">₱${parseFloat(p.price).toFixed(2)}</span>
                        </div>
                    `;
                });
                resultsDiv.style.display = 'block';
            } else {
                resultsDiv.innerHTML = '<div class="search-item text-muted">No products found.</div>';
                resultsDiv.style.display = 'block';
            }
        }

        // Hide search results if clicked outside
        document.addEventListener('click', function (e) {
            if (!document.getElementById('searchInput').contains(e.target)) {
                document.getElementById('searchResults').style.display = 'none';
            }
        });

        // Cart Logic
        function addToCart(id, name, price) {
            let existing = cart.find(i => i.id === id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ id: id, name: name, price: parseFloat(price), qty: 1 });
            }

            document.getElementById('searchInput').value = '';
            document.getElementById('searchResults').style.display = 'none';
            renderCart();
        }

        function updateQty(id, newQty) {
            let item = cart.find(i => i.id === id);
            if (item) {
                item.qty = parseInt(newQty) > 0 ? parseInt(newQty) : 1;
                renderCart();
            }
        }

        function removeFromCart(id) {
            cart = cart.filter(i => i.id !== id);
            renderCart();
        }

        function clearCart() {
            if (confirm("Are you sure you want to clear the cart?")) {
                cart = [];
                document.getElementById('amountTendered').value = "0.00";
                renderCart();
            }
        }

        // Render UI & Math
        function renderCart() {
            let tbody = document.getElementById('cartBody');
            let hiddenInputs = document.getElementById('hiddenCartInputs');
            tbody.innerHTML = '';
            hiddenInputs.innerHTML = '';

            if (cart.length === 0) {
                document.getElementById('cartTable').style.display = 'none';
                document.getElementById('emptyCart').style.display = 'block';
            } else {
                document.getElementById('cartTable').style.display = 'table';
                document.getElementById('emptyCart').style.display = 'none';

                cart.forEach((item, index) => {
                    let itemTotal = item.price * item.qty;

                    // Visible Table Row
                    tbody.innerHTML += `
                        <tr>
                            <td class="fw-bold">${item.name}</td>
                            <td style="text-align: center;">
                                <input type="number" class="form-control form-control-sm text-center mx-auto" style="width:60px;" value="${item.qty}" onchange="updateQty(${item.id}, this.value)">
                            </td>
                            <td style="text-align: right;">₱${item.price.toFixed(2)}</td>
                            <td style="text-align: right; font-weight:bold;">₱${itemTotal.toFixed(2)}</td>
                            <td style="text-align: right;">
                                <button type="button" class="btn btn-sm text-danger" onclick="removeFromCart(${item.id})">✖</button>
                            </td>
                        </tr>
                    `;

                    // Hidden Inputs for Laravel Form Submit
                    hiddenInputs.innerHTML += `
                        <input type="hidden" name="items[${index}][item_id]" value="${item.id}">
                        <input type="hidden" name="items[${index}][quantity]" value="${item.qty}">
                        <input type="hidden" name="items[${index}][price]" value="${item.price}">
                    `;
                });
            }
            calculateTotals();
        }

        function calculateTotals() {
            let subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            let vat = subtotal * VAT_RATE;
            let total = subtotal + vat;
            let tendered = parseFloat(document.getElementById('amountTendered').value) || 0;
            let change = tendered - total;

            // Card payments automatically tender the exact amount
            if (document.getElementById('paymentMethod').value === 'card') {
                tendered = total;
                document.getElementById('amountTendered').value = total.toFixed(2);
                document.getElementById('amountTendered').readOnly = true;
                change = 0;
            } else {
                document.getElementById('amountTendered').readOnly = false;
            }

            document.getElementById('subtotalDisplay').innerText = `₱${subtotal.toFixed(2)}`;
            document.getElementById('vatDisplay').innerText = `₱${vat.toFixed(2)}`;
            document.getElementById('totalDisplay').innerText = `₱${total.toFixed(2)}`;

            let changeEl = document.getElementById('changeDisplay');
            if (change < 0 && document.getElementById('paymentMethod').value === 'cash' && cart.length > 0) {
                changeEl.innerText = "Insufficient";
                changeEl.style.color = "red";
            } else {
                changeEl.innerText = `₱${change.toFixed(2)}`;
                changeEl.style.color = "#333";
            }
        }

        // Payment Methods & Submit
        function setPayment(method) {
            document.getElementById('paymentMethod').value = method;
            document.getElementById('btnCash').classList.toggle('active', method === 'cash');
            document.getElementById('btnCard').classList.toggle('active', method === 'card');
            calculateTotals();
        }

        function processOrder() {
            if (cart.length === 0) {
                alert("Cart is empty!");
                return;
            }

            let total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0) * (1 + VAT_RATE);
            let tendered = parseFloat(document.getElementById('amountTendered').value) || 0;

            if (document.getElementById('paymentMethod').value === 'cash' && tendered < total) {
                alert("Amount tendered is less than the total order amount.");
                return;
            }

            document.getElementById('posForm').submit();
        }
    </script>
@endsection