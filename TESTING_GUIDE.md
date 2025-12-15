# 🧪 Testing Guide - Shopping Cart & Checkout System

## 📝 Pre-Test Checklist

### Database Status
```bash
php artisan migrate:fresh --seed
```

✅ **Default Users Created:**
- **Admin**: admin@admin.com / admin123
- **Customer**: customer@example.com / customer123

✅ **Sample Data:**
- 30 Products with stock
- 3 Categories (Elektronik, Pakaian, Makanan & Minuman)

---

## 🎯 Test Scenarios

### 1. Authentication System (User Management)

#### Test 1.1: Register New Customer
```
URL: /register
Steps:
1. Fill name, email, password, confirm password
2. Submit form
3. Should redirect to /products
4. User role should be 'customer' automatically
```

#### Test 1.2: Login as Customer
```
URL: /login
Credentials: customer@example.com / customer123
Expected: Redirect to /products with customer menu visible
```

#### Test 1.3: Login as Admin
```
URL: /login
Credentials: admin@admin.com / admin123
Expected: Redirect to /products with admin menu visible
```

---

### 2. Product Browsing (Public + Auth)

#### Test 2.1: View Products (Guest)
```
URL: /products
Expected:
- See all products with stock badges
- "Login" button instead of "Add to Cart" for guests
- Can filter, search, and sort products
```

#### Test 2.2: View Product Detail (Guest)
```
URL: /products/show/{id}
Expected:
- See product details with stock
- "Login untuk Berbelanja" button visible
- No cart form visible
```

#### Test 2.3: View Products (Logged in as Customer)
```
URL: /products
Expected:
- See "Add to Cart" button on products with stock
- "Stock Habis" disabled button on out-of-stock products
- No "Tambah Produk Baru" button (admin only)
```

#### Test 2.4: View Products (Logged in as Admin)
```
URL: /products
Expected:
- See "Edit" button on products
- See "Tambah Produk Baru" button
- NO "Add to Cart" button (admin can't shop)
```

---

### 3. Shopping Cart Features (Customer Only)

#### Test 3.1: Add Product to Cart
```
Steps:
1. Login as customer
2. Go to /products
3. Click "Keranjang" on any product with stock
4. Should redirect to /cart with success message
```

#### Test 3.2: Add Product from Detail Page
```
Steps:
1. Login as customer
2. Go to /products/show/{id}
3. Set quantity (max = stock available)
4. Click "Tambah ke Keranjang"
5. Check /cart to verify item added
```

#### Test 3.3: View Empty Cart
```
URL: /cart (without any items)
Expected:
- "Keranjang belanja Anda masih kosong" message
- Link to continue shopping
```

#### Test 3.4: View Cart with Items
```
URL: /cart
Expected:
- See all cart items with:
  * Product name & description
  * Price per unit
  * Quantity with update form
  * Subtotal per item
  * TOTAL at bottom
- Update quantity button
- Remove item button
```

#### Test 3.5: Update Cart Item Quantity
```
Steps:
1. In /cart, change quantity of an item
2. Click update button
3. Should see updated subtotal and total
4. Verify stock validation (can't exceed available stock)
```

#### Test 3.6: Remove Item from Cart
```
Steps:
1. In /cart, click trash icon on an item
2. Confirm deletion
3. Item should be removed
4. Total should update
```

#### Test 3.7: Stock Validation
```
Steps:
1. Try to add quantity > stock available
2. Should see error: "Stock tidak mencukupi!"
```

---

### 4. Checkout Process

#### Test 4.1: Access Checkout with Empty Cart
```
URL: /checkout
Expected: Redirect to /cart with error "Keranjang belanja kosong!"
```

#### Test 4.2: Access Checkout with Items
```
URL: /checkout
Expected:
- See order summary table with all items
- See form for shipping address
- See dropdown for payment method (Transfer Bank, COD, E-Wallet)
- See total amount
```

#### Test 4.3: Submit Checkout (Valid Data)
```
Steps:
1. Fill shipping address (complete with postal code)
2. Select payment method
3. Click "Buat Pesanan"
Expected:
- Order created in database
- Stock decremented automatically
- Cart cleared
- Redirect to /orders/{id} with order details
```

#### Test 4.4: Submit Checkout (Stock Insufficient)
```
Steps:
1. Add item to cart
2. In another browser/tab as admin, reduce product stock to 0
3. Try to checkout
Expected: Error "Stock {product} tidak mencukupi!"
```

#### Test 4.5: Verify Stock Deduction
```
Steps:
1. Note product stock before checkout
2. Complete checkout with quantity X
3. Check product stock after
Expected: Stock reduced by X units
```

---

### 5. Order Management

#### Test 5.1: View Order History (Empty)
```
URL: /orders
Expected: "Anda belum memiliki pesanan" message
```

#### Test 5.2: View Order History (With Orders)
```
URL: /orders
Expected: Table showing:
- Order number
- Date
- Total amount
- Payment method badge
- Status badge (Pending/Processing/Completed/Cancelled)
- "Detail" button
```

#### Test 5.3: View Order Detail
```
URL: /orders/{id}
Expected:
- Order information (number, date, payment, status, address)
- Product list with quantities and prices
- Total amount
- For Transfer Bank: Bank account details
```

#### Test 5.4: Order Access Control
```
Steps:
1. Login as customer A
2. Create an order (note the order ID)
3. Logout and login as customer B
4. Try to access /orders/{id from customer A}
Expected: 403 Forbidden
```

---

### 6. Admin Functions

#### Test 6.1: Admin Cannot Add to Cart
```
Steps:
1. Login as admin
2. Go to /products
Expected: No "Add to Cart" buttons, only "Edit" buttons
```

#### Test 6.2: Admin Add Product with Stock
```
Steps:
1. Login as admin
2. Click "Tambah Produk Baru"
3. Fill name, description, price, stock, category
4. Submit
Expected: Product created with stock field saved
```

#### Test 6.3: Admin Edit Product Stock
```
Steps:
1. Login as admin
2. Edit any product
3. Change stock value
4. Submit
Expected: Stock updated, customers can order up to new stock value
```

#### Test 6.4: Admin View All Orders
```
Steps:
1. Login as admin
2. Access /orders/{any-order-id}
Expected: Can view any customer's order (admin override)
```

---

### 7. Role-Based Access Control

#### Test 7.1: Guest Cannot Access Cart
```
URL: /cart (without login)
Expected: Redirect to /login
```

#### Test 7.2: Guest Cannot Access Checkout
```
URL: /checkout (without login)
Expected: Redirect to /login
```

#### Test 7.3: Guest Cannot Access Orders
```
URL: /orders (without login)
Expected: Redirect to /login
```

#### Test 7.4: Customer Cannot Access Product Create/Edit
```
Steps:
1. Login as customer
2. Try to access /products/create
Expected: Should not see the link (UI hidden)
```

---

### 8. Database Integrity

#### Test 8.1: Cart Persistence
```
Steps:
1. Login and add items to cart
2. Logout
3. Login again
Expected: Cart items still there
```

#### Test 8.2: Multiple Carts
```
Steps:
1. Login as customer A, add items
2. Logout, login as customer B, add different items
3. Logout, login back as customer A
Expected: Each user has their own separate cart
```

#### Test 8.3: Order Data Integrity
```
After checkout, verify database:
- orders table: correct user_id, total_amount, status, shipping_address, payment_method
- order_items table: correct product_id, quantity, price, subtotal
- products table: stock correctly decremented
- carts/cart_items: cleared after checkout
```

---

## 🔍 SQL Queries for Verification

```sql
-- Check users
SELECT id, name, email, role FROM users;

-- Check products with stock
SELECT id, name, price, stock FROM products;

-- Check cart items
SELECT ci.*, p.name, p.stock
FROM cart_items ci
JOIN products p ON ci.product_id = p.id;

-- Check orders
SELECT o.*, u.name as customer_name
FROM orders o
JOIN users u ON o.user_id = u.id;

-- Check order items
SELECT oi.*, p.name as product_name
FROM order_items oi
JOIN products p ON oi.product_id = p.id;
```

---

## ✅ Expected Results Summary

### All Features Working:
- ✅ User registration with auto role='customer'
- ✅ Login/logout with proper redirects
- ✅ Product listing with stock badges
- ✅ Add to cart (customer only, with stock validation)
- ✅ Cart CRUD operations (view, update quantity, remove)
- ✅ Subtotal & total calculations
- ✅ Checkout with address & payment method
- ✅ Stock auto-decrement on checkout
- ✅ Order creation and storage
- ✅ Order history listing
- ✅ Order detail view
- ✅ Role-based UI (admin vs customer)
- ✅ Access control (auth middleware)
- ✅ Data persistence in database

---

## 🚀 Quick Test Commands

```bash
# Reset and reseed database
php artisan migrate:fresh --seed

# Clear all caches
php artisan cache:clear && php artisan config:clear && php artisan route:clear && php artisan view:clear

# Start development server
php artisan serve

# Check routes
php artisan route:list | grep -E "cart|checkout|orders"

# Database check
php artisan tinker
>>> User::all(['name', 'email', 'role'])
>>> Product::where('stock', '>', 0)->count()
>>> Cart::with('items.product')->get()
>>> Order::with('items.product', 'user')->latest()->first()
```

---

## 📊 Scoring Checklist (100 points)

- [ ] **20 pts**: Data keranjang & pembelian tersimpan di database
- [ ] **20 pts**: User harus login untuk akses keranjang
- [ ] **10 pts**: User bisa tambah produk ke keranjang
- [ ] **10 pts**: User bisa ubah jumlah produk di keranjang
- [ ] **10 pts**: User bisa hapus produk dari keranjang
- [ ] **10 pts**: Ada tampilan subtotal & total pembelian
- [ ] **10 pts**: User bisa checkout dengan alamat & metode pembayaran
- [ ] **10 pts**: User bisa lihat daftar pembelian

**Total: 100 points** ✅
