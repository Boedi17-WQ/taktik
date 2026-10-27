# Design System v3.0 (Strict Monochrome Override)
## Sistem Analisis Penjualan dan Rekomendasi Strategi Bisnis UMKM Berbasis AI

> Version: 3.0 - STRICT Monochrome Override
> Design Philosophy: CONTENT FIRST - analytics-driven, calm, professional, minimal.

---

## 1. Color System (Strict Monochrome)

The application uses a strict monochrome design system. No colored elements are allowed.

### 1.1 Core Colors

| Token                  | Value     | CSS Variable             | Usage                                      |
|------------------------|-----------|--------------------------|---------------------------------------------|
| color-black            | #000000   | --color-black            | Primary action, high-emphasis elements      |
| color-surface-dark     | #111111   | --color-surface-dark     | Primary text, dark surfaces                 |
| color-surface-dark-2   | #1A1A1A   | --color-surface-dark-2   | Secondary dark surfaces                     |
| color-white            | #FFFFFF   | --color-white            | Surfaces, backgrounds, reversed text        |
| color-bg-primary       | #FAFAFA   | --color-bg-primary       | Main application background                 |
| color-bg-secondary     | #F5F5F5   | --color-bg-secondary     | Hover states, subtle backgrounds            |
| color-border           | #E5E5E5   | --color-border           | Card borders, dividers                      |
| color-disabled         | #D4D4D4   | --color-disabled         | Disabled elements, subtle borders           |
| color-muted            | #A3A3A3   | --color-muted            | Muted UI, placeholders                      |
| color-text-secondary   | #737373   | --color-text-secondary   | Secondary text                              |
| color-text-dark        | #525252   | --color-text-dark        | Secondary dark text                         |

### 1.2 Functional / Status Indicators (Monochrome)

Status states must remain monochrome. Do not use red/green/orange.
Communicate status with text, icons, borders, patterns, and contrast.

| State     | Approach       | Border Color | Background Color |
|-----------|----------------|--------------|------------------|
| **Success** | `✓` Icon + Text | `#111111`    | `#F5F5F5`        |
| **Warning** | `!` Icon + Text | `#737373`    | `#F5F5F5`        |
| **Error**   | `×` Icon + Text | `#111111`    | `#F5F5F5`        |
| **Info**    | `i` Icon + Text | `#737373`    | `#F5F5F5`        |

### 1.3 What Is Strictly Forbidden

The following tokens, elements, and styles are ELIMINATED and must NOT be used:
- blue, navy, teal, cyan, green, yellow, orange, red, purple, pink
- Gradients with color
- Rainbow effects
- Colorful shadows or glow
- Colored icons
- Colored status badges (red error, green success, etc.)

---

## 2. Typography

### 2.1 Font Family

| Role        | Family                  | Source       |
|-------------|-------------------------|--------------|
| Primary UI  | Inter                   | Google Fonts |
| Mono / Code | JetBrains Mono          | Google Fonts |
| Fallback    | system-ui, sans-serif   | Browser      |

### 2.2 Type Scale

| Name        | Size | Weight | Line Height | Usage                        |
|-------------|------|--------|-------------|------------------------------|
| text-xs     | 12px | 500    | 1.4         | Labels, captions, badge text |
| text-sm     | 13px | 400    | 1.5         | Table cells, helper text     |
| text-base   | 14px | 400    | 1.6         | Body copy, descriptions      |
| text-md     | 16px | 500    | 1.5         | Card titles, sub-headings    |
| text-lg     | 18px | 600    | 1.4         | Section headings             |
| text-xl     | 24px | 700    | 1.3         | Page titles                  |
| text-kpi    | 32px | 700    | 1.1         | KPI metric values            |

---

## 3. Spacing System (8px base grid)

| Token   | Value | Tailwind equiv   | Usage                 |
|---------|-------|------------------|-----------------------|
| sp-1    | 4px   | p-1 / m-1        | Tight inline spacing  |
| sp-2    | 8px   | p-2 / m-2        | Button padding sm     |
| sp-3    | 12px  | p-3 / m-3        | Small card padding    |
| sp-4    | 16px  | p-4 / m-4        | KPI card gap          |
| sp-5    | 20px  | p-5 / m-5        | Card internal padding |
| sp-6    | 24px  | p-6 / m-6        | Section spacing       |
| sp-8    | 32px  | p-8 / m-8        | Page top padding      |

---

## 4. Border Radius

| Token        | Value  | Usage                            |
|--------------|--------|----------------------------------|
| radius-sm    | 4px    | Badges, small inner elements     |
| radius-md    | 6px    | Inputs, small buttons, tags      |
| radius-lg    | 8px    | Buttons (primary), form controls |
| radius-xl    | 12px   | Cards, panels, dropdowns         |
| radius-2xl   | 16px   | Modal dialogs, large cards       |
| radius-full  | 9999px | Pills, avatars, chip badges      |

---

## 5. Shadow System

| Token       | Value                          | Usage                   |
|-------------|--------------------------------|-------------------------|
| shadow-xs   | 0 1px 2px rgba(0,0,0,0.05)    | Very subtle lift        |
| shadow-sm   | 0 1px 3px rgba(0,0,0,0.1)     | Card default            |
| shadow-md   | 0 4px 6px rgba(0,0,0,0.07)    | Elevated card, dropdown |
| shadow-lg   | 0 10px 15px rgba(0,0,0,0.1)   | Modal dialog            |

Avoid: Large blur radii, colored shadows, neon glow.

---

## 6. Buttons

### 6.1 Variants

| Variant     | Background  | Text    | Border              | Usage                                 |
|-------------|-------------|---------|---------------------|---------------------------------------|
| primary     | #000000     | #FFFFFF | none                | Main CTA, submit actions              |
| secondary   | #FFFFFF     | #111111 | 1px solid #E5E5E5   | Secondary actions, cancel             |
| ghost       | transparent | #737373 | none                | Low-emphasis inline actions           |
| danger      | #111111     | #FFFFFF | none                | Converted to monochrome               |

---

## 7. Cards & Layout

### 7.1 KPI Card
  Background:    #FFFFFF
  Border:        1px solid #E5E5E5
  Border-radius: 12px
  Icon Bg:       #F5F5F5
  Icon Color:    #111111

### 7.2 Sidebar
  Background:   #000000
  Border-right: 1px solid #1A1A1A
  Text default: #A3A3A3
  Text hover:   #FFFFFF
  Active bg:    #FFFFFF
  Active text:  #000000

---

## 8. AI Visual Style

Artificial Intelligence must NOT be represented using purple neon effects.

AI visual identity should come from:
- typography
- information hierarchy
- subtle motion
- analytical visualizations
- intelligent layout
- micro-interactions

All AI effects must remain monochrome.

## 9. Magic UI Usage

Magic UI may be used selectively. Magic UI effects MUST be customized to monochrome.
- Magic Card: black/white grayscale only
- Border Beam: white/gray/black only
- Shimmer: white/gray only
- Blur Fade: subtle grayscale effect
- Number Ticker: standard monochrome typography
