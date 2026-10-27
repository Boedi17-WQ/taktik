# UMKM AI BI
## Sistem Analisis Penjualan dan Rekomendasi Strategi Bisnis UMKM Berbasis Artificial Intelligence

A Laravel-based web application that empowers UMKM (small and medium businesses) with AI-driven sales analytics, customer segmentation using K-Means + RFM analysis, and explainable business strategy recommendations.

---

## Features

- 📊 **Dashboard** — KPI cards, sales trends, customer segment overview
- 🛒 **Sales Management** — Multi-line invoice creation with stock management
- 👥 **Customer Management** — Full customer profiles with purchase history
- 📦 **Product & Category Management** — Complete catalog CRUD
- 📈 **Sales Analytics** — Period-based charts (revenue, top products, top customers)
- 🎯 **RFM Analysis** — Recency / Frequency / Monetary scoring per customer
- 🤖 **AI Segmentation** — K-Means clustering (High Value / Potential / Inactive)
- 💡 **AI Recommendations** — Explainable, evidence-based business strategy recommendations
- 📄 **Reports** — PDF and CSV export

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 13, PHP 8.5 |
| Frontend | Blade, Tailwind CSS v4, Alpine.js |
| Database | MySQL / MariaDB |
| AI Service | Python 3.14, FastAPI, scikit-learn |
| Charts | Chart.js |

---

## Quick Start

### Requirements
- PHP ≥ 8.3, Composer 2.x
- Node.js ≥ 18, npm
- MySQL / MariaDB
- Python ≥ 3.10 (AI service only)
- XAMPP or equivalent

### Install

```bash
# 1. Install PHP dependencies
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Set up database (edit .env first)
php artisan migrate --seed

# 4. Install frontend dependencies
npm install

# 5. Start development servers (two terminals)
npm run dev          # Terminal 1: Vite HMR
php artisan serve    # Terminal 2: Laravel
```

Open **http://localhost:8000**

### AI Service (Phase 7+)

```bash
cd ai-service
pip install -r requirements.txt
uvicorn main:app --host 127.0.0.1 --port 8001 --reload
```

---

## Default Login

After seeding (Phase 3):
- **Email:** admin@umkm.ai
- **Password:** password

---

## Documentation

| Document | Description |
|----------|-------------|
| [docs/information-architecture.md](docs/information-architecture.md) | Navigation, routes, module definitions |
| [docs/design-system.md](docs/design-system.md) | Colors, typography, spacing, components |
| [docs/ui-components.md](docs/ui-components.md) | Blade component inventory |
| [docs/functional-map.md](docs/functional-map.md) | Screen → Controller → Model map |
| [docs/ai-specification.md](docs/ai-specification.md) | AI pipeline, API contract, cluster logic |
| [docs/database-plan.md](docs/database-plan.md) | Schema, relationships, migration order |
| [docs/architecture.md](docs/architecture.md) | System architecture, layer responsibilities |
| [docs/development.md](docs/development.md) | Local dev setup, env variables, commands |
| [docs/roadmap.md](docs/roadmap.md) | Phase-by-phase implementation plan |

---

## Project Status

| Phase | Description | Status |
|-------|-------------|--------|
| 0 | Design & Project Audit | ✅ Complete |
| 1 | Project Foundation | ✅ Complete |
| 2 | Authentication & App Shell | ⏳ Pending |
| 3 | Database & Master Data | ⏳ Pending |
| 4 | Sales Transaction System | ⏳ Pending |
| 5 | Sales Analytics Dashboard | ⏳ Pending |
| 6 | RFM Customer Analysis | ⏳ Pending |
| 7 | AI Customer Segmentation | ⏳ Pending |
| 8 | AI Recommendation Engine | ⏳ Pending |
| 9 | Reports & Export | ⏳ Pending |
| 10 | Testing & Security QA | ⏳ Pending |
| 11 | Deployment & Final Docs | ⏳ Pending |

---

## License

MIT
