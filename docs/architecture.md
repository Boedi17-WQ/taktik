# System Architecture
## UMKM AI Business Intelligence Application

---

## 1. Architecture Overview

```
Browser
  │
  ▼
Laravel Application (PHP 8.5 / Laravel 13)
  ├── Blade + Tailwind CSS v4 + Alpine.js
  ├── Controllers → Services → Models → MySQL
  └── AISegmentationService ──HTTP──►  Python AI Service (FastAPI)
                                          ├── RFM Preprocessor
                                          ├── K-Means (scikit-learn)
                                          └── Cluster Interpreter
```

---

## 2. Technology Decisions

| Layer | Technology | Version | Reason |
|-------|-----------|---------|--------|
| Backend | Laravel | 13.x | Mature MVC, Eloquent ORM, Artisan |
| Language | PHP | 8.5.10 | Existing XAMPP setup |
| Frontend | Blade + Tailwind CSS | v4 (via @tailwindcss/vite) | SSR, no JS framework needed |
| JS Framework | Alpine.js | 3.x | Lightweight reactivity for sidebar, modals |
| Bundler | Vite | 8.x | Laravel Vite plugin for HMR |
| Database | MySQL/MariaDB | 10.4.32 | XAMPP, relational integrity |
| AI Runtime | Python + FastAPI | 3.14 / 0.110+ | scikit-learn, pandas, numpy |
| ML Algorithm | K-Means + RFM | scikit-learn | Interpretable customer clustering |
| Charts | Chart.js | CDN | Lightweight, no bundling required |

---

## 3. Layer Responsibilities

### 3.1 Blade Views
- Render HTML on the server
- No business logic
- Only: display data, form inputs, conditionals

### 3.2 Controllers
- Handle HTTP request/response
- Validate via Form Requests
- Delegate to Services
- Return views or redirects
- No SQL queries directly

### 3.3 Services
- All business logic lives here
- Services are injected into controllers
- Services call Models/Repositories

| Service | Responsibility |
|---------|----------------|
| `SaleService` | Create/cancel sales with DB transactions |
| `RFMService` | Calculate Recency/Frequency/Monetary per customer |
| `AISegmentationService` | HTTP calls to Python AI service |
| `RecommendationService` | Generate recommendations from cluster data |
| `AnalyticsService` | Aggregate queries for charts |
| `ReportService` | Compile + export reports |

### 3.4 Models (Eloquent)
- Define `$fillable`, relationships, casts
- No business logic beyond scopes/accessors

### 3.5 Python AI Service
- Receives RFM data from Laravel via HTTP POST
- Runs StandardScaler + K-Means
- Interprets clusters by centroid ranking
- Returns structured JSON

---

## 4. Request Lifecycle (Segmentation)

```
User clicks "Jalankan Segmentasi"
  │
  POST /segmentation/run
  │
  SegmentationController@run
  │
  └─► RFMService@calculateRFM()        ← reads customers + sales from DB
        │
        returns: [{customer_id, recency, frequency, monetary}, ...]
        │
  └─► AISegmentationService@segment()  ← HTTP POST to Python service
        │
        Python: validate → scale → K-Means → interpret → build response
        │
        returns: {success, clusters, customers, summary}
        │
  └─► Store SegmentationRun in DB
  └─► Store CustomerSegment rows in DB
  └─► RecommendationService@generateFromRun()
  │
  redirect /segmentation/{run_id}
```

---

## 5. Database Architecture

9 tables in dependency order:
1. users
2. categories
3. products (FK: categories)
4. customers
5. sales (FK: customers)
6. sale_details (FK: sales, products)
7. segmentation_runs
8. customer_segments (FK: segmentation_runs, customers)
9. recommendations (FK: segmentation_runs)

See: `docs/database-plan.md` for full schema.

---

## 6. AI Service Architecture

See: `docs/ai-specification.md` for full spec.

```
POST /api/segment-customers
  Input: [{customer_id, recency, frequency, monetary}]
  ↓
  rfm_preprocessor.py  → DataFrame + StandardScaler
  ↓
  kmeans_service.py    → KMeans.fit_predict()
  ↓
  cluster_interpreter.py → rank by (1/R)×F×M → assign labels
  ↓
  response_builder.py  → build JSON response
  ↓
  Output: {success, k, clusters, customers, summary}
```

---

## 7. Frontend Architecture

```
app.css (Tailwind v4 @theme)
  └── Design tokens (colors, typography, spacing)
  └── Component classes (.card, .btn, .badge, .sidebar, etc.)
  └── Responsive rules

app.js (Alpine.js)
  └── appShell()        → sidebar toggle
  └── numberTicker()    → animated KPI numbers
  └── toastManager()    → flash notifications
  └── confirmDialog()   → delete confirmations
```

---

## 8. Security Architecture

| Concern | Implementation |
|---------|----------------|
| Authentication | Laravel session auth (Phase 2) |
| Authorization | Gates + Policies per resource (Phase 2) |
| CSRF | Laravel @csrf on all forms |
| Input validation | Form Request classes per action |
| Mass assignment | $fillable on all models |
| SQL injection | Eloquent ORM / query builder only |
| XSS | Blade {{ }} escaping (no {!! !!} for user content) |
| Passwords | bcrypt (BCRYPT_ROUNDS=12) |
| Secrets | .env only, never hardcoded |

---

## 9. Responsive Strategy

| Breakpoint | Sidebar |
|------------|---------|
| Mobile < 1024px | Hidden, opens as overlay on hamburger |
| Desktop ≥ 1024px | Fixed 260px, always visible |

Grid layouts use Tailwind responsive prefixes:
- `grid-cols-1 md:grid-cols-2 xl:grid-cols-4` (KPI cards)
- `xl:col-span-2` (chart sections)
