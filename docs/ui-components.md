# UI Component Inventory v2.0 (Phase 0.5 Monochrome Refactor)
## Sistem Analisis Penjualan dan Rekomendasi Strategi Bisnis UMKM Berbasis AI

> Version: 2.0 - Updated to reflect monochrome design system.
> All former teal/blue/purple color references replaced with black/white/gray.

---

## 1. Layout Components

### 1.1 App Shell (layouts/app.blade.php)

Wraps every authenticated page.

Structure:
  body
    x-sidebar (260px)
    div.main-wrapper
      x-header (64px)
      main.content-area (padding: 24px)
        slot

Props: none (reads auth user internally).
States: sidebar expanded | collapsed (toggled by Alpine.js).

---

### 1.2 Sidebar (components/sidebar.blade.php)

Persistent left navigation.

Design:
  Background:   #FFFFFF (white variant, default)
  Border-right: 1px solid #E5E5E5
  Width:        260px (desktop), 48px (tablet icon-only), drawer (mobile)
  Logo area:    brand icon + product name text

Navigation items:
  Icon:         24px Heroicon (outline)
  Label:        14px / 500 / #525252 (default), #111111 (hover)
  Hover state:  background #F5F5F5
  Active state: background #111111, text #FFFFFF

Bottom section: user avatar + name + logout button

Groups: plain navigation (no category headers required for simple sidebar)

Blade: @foreach over static  array.

---

### 1.3 Header (components/header.blade.php)

Top bar of the app shell.

Props:  (page name),  (array of [label, url]).

Design:
  Height:        64px
  Background:    #FFFFFF
  Border-bottom: 1px solid #E5E5E5
  Left:          breadcrumb trail (14px / #666666)
  Right:         notification bell icon + user avatar + name

---

### 1.4 Page Header (components/page-header.blade.php)

Top section of each content page.

Props: ,  (optional),  (slot for buttons).

Design:
  Title:    24px / 700 / #111111
  Subtitle: 14px / 400 / #666666
  Actions:  right-aligned slot (primary CTA button)

---

## 2. Data Display Components

### 2.1 KPI Card (components/kpi-card.blade.php)

Summary metric tile used in Dashboard.

Props: , ,  (+X.X%),  (up|down), , .

Design:
  Background:    #FFFFFF
  Border:        1px solid #E5E5E5
  Border-radius: 10px
  Shadow:        0 1px 3px rgba(0,0,0,0.08)
  Padding:       24px

Structure:
  Label:      12px / 500 / #666666 / uppercase letter-spacing
  Icon:       20px Heroicon in 40px circle, background #F5F5F5, color #525252
  Value:      32px / 700 / #111111 (animated with numberTicker on load)
  Change:     13px / 500 - color #16A34A (up) or #DC2626 (down), arrow icon
  Period note: 12px / 400 / #8A8A8A

States:
  Loading: skeleton shimmer (gray bars)
  No data: value shows dash

Magic UI: Magic Card spotlight effect applied (see docs/magic-ui.md #3.1).
Magic UI: Number Ticker for value animation (see docs/magic-ui.md #3.3).

NOTE: No per-card accent colors. All 4 KPI cards use identical monochrome styling.
Former teal/blue/orange/purple icon backgrounds are REMOVED.

---

### 2.2 Stat Card (components/stat-card.blade.php)

Smaller metric box used in Recommendations and Segmentation pages.

Props: , , .

Design:
  White card, icon left (20px / #737373), label + value right, compact padding (16px).
  No accent colors.

---

### 2.3 Segment Card (components/segment-card.blade.php)

Displays one customer segment result block.

Props: , , , , , ,  (array),  (1|2|3).

Design:
  Background:    #FFFFFF
  Border:        1px solid #E5E5E5
  Border-top:    3px solid - rank 1: #111111, rank 2: #737373, rank 3: #D4D4D4
  Border-radius: 10px

Structure:
  Segment label:    18px / 700 / #111111
  Percentage badge: dark badge (bg #111111, text #FFFFFF) top-right
  RFM averages row: 13px / #666666
  Characteristics:  14px bullet list / #111111

Segment differentiation via border-top darkness (rank), NOT color.

---

### 2.4 Recommendation Card (components/recommendation-card.blade.php)

Single AI recommendation in the feed.

Props:  (high|medium|low), , , ,  (array), .

Design:
  Background:    #FFFFFF
  Border:        1px solid #E5E5E5
  Border-left:   3px solid based on priority:
    high:    #111111
    medium:  #737373
    low:     #D4D4D4
  Border-radius: 10px
  Padding:       20px

Structure:
  Category badge: default badge (bg #F5F5F5, text #525252)
  Priority badge: dark (high), outline (medium), muted (low)
  Title:          16px / 700 / #111111
  Description:    14px / 400 / #666666
  Evidence:       13px bullets / #525252
  CTA button:     secondary variant (Lihat Detail)

Magic UI: Magic Card spotlight on high-priority cards (see docs/magic-ui.md #3.1).

Priority indication is GRAYSCALE ONLY. No red/yellow/green borders.
Former colored priority borders (red=high, yellow=medium, green=low) are REMOVED.

---

### 2.5 AI Insight Panel (components/ai-insight-panel.blade.php)

Boxed highlight used on Dashboard and detail pages.

Props: , , ,  (optional array with label and href).

Design:
  Background:    #111111 (dark surface - monochrome AI identity)
  Border:        none
  Border-radius: 10px
  Padding:       24px
  Text:          #FFFFFF (primary), #A3A3A3 (secondary)
  Icon:          24px Heroicon (outline) / #FFFFFF

Structure:
  AI label:    12px / 600 / #A3A3A3 / uppercase
  Title:       18px / 600 / #FFFFFF
  Content:     14px / 400 / #D4D4D4
  Divider:     1px solid #262626
  Rekomendasi: 12px / 500 / #A3A3A3 / uppercase (section label)
  CTA button:  secondary-on-dark variant (border #404040, text #FFFFFF)

Magic UI: Magic Card spotlight (white, low opacity on dark surface).
Magic UI: Border Beam when fresh AI result is available.

Former teal background (#E6FAF7) and teal border are REMOVED.

---

## 3. Form Components

### 3.1 Form Input (components/form-input.blade.php)

Standard text/number/email/date/textarea input.

Props: , ,  (text|number|email|date|textarea), , , , .

Design:
  Label:       13px / 600 / #111111
  Input:       height 40px, border 1px #E5E5E5, radius 8px, bg #FFFFFF
  Focus:       border 1px #111111 + ring 2px rgba(17,17,17,0.15)
  Placeholder: #8A8A8A
  Error state: border #DC2626, helper text 12px / #DC2626 below

Former teal focus ring is REMOVED. Focus ring is now black.

---

### 3.2 Form Select (components/form-select.blade.php)

Dropdown select field.

Props: , ,  (assoc array), , , .

Design: same as form-input, with dropdown caret icon (Heroicon chevron-down).

---

### 3.3 Form Textarea

Handled via form-input with type=textarea.
rows prop (default 4).

---

## 4. Action Components

### 4.1 Button (components/btn.blade.php)

Reusable button.

Props:  (submit|button|link),  (primary|secondary|danger|ghost),  (sm|md|lg),  (if link),  (optional),  (bool, default false).

Variants:
| Variant   | Background  | Text    | Border              |
|-----------|-------------|---------|---------------------|
| primary   | #111111     | #FFFFFF | none                |
| secondary | #FFFFFF     | #111111 | 1px solid #E5E5E5   |
| danger    | #DC2626     | #FFFFFF | none                |
| ghost     | transparent | #525252 | none                |

When =true: applies .btn-shimmer class (AI actions only).

States:
  Hover:    primary -> #000000, secondary -> #F5F5F5 bg
  Active:   transform scale(0.98)
  Focus:    2px black ring offset
  Disabled: 40% opacity, cursor-not-allowed
  Loading:  spinner replaces label

Former primary color teal (#00C9A7) is REMOVED. Primary = #111111 (black).

---

### 4.2 Badge (components/badge.blade.php)

Inline status/category pill.

Props: ,  (success|warning|danger|default|dark|outline).

Variants:
| Variant | Background  | Text    |
|---------|-------------|---------|
| default | #F5F5F5     | #525252 |
| success | #DCFCE7     | #14532D |
| warning | #FEF3C7     | #92400E |
| danger  | #FEE2E2     | #991B1B |
| dark    | #111111     | #FFFFFF |
| outline | transparent | #525252 |

Border-radius: 9999px. Padding: 2px 10px. Font: 12px / 500.

Former teal and purple badge variants are REMOVED.

---

## 5. Feedback Components

### 5.1 Alert (components/alert.blade.php)

Inline notification bar.

Props:  (success|error|warning|info), , .

Design: thin left border (3px) + icon + message. Background is 5% tinted.
Info type uses gray styling (not blue - monochrome system).

---

### 5.2 Modal (components/modal.blade.php)

Dialog overlay for confirmations and compact forms.

Props: , ,  (sm|md|lg).
Slots: , default (body), .

Design:
  Overlay: rgba(0,0,0,0.5)
  Panel:   white, border-radius 12px, shadow-lg
  Header:  18px / 600 / #111111, border-bottom 1px #F0F0F0
  Footer:  border-top 1px #F0F0F0, right-aligned buttons

Powered by Alpine.js. ESC closes. Click outside closes.

---

### 5.3 Empty State (components/empty-state.blade.php)

Displayed when a list or page has no data.

Props: , , , , .

Design:
  Centered layout.
  Icon:        40px / #D4D4D4 (muted gray)
  Title:       18px / 600 / #111111
  Description: 14px / 400 / #666666
  CTA button:  primary variant (black)

---

### 5.4 Loading Spinner (components/spinner.blade.php)

Inline or overlay spinner.

Props:  (bool),  (sm|md|lg).

Design: dark gray SVG circular spinner (#525252). Overlay dims parent container.

Former teal spinner is REMOVED. Spinner = gray.

---

### 5.5 Toast (JS-driven, not a Blade component)

Transient success/error notification triggered after CRUD actions.

Position: top-right. Auto-dismiss after 3s.
Implemented via Alpine.js event dispatch.

Design: white card, thin left border (success=green, error=red, warning=amber), shadow-md.

---

## 6. Table Components

### 6.1 Data Table (components/data-table.blade.php)

Reusable table wrapper with responsive overflow handling.

Props:  (array),  (bool, default true).
Slot: table body rows (tr elements).

Design:
  Header:
    Background: #F5F5F5
    Text:       12px / 600 / #525252 / uppercase / tracking-wider
    Padding:    12px 16px

  Row:
    Background:    #FFFFFF
    Border-bottom: 1px solid #F0F0F0
    Text:          14px / 400 / #111111
    Padding:       12px 16px
    Hover:         background #FAFAFA

  Action column: right-aligned, icon buttons 16px / #737373

Former striped rows (#F8FAFC) and teal hover (#F0FDF9) are REMOVED.
Hover state is now #FAFAFA (near-white gray).

---

### 6.2 Pagination (Blade - Laravel default styled)

Standard Laravel links() styled with Tailwind.
Active page: black button, white text.
Previous/Next: secondary button style.

---

## 7. Chart Components

Charts are rendered via Chart.js (CDN). Each wrapped in a standard card component.

### 7.1 Line Chart - Sales Trend
Container: canvas#salesTrendChart inside card.
Data: passed as @json() into inline script.
Color: primary series #111111, area fill rgba(17,17,17,0.05).

### 7.2 Donut Chart - Customer Segments
Container: canvas#segmentDonut.
3 segments differentiated with grayscale:
  Rank 1 (High Value):  #111111
  Rank 2 (Potential):   #737373
  Rank 3 (Inactive):    #D4D4D4

Former teal/blue segment colors are REMOVED.

### 7.3 Bar Chart - Top Products / Top Customers
Container: canvas#topProductsChart.
Horizontal bar variant.
Bar color: #111111 (primary) with hover #525252.

### 7.4 Scatter Plot - Segmentation Clusters
Container: canvas#segmentScatter.
Data points by cluster: #111111, #737373, #D4D4D4.

All Chart.js defaults set per docs/design-system.md Section 14.2.

---

## 8. Magic UI Native Components

These components implement Magic UI visual effects natively without React.
See docs/magic-ui.md for full specification.

### 8.1 Magic Card Wrapper (components/magic-card.blade.php)
Blade wrapper applying the CSS spotlight mouse-tracking effect.
Props:  (additional CSS classes),  (bool - dark AI panel variant).

### 8.2 CSS Animation Classes (in resources/css/app.css)
.blur-fade, .blur-fade-d1 through .blur-fade-d4  - entrance animation
.btn-shimmer                                       - AI action button shimmer
.border-beam-wrapper                               - AI processing state beam
.login-bg                                          - dot pattern background

### 8.3 Alpine.js Components (in resources/js/app.js)
magicCard()      - mouse tracking spotlight for cards
numberTicker()   - count-up animation for KPI values

---

## 9. Component - Screen Mapping

| Component            | Login | Dashboard | Products | Categories | Customers | Sales | Analytics | Segmentation | Recommendations | Reports |
|----------------------|:-----:|:---------:|:--------:|:----------:|:---------:|:-----:|:---------:|:------------:|:---------------:|:-------:|
| kpi-card             |       | YES       |          |            |           |       |           |              |                 |         |
| stat-card            |       |           |          |            |           |       |           | YES          | YES             |         |
| segment-card         |       | YES       |          |            |           |       |           | YES          |                 |         |
| recommendation-card  |       | YES       |          |            |           |       |           |              | YES             |         |
| ai-insight-panel     |       | YES       |          |            |           |       |           | YES          | YES             |         |
| data-table           |       | YES       | YES      | YES        | YES       | YES   | YES       | YES          | YES             | YES     |
| form-input           |       |           | YES      | YES        | YES       | YES   |           |              |                 |         |
| form-select          |       |           | YES      |            | YES       | YES   |           |              |                 |         |
| btn                  |       | YES       | YES      | YES        | YES       | YES   | YES       | YES          | YES             | YES     |
| badge                |       | YES       | YES      | YES        | YES       | YES   |           | YES          | YES             | YES     |
| alert                |       |           | YES      | YES        | YES       | YES   |           | YES          |                 |         |
| modal                |       |           | YES      | YES        | YES       | YES   |           |              |                 |         |
| empty-state          |       | YES       | YES      | YES        | YES       | YES   | YES       | YES          | YES             | YES     |
| spinner              |       |           |          |            |           |       | YES       | YES          |                 |         |
| page-header          |       | YES       | YES      | YES        | YES       | YES   | YES       | YES          | YES             | YES     |
| magic-card           |       | YES       |          |            |           |       |           |              | YES             |         |
| Line Chart           |       | YES       |          |            |           |       | YES       |              |                 |         |
| Donut Chart          |       | YES       |          |            |           |       | YES       |              |                 |         |
| Bar Chart            |       |           |          |            |           |       | YES       |              |                 |         |
| Scatter Plot         |       |           |          |            |           |       |           | YES          |                 |         |
| blur-fade classes    |       | YES       |          |            |           |       | YES       | YES          | YES             |         |
| btn-shimmer          |       |           |          |            |           |       |           | YES          |                 |         |
| border-beam          |       | YES       |          |            |           |       |           | YES          |                 |         |
| login-bg dot pattern | YES   |           |          |            |           |       |           |              |                 |         |
