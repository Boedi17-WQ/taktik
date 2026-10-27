# AI Specification
## Sistem Analisis Penjualan dan Rekomendasi Strategi Bisnis UMKM Berbasis AI

---

## 1. AI Pipeline Overview

```
Sales Transactions (DB)
        │
        ▼
  RFMService (Laravel)
  ┌─────────────────────────────────────┐
  │  For each customer:                 │
  │  Recency  = days since last sale    │
  │  Frequency = count of sales         │
  │  Monetary  = sum of total_amount    │
  └─────────────────────────────────────┘
        │
        ▼
  AISegmentationService (Laravel → HTTP)
        │
        POST /api/segment-customers
        │
        ▼
  Python AI Service (FastAPI)
  ┌─────────────────────────────────────┐
  │  1. Validate input                  │
  │  2. Build DataFrame                 │
  │  3. StandardScaler (normalize RFM)  │
  │  4. KMeans(n_clusters=K, ...)       │
  │  5. Predict cluster per customer    │
  │  6. Compute cluster centroids       │
  │  7. Interpret clusters by centroid  │
  │     characteristics                 │
  │  8. Assign business labels          │
  │  9. Compute silhouette score        │
  │  10. Return structured JSON         │
  └─────────────────────────────────────┘
        │
        ▼
  Laravel: Store results
  ┌─────────────────────────────────────┐
  │  Create SegmentationRun record      │
  │  Create CustomerSegment per customer│
  │  Call RecommendationService         │
  └─────────────────────────────────────┘
        │
        ▼
  RecommendationService (Laravel)
  ┌─────────────────────────────────────┐
  │  Analyze cluster statistics         │
  │  Match cluster profile → rules      │
  │  Generate 3–5 recommendations       │
  │  Assign priority and category       │
  │  Build evidence strings             │
  │  Store Recommendation records       │
  └─────────────────────────────────────┘
        │
        ▼
  UI: Segmentation + Recommendations pages
```

---

## 2. RFM Calculation (Laravel — RFMService)

### 2.1 Input

All customers who have at least 1 completed (paid or pending) sale.

Required DB query:
```php
Customer::has('sales')
    ->with(['sales' => fn($q) => $q->select('id','customer_id','sale_date','total_amount')])
    ->get()
```

### 2.2 Calculation

| Metric    | Formula                                                      |
|-----------|--------------------------------------------------------------|
| Recency   | `today() - max(sale_date)` in integer days                   |
| Frequency | `count(distinct sale_id)` per customer                       |
| Monetary  | `sum(total_amount)` per customer                             |

### 2.3 Output (per customer)

```json
{
  "customer_id": 12,
  "recency": 15,
  "frequency": 8,
  "monetary": 2500000.00
}
```

### 2.4 Validation before sending to AI

| Rule                             | Action on failure             |
|----------------------------------|-------------------------------|
| At least 10 customers with sales | Abort with user-facing error  |
| All recency values ≥ 0           | Clip to 0 if negative         |
| All frequency values ≥ 1         | Filter out 0-frequency        |
| All monetary values > 0          | Filter out 0-monetary         |

---

## 3. Python AI Service

### 3.1 Technology Stack

| Component    | Library / Version |
|--------------|------------------|
| Framework    | FastAPI ≥ 0.110  |
| ASGI server  | Uvicorn          |
| ML           | scikit-learn ≥ 1.4 |
| Data         | pandas, numpy    |
| Validation   | pydantic v2      |

### 3.2 Endpoints

#### GET /api/health

Response:
```json
{
  "status": "ok",
  "service": "UMKM AI Service",
  "version": "1.0.0"
}
```

---

#### POST /api/segment-customers

**Request payload:**

```json
{
  "customers": [
    {
      "customer_id": 1,
      "recency": 10,
      "frequency": 5,
      "monetary": 2500000.00
    },
    {
      "customer_id": 2,
      "recency": 45,
      "frequency": 1,
      "monetary": 150000.00
    }
  ],
  "k": 3
}
```

**Field constraints:**

| Field            | Type    | Constraints                    |
|------------------|---------|-------------------------------|
| customers        | array   | min 10 items                  |
| customer_id      | integer | positive, unique in array     |
| recency          | integer | ≥ 0                           |
| frequency        | integer | ≥ 1                           |
| monetary         | float   | > 0                           |
| k                | integer | 2 ≤ k ≤ 10, default 3        |

**Success response (HTTP 200):**

```json
{
  "success": true,
  "k": 3,
  "clusters": [
    {
      "cluster_id": 0,
      "label": "High Value Customers",
      "label_key": "high_value",
      "count": 120,
      "percentage": 34.3,
      "centroid": {
        "recency": 8.2,
        "frequency": 12.5,
        "monetary": 4500000.00
      },
      "characteristics": [
        "Pembelian sangat baru (avg 8 hari lalu)",
        "Frekuensi tinggi (avg 12.5 transaksi)",
        "Nilai belanja tinggi (avg Rp 4.500.000)"
      ]
    },
    {
      "cluster_id": 1,
      "label": "Potential Customers",
      "label_key": "potential",
      "count": 157,
      "percentage": 44.9,
      "centroid": {
        "recency": 32.1,
        "frequency": 4.2,
        "monetary": 850000.00
      },
      "characteristics": [
        "Pembelian cukup baru (avg 32 hari lalu)",
        "Frekuensi menengah (avg 4.2 transaksi)",
        "Nilai belanja menengah (avg Rp 850.000)"
      ]
    },
    {
      "cluster_id": 2,
      "label": "Inactive Customers",
      "label_key": "inactive",
      "count": 73,
      "percentage": 20.8,
      "centroid": {
        "recency": 112.5,
        "frequency": 1.3,
        "monetary": 95000.00
      },
      "characteristics": [
        "Belum belanja lama (avg 112 hari lalu)",
        "Frekuensi rendah (avg 1.3 transaksi)",
        "Nilai belanja rendah (avg Rp 95.000)"
      ]
    }
  ],
  "customers": [
    {
      "customer_id": 1,
      "cluster_id": 0,
      "segment_label": "High Value Customers",
      "segment_key": "high_value"
    }
  ],
  "summary": {
    "total_customers": 350,
    "inertia": 1234.56,
    "silhouette_score": 0.72,
    "run_duration_ms": 245
  }
}
```

**Error response (HTTP 422 — validation):**

```json
{
  "success": false,
  "error": "validation_error",
  "message": "Minimum 10 customers required for segmentation.",
  "details": {}
}
```

**Error response (HTTP 500 — processing error):**

```json
{
  "success": false,
  "error": "processing_error",
  "message": "K-Means clustering failed.",
  "details": {
    "reason": "Could not converge after 300 iterations"
  }
}
```

---

## 4. Cluster Interpretation Logic (Python)

K-Means cluster indices (0, 1, 2) carry no inherent meaning.
The service interprets clusters by comparing centroid values.

### 4.1 Interpretation Rules

After clustering, sort clusters by a **composite score**:

```
score = (1/recency_centroid) * frequency_centroid * monetary_centroid
```

- Cluster with **highest score** → `"High Value Customers"`
- Cluster with **lowest score** → `"Inactive Customers"`
- Remaining cluster → `"Potential Customers"`

This ensures labels are stable and meaningful regardless of which K-Means
cluster index was assigned at random.

### 4.2 Label Reference

| label_key       | label (Indonesian display)      | Color in UI  |
|-----------------|---------------------------------|--------------|
| `high_value`    | Pelanggan Bernilai Tinggi       | Teal #00C9A7 |
| `potential`     | Pelanggan Potensial             | Blue #4B7BEC |
| `inactive`      | Pelanggan Tidak Aktif           | Gray #94A3B8 |

---

## 5. Recommendation Engine (Laravel — RecommendationService)

### 5.1 Input

`SegmentationRun` object with eager-loaded cluster statistics.

### 5.2 Rule Engine

The recommendation engine uses a **rule-based system informed by cluster data**.
It is NOT a second ML model.

Rules are evaluated in priority order:

| # | Condition                                              | Category    | Priority | Title template                                   |
|---|--------------------------------------------------------|-------------|----------|--------------------------------------------------|
| 1 | inactive_cluster.percentage > 25%                      | retention   | high     | Jalankan program re-engagement untuk pelanggan tidak aktif |
| 2 | inactive_cluster.avg_recency > 90                      | marketing   | high     | Kampanye diskon reaktivasi untuk pelanggan lama  |
| 3 | high_value_cluster.percentage > 30%                    | retention   | medium   | Buat program loyalitas untuk pelanggan terbaik   |
| 4 | potential_cluster.percentage > 40%                     | marketing   | medium   | Tingkatkan frekuensi komunikasi ke pelanggan potensial |
| 5 | high_value_cluster.avg_monetary > 5× potential avg     | pricing     | medium   | Pertimbangkan tier pricing untuk segmen premium  |
| 6 | Always generated (base recommendation)                 | inventory   | low      | Analisis produk terlaris per segmen pelanggan    |

### 5.3 Evidence Building

Each recommendation includes evidence pulled from cluster data:

Example:
```
"Segmen Pelanggan Tidak Aktif (20.8% dari total pelanggan) rata-rata tidak belanja
selama 112 hari. Potensi kehilangan pendapatan: Rp X.XXX.XXX per bulan."
```

### 5.4 Output (stored in recommendations table)

```json
{
  "segmentation_run_id": 5,
  "category": "retention",
  "priority": "high",
  "title": "Jalankan program re-engagement untuk pelanggan tidak aktif",
  "description": "Sebanyak 20.8% pelanggan tidak melakukan pembelian selama lebih dari 90 hari...",
  "evidence": [
    "Segmen Inactive: 73 pelanggan (20.8%)",
    "Rata-rata hari sejak pembelian terakhir: 112 hari",
    "Rata-rata nilai belanja: Rp 95.000"
  ],
  "target_segment": "inactive"
}
```

---

## 6. Laravel ↔ Python Integration

### 6.1 Configuration

Environment variables:
```
AI_SERVICE_URL=http://127.0.0.1:8001
AI_SERVICE_TIMEOUT=30
AI_SERVICE_TOKEN=  # optional bearer token for future auth
```

### 6.2 HTTP Client Setup (Laravel)

```php
Http::timeout(config('ai.timeout'))
    ->baseUrl(config('ai.service_url'))
    ->acceptJson()
    ->post('/api/segment-customers', $payload);
```

### 6.3 Error Handling in Laravel

| HTTP status from Python | Laravel action                                        |
|-------------------------|-------------------------------------------------------|
| 200                     | Parse and store results                               |
| 422                     | Show validation error to user (data not sufficient)  |
| 500                     | Show "AI service error" message, log details          |
| Connection refused      | Show "AI service unavailable" message, log           |
| Timeout                 | Show "AI service timed out" message, log             |

All AI errors are logged to `storage/logs/laravel.log` with full request/response context.

---

## 7. Python AI Service Directory Structure

```
ai-service/
├── main.py                        # FastAPI app, CORS, router registration
├── requirements.txt               # pinned dependencies
├── .env.example                   # environment template
├── config.py                      # settings from env
├── routers/
│   ├── health.py                  # GET /api/health
│   └── segmentation.py            # POST /api/segment-customers
├── services/
│   ├── rfm_preprocessor.py        # DataFrame build + StandardScaler
│   ├── kmeans_service.py          # KMeans fit + predict
│   ├── cluster_interpreter.py     # Assign labels by centroid ranking
│   └── response_builder.py        # Build structured JSON response
└── schemas/
    ├── request.py                 # CustomerIn, SegmentRequest (Pydantic)
    └── response.py                # ClusterOut, SegmentResponse (Pydantic)
```

---

## 8. Validation Requirements Summary

| Layer     | What is validated                                           |
|-----------|-------------------------------------------------------------|
| Laravel   | Customer count ≥ 10 before calling AI                      |
| Laravel   | All RFM values are numeric and in valid range              |
| Python    | Pydantic schema validation on request body                 |
| Python    | k value: 2 ≤ k ≤ 10                                       |
| Python    | len(customers) ≥ k (cannot cluster fewer points than k)    |
| Laravel   | AI response has `success: true` before storing             |
| Laravel   | All customer_ids in response exist in local DB             |
