# Functional Requirement Map
## Sistem Analisis Penjualan dan Rekomendasi Strategi Bisnis UMKM Berbasis AI

---

## Format

```
Screen → Action → Controller@method → Model → DB Table → Result
```

---

## 1. Authentication

| Screen       | Action           | Controller@method              | Model  | Table | Result                          |
|--------------|------------------|-------------------------------|--------|-------|---------------------------------|
| Login        | Show login form  | AuthController@showLogin       | —      | —     | Login page rendered             |
| Login        | Submit login     | AuthController@login           | User   | users | Session created → /dashboard    |
| Any          | Logout           | AuthController@logout          | User   | users | Session destroyed → /login      |

---

## 2. Dashboard

| Screen    | Action               | Controller@method          | Model(s)              | Table(s)                       | Result                        |
|-----------|----------------------|---------------------------|----------------------|-------------------------------|-------------------------------|
| Dashboard | Load page            | DashboardController@index  | Sale, Customer, Product, Recommendation | sales, customers, products, recommendations | Dashboard view with all data |

Data aggregations in DashboardController:
- Total revenue (current month): `Sales::whereMonth()->sum('total_amount')`
- Total transactions: `Sales::count()`
- Total customers: `Customer::count()`
- Active products: `Product::where('is_active', true)->count()`
- Sales trend: `Sales::selectRaw()->groupBy('sale_date')->last30days()`
- Segment donut: `SegmentationRun::latest()->with('customerSegments')->first()`
- Recent transactions: `Sale::with('customer')->latest()->take(10)->get()`
- Latest recommendations: `Recommendation::latest()->take(3)->get()`

---

## 3. Produk (Products)

| Screen         | Action          | Controller@method        | Model   | Table    | Validation                              | Result                      |
|----------------|-----------------|-------------------------|---------|----------|-----------------------------------------|-----------------------------|
| Product List   | View list       | ProductController@index   | Product | products | —                                       | Paginated product table     |
| Product List   | Search          | ProductController@index   | Product | products | search query param                      | Filtered table              |
| Product Create | Show form       | ProductController@create  | Category| categories | —                                     | Create form view            |
| Product Create | Submit form     | ProductController@store   | Product | products | StoreProductRequest                     | Redirect → list + success toast |
| Product Edit   | Show form       | ProductController@edit    | Product | products | —                                       | Edit form pre-filled        |
| Product Edit   | Submit update   | ProductController@update  | Product | products | UpdateProductRequest                    | Redirect → list + success toast |
| Product Detail | View            | ProductController@show    | Product | products | —                                       | Detail view                 |
| Product List   | Delete          | ProductController@destroy | Product | products | Check no sale_details reference         | Redirect → list + success toast |

StoreProductRequest / UpdateProductRequest validates:
- `name`: required|string|max:255
- `category_id`: required|exists:categories,id
- `price`: required|numeric|min:0
- `stock`: required|integer|min:0
- `unit`: required|string|max:50
- `is_active`: boolean

---

## 4. Kategori (Categories)

| Screen           | Action        | Controller@method          | Model    | Table      | Validation                    | Result                |
|------------------|---------------|---------------------------|----------|------------|-------------------------------|-----------------------|
| Category List    | View list     | CategoryController@index    | Category | categories | —                             | Category table        |
| Category Create  | Show form     | CategoryController@create   | —        | —          | —                             | Create form           |
| Category Create  | Submit        | CategoryController@store    | Category | categories | StoreCategoryRequest          | Redirect + toast      |
| Category Edit    | Show form     | CategoryController@edit     | Category | categories | —                             | Edit form             |
| Category Edit    | Submit update | CategoryController@update   | Category | categories | UpdateCategoryRequest         | Redirect + toast      |
| Category List    | Delete        | CategoryController@destroy  | Category | categories | Check no products linked      | Redirect + toast      |

StoreCategoryRequest validates:
- `name`: required|string|max:255|unique:categories
- `description`: nullable|string|max:1000

---

## 5. Pelanggan (Customers)

| Screen           | Action        | Controller@method           | Model    | Table     | Validation                   | Result                    |
|------------------|---------------|----------------------------|----------|-----------|------------------------------|---------------------------|
| Customer List    | View list     | CustomerController@index    | Customer | customers | —                            | Paginated customer table  |
| Customer List    | Search        | CustomerController@index    | Customer | customers | search query param           | Filtered table            |
| Customer Create  | Show form     | CustomerController@create   | —        | —         | —                            | Create form               |
| Customer Create  | Submit        | CustomerController@store    | Customer | customers | StoreCustomerRequest         | Redirect + toast          |
| Customer Profile | View          | CustomerController@show     | Customer, Sale, CustomerSegment | customers, sales, customer_segments | — | Profile + history + segment |
| Customer Edit    | Show form     | CustomerController@edit     | Customer | customers | —                            | Edit form                 |
| Customer Edit    | Submit update | CustomerController@update   | Customer | customers | UpdateCustomerRequest        | Redirect + toast          |
| Customer List    | Delete        | CustomerController@destroy  | Customer | customers | Soft-check linked sales      | Redirect + toast          |

StoreCustomerRequest validates:
- `name`: required|string|max:255
- `email`: nullable|email|unique:customers
- `phone`: nullable|string|max:20
- `address`: nullable|string|max:500

---

## 6. Transaksi (Sales)

| Screen       | Action        | Controller@method      | Model             | Table                  | Validation           | Result                    |
|--------------|---------------|------------------------|-------------------|------------------------|----------------------|---------------------------|
| Sale List    | View list     | SaleController@index    | Sale, Customer    | sales, customers       | —                    | Paginated invoice list    |
| Sale List    | Filter        | SaleController@index    | Sale              | sales                  | date/status query    | Filtered list             |
| Sale Create  | Show form     | SaleController@create   | Customer, Product | customers, products    | —                    | Create form               |
| Sale Create  | Submit        | SaleController@store    | Sale, SaleDetail  | sales, sale_details    | StoreSaleRequest     | DB transaction → redirect |
| Sale Detail  | View          | SaleController@show     | Sale, SaleDetail  | sales, sale_details    | —                    | Invoice detail view       |
| Sale List    | Delete/Cancel | SaleController@destroy  | Sale, SaleDetail  | sales, sale_details    | —                    | DB transaction → redirect |

StoreSaleRequest validates:
- `customer_id`: required|exists:customers,id
- `sale_date`: required|date
- `status`: required|in:paid,pending
- `items`: required|array|min:1
- `items.*.product_id`: required|exists:products,id
- `items.*.quantity`: required|integer|min:1
- `items.*.unit_price`: required|numeric|min:0
- `notes`: nullable|string

SaleService@createSale():
1. Begin DB transaction
2. Generate invoice_number (INV-YYYYMMDD-XXXX)
3. Create Sale record
4. For each item: create SaleDetail, reduce product stock
5. Calculate and save total_amount
6. Commit transaction
7. Return Sale model

---

## 7. Analisis Penjualan (Analytics)

| Screen    | Action        | Controller@method          | Model(s)              | Table(s)                              | Result              |
|-----------|---------------|---------------------------|----------------------|---------------------------------------|---------------------|
| Analytics | Load page     | AnalyticsController@index  | Sale, Product, Customer | sales, sale_details, products, categories | Analytics view with chart data |
| Analytics | Change period | AnalyticsController@index  | Sale                 | sales, sale_details                   | Re-rendered charts  |

AnalyticsService aggregates:
- `getRevenueSeries(period)` → date labels + revenue values
- `getTransactionSeries(period)` → date labels + count values
- `getTopProducts(limit)` → product name + total revenue
- `getTopCustomers(limit)` → customer name + total spending
- `getCategoryBreakdown()` → category name + revenue

---

## 8. Segmentasi Pelanggan (AI Segmentation)

| Screen            | Action             | Controller@method               | Model                          | Table                              | Result                        |
|-------------------|--------------------|---------------------------------|-------------------------------|-------------------------------------|-------------------------------|
| Segmentation Home | View               | SegmentationController@index     | SegmentationRun, CustomerSegment | segmentation_runs, customer_segments | Latest run summary           |
| Segmentation Home | Trigger new run    | SegmentationController@run       | Customer, Sale, SegmentationRun, CustomerSegment | all | New run results stored → redirect |
| Segmentation Home | View run detail    | SegmentationController@show      | SegmentationRun, CustomerSegment | segmentation_runs, customer_segments | Run detail with clusters      |

SegmentationController@run():
1. Validate minimum customer count (≥ 10)
2. Collect all customers with sales
3. Call RFMService@calculateRFM() → array of {customer_id, recency, frequency, monetary}
4. Call AISegmentationService@segment(rfmData, k=3)
5. On success: create SegmentationRun record
6. Create CustomerSegment record for each customer assignment
7. Call RecommendationService@generateFromRun(run)
8. Redirect to run detail page

AISegmentationService@segment():
1. POST to Python AI service: POST {AI_SERVICE_URL}/api/segment-customers
2. Validate HTTP 200 response
3. Validate JSON schema
4. Return structured result or throw AIServiceException

---

## 9. Rekomendasi AI

| Screen               | Action      | Controller@method                | Model           | Table           | Result                  |
|----------------------|-------------|----------------------------------|----------------|-----------------|-------------------------|
| Recommendation Feed  | View list   | RecommendationController@index   | Recommendation | recommendations | Priority-sorted card list |
| Recommendation Detail | View       | RecommendationController@show    | Recommendation | recommendations | Full detail view        |

Recommendations are auto-generated by RecommendationService after each segmentation run.
Not user-created. Not manually editable.

---

## 10. Laporan (Reports)

| Screen        | Action        | Controller@method        | Model(s)         | Table(s)          | Result              |
|---------------|---------------|--------------------------|-----------------|-------------------|---------------------|
| Report Index  | View          | ReportController@index   | Sale, Product   | sales, products   | Report selector     |
| Export PDF    | Download PDF  | ReportController@export  | Sale, Product   | sales, products   | PDF file download   |
| Export CSV    | Download CSV  | ReportController@export  | Sale, Product   | sales, products   | CSV file download   |

ReportService@compileSalesReport(startDate, endDate):
- Aggregates sale totals, product details, customer data
- Formats for PDF via laravel-dompdf or CSV via League\Csv

---

## 11. Pengaturan (Settings)

| Screen   | Action          | Controller@method          | Model | Table | Validation              | Result               |
|----------|-----------------|---------------------------|-------|-------|-------------------------|----------------------|
| Settings | View            | SettingsController@index   | User  | users | —                       | Settings form        |
| Settings | Update profile  | SettingsController@update  | User  | users | UpdateProfileRequest    | Redirect + toast     |
| Settings | Change password | SettingsController@password| User  | users | ChangePasswordRequest   | Redirect + toast     |

---

## 12. Service Class Responsibility Summary

| Service Class             | Methods                                      | Used by                         |
|---------------------------|----------------------------------------------|---------------------------------|
| `SaleService`             | `createSale()`, `cancelSale()`               | SaleController                  |
| `RFMService`              | `calculateRFM(customers)`                    | SegmentationController          |
| `AISegmentationService`   | `segment(rfmData, k)`, `healthCheck()`       | SegmentationController          |
| `RecommendationService`   | `generateFromRun(run)`                       | SegmentationController          |
| `AnalyticsService`        | `getRevenueSeries()`, `getTopProducts()`, etc | AnalyticsController             |
| `ReportService`           | `compileSalesReport()`, `exportPdf()`, `exportCsv()` | ReportController        |
