# Database Plan
## Sistem Analisis Penjualan dan Rekomendasi Strategi Bisnis UMKM Berbasis AI

> This document is a PLANNING document only.
> Migrations are NOT created here.
> Migrations will be created in Phase 3.

---

## 1. Entity Relationship Summary

```
users (1) ────────────────── manages everything (implicit)

categories (1) ──────< products (n)

products (n) ─────────────< sale_details (n) >──────── sales (1)

customers (1) ──────────────────────────────────────── sales (n)

segmentation_runs (1) ──────────────────────────────── customer_segments (n)
                                                              │
                                                    customers (1) <───── (n)

segmentation_runs (1) ──────────────────────────────── recommendations (n)
```

---

## 2. Table Definitions

---

### 2.1 `users`

Authentication and authorization table (Laravel Breeze / default auth).

| Column         | Type                   | Constraints               | Notes                          |
|----------------|------------------------|---------------------------|--------------------------------|
| id             | BIGINT UNSIGNED        | PK, AUTO_INCREMENT        |                                |
| name           | VARCHAR(255)           | NOT NULL                  |                                |
| email          | VARCHAR(255)           | NOT NULL, UNIQUE          |                                |
| password       | VARCHAR(255)           | NOT NULL                  | bcrypt hashed                  |
| role           | ENUM('admin','staff')  | NOT NULL, DEFAULT 'admin' |                                |
| remember_token | VARCHAR(100)           | NULLABLE                  | Laravel default                |
| created_at     | TIMESTAMP              | NULLABLE                  | Laravel timestamps()           |
| updated_at     | TIMESTAMP              | NULLABLE                  |                                |

Eloquent: `App\Models\User`
Relationships: none (implicit owner of all records)

---

### 2.2 `categories`

Product category master data.

| Column      | Type            | Constraints        | Notes                         |
|-------------|-----------------|--------------------|-------------------------------|
| id          | BIGINT UNSIGNED | PK, AUTO_INCREMENT |                               |
| name        | VARCHAR(255)    | NOT NULL, UNIQUE   | e.g. "Makanan", "Minuman"     |
| description | TEXT            | NULLABLE           |                               |
| created_at  | TIMESTAMP       | NULLABLE           |                               |
| updated_at  | TIMESTAMP       | NULLABLE           |                               |

Eloquent: `App\Models\Category`
Relationships:
- `hasMany(Product::class)`

Soft delete: NO (deleting a category with products is blocked by controller)

---

### 2.3 `products`

Product catalog.

| Column      | Type            | Constraints                | Notes                              |
|-------------|-----------------|----------------------------|------------------------------------|
| id          | BIGINT UNSIGNED | PK, AUTO_INCREMENT         |                                    |
| category_id | BIGINT UNSIGNED | NOT NULL, FK → categories  |                                    |
| name        | VARCHAR(255)    | NOT NULL                   |                                    |
| description | TEXT            | NULLABLE                   |                                    |
| price       | DECIMAL(15,2)   | NOT NULL                   | Current selling price              |
| stock       | INT             | NOT NULL, DEFAULT 0        | ≥ 0 enforced                       |
| unit        | VARCHAR(50)     | NOT NULL                   | e.g. "pcs", "kg", "liter"         |
| is_active   | TINYINT(1)      | NOT NULL, DEFAULT 1        | 0 = archived                       |
| created_at  | TIMESTAMP       | NULLABLE                   |                                    |
| updated_at  | TIMESTAMP       | NULLABLE                   |                                    |

Eloquent: `App\Models\Product`
Relationships:
- `belongsTo(Category::class)`
- `hasMany(SaleDetail::class)`

Index: `category_id`, `is_active`
Soft delete: NO (is_active flag used instead)

---

### 2.4 `customers`

Customer master data.

| Column     | Type            | Constraints        | Notes                        |
|------------|-----------------|--------------------|------------------------------|
| id         | BIGINT UNSIGNED | PK, AUTO_INCREMENT |                              |
| name       | VARCHAR(255)    | NOT NULL           |                              |
| email      | VARCHAR(255)    | NULLABLE, UNIQUE   | Not required                 |
| phone      | VARCHAR(20)     | NULLABLE           |                              |
| address    | TEXT            | NULLABLE           |                              |
| created_at | TIMESTAMP       | NULLABLE           |                              |
| updated_at | TIMESTAMP       | NULLABLE           |                              |

Eloquent: `App\Models\Customer`
Relationships:
- `hasMany(Sale::class)`
- `hasMany(CustomerSegment::class)`

Soft delete: NO
Index: `email` (for unique constraint)

---

### 2.5 `sales`

Sales transaction header.

| Column         | Type                          | Constraints              | Notes                              |
|----------------|-------------------------------|--------------------------|-------------------------------------|
| id             | BIGINT UNSIGNED               | PK, AUTO_INCREMENT       |                                     |
| customer_id    | BIGINT UNSIGNED               | NOT NULL, FK → customers |                                     |
| invoice_number | VARCHAR(50)                   | NOT NULL, UNIQUE         | Format: INV-YYYYMMDD-XXXX           |
| sale_date      | DATE                          | NOT NULL                 |                                     |
| total_amount   | DECIMAL(15,2)                 | NOT NULL                 | Sum of sale_details.subtotal        |
| status         | ENUM('paid','pending','cancelled') | NOT NULL, DEFAULT 'paid' |                             |
| notes          | TEXT                          | NULLABLE                 |                                     |
| created_at     | TIMESTAMP                     | NULLABLE                 |                                     |
| updated_at     | TIMESTAMP                     | NULLABLE                 |                                     |

Eloquent: `App\Models\Sale`
Relationships:
- `belongsTo(Customer::class)`
- `hasMany(SaleDetail::class)`

Index: `customer_id`, `sale_date`, `status`
Soft delete: NO (status 'cancelled' used instead)

> NOTE: `total_amount` is stored (denormalized) to avoid recalculating aggregates on every query.
> It is always computed from sale_details at save time — never user-entered directly.

---

### 2.6 `sale_details`

Line items for each sale.

| Column     | Type            | Constraints              | Notes                               |
|------------|-----------------|--------------------------|-------------------------------------|
| id         | BIGINT UNSIGNED | PK, AUTO_INCREMENT       |                                     |
| sale_id    | BIGINT UNSIGNED | NOT NULL, FK → sales     | CASCADE DELETE                      |
| product_id | BIGINT UNSIGNED | NOT NULL, FK → products  | NO CASCADE — product snapshot kept  |
| quantity   | INT             | NOT NULL                 | ≥ 1                                 |
| unit_price | DECIMAL(15,2)   | NOT NULL                 | Snapshot of price at time of sale   |
| subtotal   | DECIMAL(15,2)   | NOT NULL                 | quantity × unit_price               |
| created_at | TIMESTAMP       | NULLABLE                 |                                     |
| updated_at | TIMESTAMP       | NULLABLE                 |                                     |

Eloquent: `App\Models\SaleDetail`
Relationships:
- `belongsTo(Sale::class)`
- `belongsTo(Product::class)`

> CRITICAL: `unit_price` is a snapshot taken at sale creation time.
> Product price changes must NOT retroactively alter sale_details.
> This is why unit_price is stored separately from products.price.

Index: `sale_id`, `product_id`

---

### 2.7 `segmentation_runs`

Record of each AI segmentation execution.

| Column         | Type            | Constraints        | Notes                              |
|----------------|-----------------|--------------------|------------------------------------|
| id             | BIGINT UNSIGNED | PK, AUTO_INCREMENT |                                    |
| run_at         | TIMESTAMP       | NOT NULL           | When the run was triggered         |
| customer_count | INT             | NOT NULL           | Number of customers segmented      |
| k_value        | INT             | NOT NULL           | K used in K-Means (default 3)      |
| status         | ENUM('success','failed') | NOT NULL |                                   |
| summary        | JSON            | NULLABLE           | Cluster stats from AI response     |
| error_message  | TEXT            | NULLABLE           | Populated on failure               |
| created_at     | TIMESTAMP       | NULLABLE           |                                    |
| updated_at     | TIMESTAMP       | NULLABLE           |                                    |

Eloquent: `App\Models\SegmentationRun`
Relationships:
- `hasMany(CustomerSegment::class)`
- `hasMany(Recommendation::class)`

---

### 2.8 `customer_segments`

Assignment of each customer to a segment from a given run.

| Column               | Type            | Constraints                      | Notes                          |
|----------------------|-----------------|----------------------------------|--------------------------------|
| id                   | BIGINT UNSIGNED | PK, AUTO_INCREMENT               |                                |
| segmentation_run_id  | BIGINT UNSIGNED | NOT NULL, FK → segmentation_runs | CASCADE DELETE                 |
| customer_id          | BIGINT UNSIGNED | NOT NULL, FK → customers         | NO CASCADE                     |
| recency              | INT             | NOT NULL                         | Days at time of segmentation   |
| frequency            | INT             | NOT NULL                         |                                |
| monetary             | DECIMAL(15,2)   | NOT NULL                         |                                |
| cluster_id           | INT             | NOT NULL                         | Raw cluster index from K-Means |
| segment_label        | VARCHAR(100)    | NOT NULL                         | Human-readable label           |
| segment_key          | VARCHAR(50)     | NOT NULL                         | e.g. 'high_value', 'potential' |
| created_at           | TIMESTAMP       | NULLABLE                         |                                |
| updated_at           | TIMESTAMP       | NULLABLE                         |                                |

Eloquent: `App\Models\CustomerSegment`
Relationships:
- `belongsTo(SegmentationRun::class)`
- `belongsTo(Customer::class)`

Index: `segmentation_run_id`, `customer_id`, `segment_key`

Unique: (`segmentation_run_id`, `customer_id`) — one assignment per run per customer.

---

### 2.9 `recommendations`

AI-generated business strategy recommendations.

| Column               | Type                                                      | Constraints                      | Notes               |
|----------------------|-----------------------------------------------------------|----------------------------------|---------------------|
| id                   | BIGINT UNSIGNED                                           | PK, AUTO_INCREMENT               |                     |
| segmentation_run_id  | BIGINT UNSIGNED                                           | NOT NULL, FK → segmentation_runs | CASCADE DELETE      |
| category             | ENUM('marketing','inventory','retention','pricing','other') | NOT NULL                       |                     |
| priority             | ENUM('high','medium','low')                               | NOT NULL                         |                     |
| title                | VARCHAR(255)                                              | NOT NULL                         |                     |
| description          | TEXT                                                      | NOT NULL                         |                     |
| evidence             | JSON                                                      | NOT NULL                         | Array of strings    |
| target_segment       | VARCHAR(50)                                               | NULLABLE                         | segment_key or null |
| created_at           | TIMESTAMP                                                 | NULLABLE                         |                     |
| updated_at           | TIMESTAMP                                                 | NULLABLE                         |                     |

Eloquent: `App\Models\Recommendation`
Relationships:
- `belongsTo(SegmentationRun::class)`

Index: `segmentation_run_id`, `priority`

---

## 3. Relationship Diagram (text)

```
users
 └─ (implicit owner)

categories
 └─ hasMany ──► products
                 └─ hasMany ──► sale_details ◄── belongsTo ─ sales
                                                               │
                                                    belongsTo ─┘
                                                        │
                                                    customers
                                                        │
                                                    hasMany ──► sales
                                                    hasMany ──► customer_segments

segmentation_runs
 ├─ hasMany ──► customer_segments
 └─ hasMany ──► recommendations

customer_segments
 ├─ belongsTo ──► segmentation_runs
 └─ belongsTo ──► customers
```

---

## 4. Migration Order (Dependency-safe)

Migrations must be created in this order to respect FK constraints:

1. `create_users_table`
2. `create_categories_table`
3. `create_products_table`           (FK: categories)
4. `create_customers_table`
5. `create_sales_table`              (FK: customers)
6. `create_sale_details_table`       (FK: sales, products)
7. `create_segmentation_runs_table`
8. `create_customer_segments_table`  (FK: segmentation_runs, customers)
9. `create_recommendations_table`    (FK: segmentation_runs)

---

## 5. Seeder Plan

| Seeder                      | Data                                           | Purpose          |
|-----------------------------|------------------------------------------------|------------------|
| `UserSeeder`                | 1 admin user (admin@umkm.ai / password)        | Default login    |
| `CategorySeeder`            | 5–8 sample categories                          | Realistic demo   |
| `ProductSeeder`             | 20–30 sample products                          | Realistic demo   |
| `CustomerSeeder`            | 30–50 sample customers                         | Enough for K-Means |
| `SaleSeeder`                | 200–500 past sales (randomized dates/amounts)  | Analytics data   |
| `DatabaseSeeder`            | Orchestrates all seeders in correct order      |                  |

> Factories will be created for: User, Category, Product, Customer, Sale, SaleDetail.

---

## 6. Key Engineering Decisions

| Decision                              | Reason                                                                  |
|---------------------------------------|-------------------------------------------------------------------------|
| `unit_price` snapshot in sale_details | Protects historical accuracy if product.price changes later             |
| `total_amount` stored in sales        | Avoids expensive SUM recalculation on every list/dashboard query        |
| `status` ENUM in sales                | Cancelled sales preserved for audit trail, excluded from analytics      |
| `segment_key` alongside label         | label is display text (may be translated); key is stable program value  |
| `summary` JSON in segmentation_runs   | Stores full cluster stats without a separate cluster_stats table        |
| `evidence` JSON in recommendations    | Array of evidence strings; avoids a 3rd level evidence table            |
| Unique (`run_id`, `customer_id`)      | Prevents duplicate assignments in the same run                          |
| CASCADE DELETE on sale_details        | Deleting a sale removes its line items atomically                       |
| NO CASCADE on product FK in details   | Product deletion blocked if referenced in any sale_detail               |
