# Information Architecture
## Sistem Analisis Penjualan dan Rekomendasi Strategi Bisnis UMKM Berbasis AI

---

## 1. Overview

Single authenticated shell with persistent left-sidebar navigation.
All modules accessible from the sidebar. User never leaves the shell during normal use.

---

## 2. URL Map

```
/                           → redirect → /dashboard (auth) | /login (guest)

GET  /login                 Login form
POST /login                 Authenticate
POST /logout                Destroy session

GET  /dashboard             Dashboard home

GET  /products              Product list
GET  /products/create       Product create form
POST /products              Store product
GET  /products/{id}         Product detail
GET  /products/{id}/edit    Product edit form
PUT  /products/{id}         Update product
DELETE /products/{id}       Delete product

GET  /categories            Category list
GET  /categories/create     Category create form
POST /categories            Store category
GET  /categories/{id}/edit  Category edit form
PUT  /categories/{id}       Update category
DELETE /categories/{id}     Delete category

GET  /customers             Customer list
GET  /customers/create      Customer create form
POST /customers             Store customer
GET  /customers/{id}        Customer profile + purchase history
GET  /customers/{id}/edit   Customer edit form
PUT  /customers/{id}        Update customer
DELETE /customers/{id}      Delete customer

GET  /sales                 Sales list
GET  /sales/create          Sale create form (multi-line items)
POST /sales                 Store sale (DB transaction)
GET  /sales/{id}            Sale detail / invoice view
DELETE /sales/{id}          Cancel/delete sale

GET  /analytics             Sales analytics dashboard

GET  /segmentation          Segmentation home (latest run + trigger)
POST /segmentation/run      Trigger new segmentation run
GET  /segmentation/{run_id} Run detail (clusters + scatter + table)

GET  /recommendations       Recommendation feed
GET  /recommendations/{id}  Recommendation detail

GET  /reports               Report index
GET  /reports/export        Export (query: type=pdf|csv, report=sales|products|customers|segmentation)

GET  /settings              Settings & profile
```

---

## 3. Module Definitions

### 3.1 Dashboard  (/dashboard)
- Purpose: Central business overview for the owner.
- Entry: Default post-login redirect.
- Displays:
    - KPI cards: Total Revenue (MTD), Total Transactions, Total Customers, Active Products
    - Sales trend line chart (last 30 days)
    - Customer segment donut chart (from latest segmentation run)
    - Recent 10 transactions table
    - Latest 3 AI recommendations (preview cards)
- Empty states:
    - No sales yet → "Belum ada data transaksi. Mulai input transaksi pertama."
    - No segmentation → segment donut shows prompt to run segmentation
- Data sources: sales, sale_details, customers, products, segmentation_runs, recommendations

### 3.2 Produk  (/products)
- Purpose: Full CRUD for product catalog.
- Screens: List (search + filter by category/status), Create, Edit, Detail
- List columns: Nama, Kategori, Harga, Stok, Status, Aksi
- Empty state: "Belum ada produk. Tambah produk pertama."
- Relationships: belongs_to Category; referenced by sale_details

### 3.3 Kategori  (/categories)
- Purpose: Manage product categories.
- Screens: List, Create, Edit
- List columns: Nama, Deskripsi, Jumlah Produk, Aksi
- Relationships: has_many Products

### 3.4 Pelanggan  (/customers)
- Purpose: Manage customer master data and view customer profiles.
- Screens: List (search), Create, Edit, Profile
- Profile shows: customer info, purchase history table, RFM scores (if available), segment badge
- Relationships: has_many Sales; has_many CustomerSegments

### 3.5 Transaksi  (/sales)
- Purpose: Record and manage sales invoices.
- Create form: select customer, add product lines (product, qty, price), notes, status
- List columns: No. Invoice, Pelanggan, Tanggal, Total, Status, Aksi
- Detail: full invoice with line items
- Relationships: belongs_to Customer; has_many SaleDetails

### 3.6 Analisis Penjualan  (/analytics)
- Purpose: Visual sales performance analysis.
- Controls: period selector (7d / 30d / 90d / 1y / custom date range)
- Charts:
    - Revenue over time (line)
    - Transactions over time (bar)
    - Top 10 products by revenue (horizontal bar)
    - Top 10 customers by spending (horizontal bar)
    - Sales by category (donut)
- Data: aggregated from sales + sale_details + products + categories + customers

### 3.7 Segmentasi Pelanggan  (/segmentation)
- Purpose: AI-powered K-Means customer segmentation.
- Trigger: Button "Jalankan Segmentasi Baru"
- Flow: Laravel → RFM calc → POST Python API → store results → display
- Run detail shows:
    - 3 segment cards (High Value / Potential / Inactive) with stats
    - Scatter plot (Frequency vs Monetary, colored by cluster)
    - Customer-segment assignment table
- Relationships: has_many CustomerSegments; belongs_to SegmentationRun

### 3.8 Rekomendasi AI  (/recommendations)
- Purpose: Display explainable AI-generated business strategy recommendations.
- Feed: priority-sorted cards with colored left border (high=red, medium=yellow, low=green)
- Each card: category badge, title, explanation, evidence bullets, "Lihat Detail" button
- Detail: full recommendation with extended evidence + linked segment stats
- Relationships: belongs_to SegmentationRun

### 3.9 Laporan  (/reports)
- Purpose: Printable/exportable structured reports.
- Report types: Penjualan (date range), Produk Terlaris, Pelanggan, Segmentasi
- Exports: PDF (via DomPDF), CSV

### 3.10 Pengaturan  (/settings)
- Purpose: User profile and application configuration.
- Sections: Profile (name/email/password), Business info (business name, currency symbol)

---

## 4. Sidebar Navigation Order

```
Dashboard
Produk
Kategori
Pelanggan
Transaksi
─── [divider: Analitik] ───
Analisis Penjualan
Segmentasi Pelanggan
Rekomendasi AI
Laporan
─── [divider: Sistem] ───
Pengaturan
─── [bottom] ───
[avatar] {user name}  |  Logout
```

---

## 5. Authentication & Authorization

| Route group  | Middleware        |
|--------------|-------------------|
| /login       | guest             |
| /logout      | auth              |
| All others   | auth              |

| Role  | Permissions                                           |
|-------|-------------------------------------------------------|
| admin | Full access (all CRUD + analytics + AI + reports)     |
| staff | View: products, customers; CRUD: sales only           |

---

## 6. Screen State Matrix

| State         | Handling                                         |
|---------------|--------------------------------------------------|
| Empty data    | Friendly empty-state illustration + CTA button  |
| Loading       | Spinner overlay on chart/table containers       |
| API error     | Red alert banner with retry option              |
| Success       | Green toast notification                        |
| Validation    | Inline field-level error messages               |
| Unauthorized  | 403 page with back-to-dashboard link            |
| Not found     | 404 page with back-to-dashboard link            |

---

## 7. Responsive Behavior

| Breakpoint    | Sidebar behavior                    |
|---------------|--------------------------------------|
| < 768px (sm)  | Hidden; hamburger button opens overlay drawer |
| 768–1023px (md) | Icon-only mode (48px wide)         |
| ≥ 1024px (lg) | Full expanded (260px)              |
