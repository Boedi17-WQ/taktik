# Implementation Roadmap
## Sistem Analisis Penjualan dan Rekomendasi Strategi Bisnis UMKM Berbasis AI

---

## Phase Overview

| Phase | Name                                   | Scope                                     |
|-------|----------------------------------------|-------------------------------------------|
| 0     | Design & Project Audit                 | Specification (this document set)         |
| 1     | Project Foundation                     | Laravel install, Tailwind, folder structure |
| 2     | Authentication & Application Shell     | Login, sidebar, layout, base components   |
| 3     | Database & Master Data                 | Migrations, seeders, CRUD (categories, products, customers) |
| 4     | Sales Transaction System               | Sale CRUD with multi-line items           |
| 5     | Sales Analytics Dashboard              | Dashboard KPIs + Analytics page           |
| 6     | RFM Customer Analysis                  | RFM computation + customer profile        |
| 7     | K-Means AI Customer Segmentation       | Python service + segmentation UI          |
| 8     | AI Business Recommendation Engine     | Recommendation generation + display       |
| 9     | Reports & Export                       | PDF/CSV export for all report types       |
| 10    | Testing, Security, Responsive QA       | Feature tests, security hardening, mobile |
| 11    | Deployment & Final Documentation       | Production config, README, full docs      |

---

## Phase 0 — Design & Project Audit

**Objective:** Convert requirements and design into an engineering-ready specification.

**Inputs:**
- Project brief
- Design screenshots / mockups

**Outputs:**
- `docs/information-architecture.md`
- `docs/ui-components.md`
- `docs/design-system.md`
- `docs/functional-map.md`
- `docs/ai-specification.md`
- `docs/database-plan.md`
- `docs/roadmap.md`

**Dependencies:** None.

**Completion criteria:**
- All 7 docs written and internally consistent
- Environment audit complete
- No unresolved critical unknowns

---

## Phase 1 — Project Foundation

**Objective:** Install Laravel, configure Tailwind CSS, establish project directory structure.

**Inputs:**
- Phase 0 docs
- Environment: PHP 8.5.10, Composer 2.10.3, Node 24.13.1, npm 11.8.0

**Outputs:**
- Laravel 11 installed at `d:\kuliah\semester5\pemrogramanFramework\projectLaravel`
- Tailwind CSS v3 configured with custom design tokens
- Vite config functional
- `tailwind.config.js` with brand tokens
- `app.css` with base styles and custom CSS variables
- Folder structure:
  ```
  app/
    Http/Controllers/
    Services/
    Models/
  resources/views/
    components/
    layouts/
    pages/
  docs/
  ai-service/
  ```
- `.env` configured (DB, APP_KEY, APP_URL, AI_SERVICE_URL)
- `config/ai.php` config file
- `php artisan serve` works
- `npm run dev` works

**Dependencies:** Phase 0 complete.

**Completion criteria:**
- `php artisan --version` shows Laravel 11.x
- `npm run dev` compiles without error
- Homepage renders with Tailwind styles applied
- `.env` has no placeholder values for critical keys

---

## Phase 2 — Authentication & Application Shell

**Objective:** Build secure login, persistent layout, sidebar, and all reusable base components.

**Inputs:**
- Phase 1 foundation
- `docs/design-system.md`
- `docs/ui-components.md`

**Outputs:**
- `AuthController` with login/logout
- Login page (`/login`) — exact design match
- App shell layout (`layouts/app.blade.php`)
- Sidebar component (`components/sidebar.blade.php`)
- Header component (`components/header.blade.php`)
- Page header component (`components/page-header.blade.php`)
- Base reusable components:
  - `btn`, `badge`, `alert`, `modal`, `empty-state`, `spinner`, `form-input`, `form-select`
- `/dashboard` route protected by auth middleware
- Redirect `/` → `/dashboard`
- Route for POST `/logout`
- Auth middleware applied to all app routes

**Dependencies:** Phase 1 complete.

**Completion criteria:**
- Cannot access `/dashboard` without logging in
- Login with seeded admin user succeeds
- Sidebar renders all nav items with correct active state
- Logout works and redirects to `/login`
- All base components render correctly
- Layout is responsive (mobile hamburger functional)

---

## Phase 3 — Database & Master Data

**Objective:** Create all migrations, seeders, factories, and CRUD for Categories, Products, Customers.

**Inputs:**
- Phase 2 shell
- `docs/database-plan.md`
- `docs/functional-map.md`

**Outputs:**
- All 9 migrations created in dependency-safe order
- All models with `$fillable`, relationships, and casts
- Factories: User, Category, Product, Customer, Sale, SaleDetail
- Seeders: UserSeeder (admin), CategorySeeder (8), ProductSeeder (30), CustomerSeeder (50)
- **CategoryController** — full CRUD
- **ProductController** — full CRUD with category filter
- **CustomerController** — full CRUD with search
- Form Request classes: StoreCategory, UpdateCategory, StoreProduct, UpdateProduct, StoreCustomer, UpdateCustomer
- Category/Product/Customer Blade views (list, create, edit, show)
- Flash messages on success/failure

**Dependencies:** Phase 2 complete.

**Completion criteria:**
- `php artisan migrate:fresh --seed` runs without error
- Category CRUD: create/read/update/delete all work
- Product CRUD with category filter works
- Customer CRUD with search works
- Validation errors display correctly on forms
- Foreign key constraints enforced (cannot delete category with products)

---

## Phase 4 — Sales Transaction System

**Objective:** Build multi-line sale creation, invoice view, and sales list with filters.

**Inputs:**
- Phase 3 (products, customers in DB)
- `docs/functional-map.md` (Section 6)

**Outputs:**
- `SaleService` with `createSale()` (DB transaction)
- **SaleController** with index, create, store, show, destroy
- `StoreSaleRequest` validation
- Sale list view (filterable by date, status)
- Sale create view (dynamic JS product line items, auto-calculate totals)
- Sale detail / invoice view
- Invoice number auto-generation: `INV-YYYYMMDD-XXXX`
- Stock deduction on sale creation
- `SaleSeeder` (200+ past sales spread over last 12 months)

**Dependencies:** Phase 3 complete.

**Completion criteria:**
- Can create a sale with 1–N product lines
- Total calculated correctly from line items
- Stock reduces on sale creation
- Invoice number generated and unique
- DB transaction: if one line fails, whole sale rolls back
- Cancelled sales excluded from business totals
- Sale list filters by date range and status correctly

---

## Phase 5 — Sales Analytics Dashboard

**Objective:** Build dashboard KPIs + full analytics page with Chart.js charts.

**Inputs:**
- Phase 4 data (sales seeded)
- `docs/ui-components.md` (KPI card, chart components)

**Outputs:**
- `AnalyticsService` with all aggregation methods
- **DashboardController@index** with all KPI + chart data
- **AnalyticsController@index** with period selector
- Dashboard view (4 KPI cards + trend chart + segment donut + recent transactions)
- Analytics view (period picker + revenue line + tx line + top products bar + top customers bar + category donut)
- Chart.js integration (CDN or npm)
- `kpi-card` component rendered from real data
- Period filter (7d/30d/90d/1y/custom) working

**Dependencies:** Phase 4 complete (sale data available).

**Completion criteria:**
- KPI cards show real aggregated numbers
- Sales trend chart shows correct data for selected period
- Top products chart is accurate
- Period filter changes all charts simultaneously
- Dashboard loads in < 2 seconds with 500 sales records
- Empty state shown correctly when no data

---

## Phase 6 — RFM Customer Analysis

**Objective:** Compute RFM scores, display on customer profiles and RFM analysis page.

**Inputs:**
- Phase 4 (sales data)
- `docs/ai-specification.md` (Section 2)

**Outputs:**
- `RFMService@calculateRFM()`
- `RFMService@calculateForCustomer(customer)`
- Customer profile page updated with RFM score display
- RFM Analysis page (`/rfm`) — table of all customers with R/F/M scores
- RFM score sorting and filtering
- RFM distribution mini-charts (histograms)

**Dependencies:** Phase 5 complete.

**Completion criteria:**
- RFM calculated correctly for all customers with sales
- Customer profile shows correct R/F/M values
- RFM table sortable by each score
- RFM scores match manual verification against raw sale data

---

## Phase 7 — K-Means AI Customer Segmentation

**Objective:** Build Python AI service + Laravel integration + segmentation UI.

**Inputs:**
- Phase 6 (RFM data)
- `docs/ai-specification.md` (full)

**Outputs:**
- Python `ai-service/` fully built (FastAPI, K-Means, cluster interpreter)
- `requirements.txt` with pinned versions
- `AISegmentationService` in Laravel
- `SegmentationController` with index, run, show
- `SegmentationRun`, `CustomerSegment` models
- Segmentation home view (trigger button + latest run summary)
- Segmentation run detail view:
  - 3 segment cards
  - Scatter plot (Chart.js)
  - Customer-segment table
- Error handling for AI service unavailable

**Dependencies:** Phase 6 complete.
**External dependency:** Python AI service must be running at configured URL.

**Completion criteria:**
- Python service starts with `uvicorn main:app --port 8001`
- GET /api/health returns `{"status":"ok"}`
- Triggering segmentation from UI:
  1. Calls Python service
  2. Returns correct cluster assignments
  3. Stores SegmentationRun + CustomerSegments
  4. Redirects to run detail
- Segment cards show correct counts/percentages
- Scatter plot renders with colored clusters
- Error message shown if Python service is down

---

## Phase 8 — AI Business Recommendation Engine

**Objective:** Implement rule-based recommendation generation and display.

**Inputs:**
- Phase 7 (segmentation runs in DB)
- `docs/ai-specification.md` (Section 5)

**Outputs:**
- `RecommendationService@generateFromRun(run)`
- `Recommendation` model
- **RecommendationController** with index, show
- Recommendation feed view (priority-ordered cards with colored borders)
- Recommendation detail view
- Dashboard updated to show top 3 latest recommendations
- Customer profile updated to show segment + link to recommendation

**Dependencies:** Phase 7 complete.

**Completion criteria:**
- After segmentation run, recommendations auto-generated
- Feed shows correct priority ordering (high → medium → low)
- Each recommendation has non-empty evidence array
- Detail page shows full recommendation with extended evidence
- Dashboard recommendation preview cards work

---

## Phase 9 — Reports & Export

**Objective:** Build report index and PDF/CSV export for all report types.

**Inputs:**
- Phase 8 (all data available)

**Outputs:**
- `ReportService` with compile methods and exporters
- **ReportController** with index and export
- Reports index view (report type selector + date range)
- Report preview view (HTML table)
- PDF export (laravel-dompdf)
- CSV export (League\Csv or built-in response streaming)
- Report types: Sales, Top Products, Customers, Segmentation

**Dependencies:** Phase 8 complete.

**Completion criteria:**
- Sales report PDF downloads correctly for any date range
- CSV export has correct headers and data
- All 4 report types work
- Date range filter is applied correctly
- PDF is formatted cleanly (not raw HTML dump)

---

## Phase 10 — Testing, Security, Responsive QA

**Objective:** Harden the application with tests, security checks, and responsive polish.

**Inputs:**
- Phases 1–9 complete

**Outputs:**
- Feature tests:
  - AuthTest (login/logout/protected routes)
  - ProductTest (CRUD)
  - SaleTest (create with multiple items, totals, stock)
  - SegmentationTest (mock AI service)
  - RecommendationTest
- Security checklist verified:
  - CSRF on all forms
  - Mass assignment protection ($fillable on all models)
  - Input validation on all controllers
  - Auth middleware on all protected routes
  - No hardcoded credentials
  - SQL injection: Eloquent/query builder only (no raw string interpolation)
- Responsive QA on sm/md/lg breakpoints
- Performance: N+1 queries eliminated (eager loading with())
- Error pages: 404, 403, 500 styled consistently

**Dependencies:** Phase 9 complete.

**Completion criteria:**
- `php artisan test` passes all test classes
- No SQL injection vectors
- No XSS vulnerabilities in Blade (all {{ }} used, not {!! !!} for user content)
- Mobile layout renders correctly on 375px viewport
- All KPI numbers remain correct under concurrent access

---

## Phase 11 — Deployment & Final Documentation

**Objective:** Prepare for production and complete all documentation.

**Inputs:**
- Phase 10 complete

**Outputs:**
- `README.md` with setup instructions
- `docs/architecture.md` — full system architecture
- `docs/api.md` — Python service API docs
- `docs/development.md` — local dev setup guide
- `.env.example` for both Laravel and Python service
- `ai-service/requirements.txt` finalized
- `php artisan optimize` passes
- `npm run build` produces clean production assets
- Production `.env` checklist documented

**Dependencies:** Phase 10 complete.

**Completion criteria:**
- New developer can set up the project from README alone
- All docs reflect the actual implementation
- No outdated references in documentation
- `php artisan test` still passes on fresh install from README

---

## Dependency Graph

```
Phase 0 (Spec)
    │
    ▼
Phase 1 (Laravel + Tailwind)
    │
    ▼
Phase 2 (Auth + Shell)
    │
    ▼
Phase 3 (DB + Master Data CRUD)
    │
    ▼
Phase 4 (Sales Transactions)
    │
    ▼
Phase 5 (Analytics + Dashboard)
    │
    ▼
Phase 6 (RFM)
    │
    ▼
Phase 7 (K-Means AI Service)
    │
    ▼
Phase 8 (Recommendations)
    │
    ▼
Phase 9 (Reports)
    │
    ▼
Phase 10 (Testing + QA)
    │
    ▼
Phase 11 (Docs + Deploy)
```
