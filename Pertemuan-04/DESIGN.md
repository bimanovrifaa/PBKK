# Design System: Student Management System (WPF) — Academic Registrar Console

## 0. Dials
VARIANCE: 6 | MOTION: 4 | DENSITY: 8

- **VARIANCE (6):** Asymmetric 2-column registrar workspace (340px fixed input rail on the left, fluid ledger workspace on the right). No centered hero, no three identical stat cards.
- **MOTION (4):** Tactile desktop restraint — crisp 1px press depression on buttons, subtle hover transitions on table rows and inputs, zero gratuitous bounce or glow.
- **DENSITY (8):** High-density data cockpit — 1px hairline borders, horizontal dividers, compact vertical spacing, and mandatory monospace tabular numbers for all NIM codes and statistical counters.

## 1. Atmosphere
An editorial academic registrar console built for daily administrative speed and clarity. Cool architectural paper (`#F8FAFC`) paired with crisp white ledger surfaces (`#FFFFFF`), ink-charcoal typography (`#0F172A`), and a single disciplined Cobalt Academic accent (`#1D4ED8`). Built to feel like a precision desktop instrument rather than a generic CRUD template.

## 1b. Signature element (mandatory, exactly one)
**The Cohort Telemetry Strip & Proportional Split Bar** — a hairline-divided horizontal ledger strip paired with a live proportional distribution bar (data/materiality layer) that visualizes cohort composition (Informatika vs. Sistem Informasi, Laki-laki vs. Perempuan) directly alongside monospaced tabular counters, derived from university registrar summary ledgers rather than generic floating stat cards.
Sustained in: the top cohort telemetry strip above the DataGrid, the hairline department indicator pills in each DataGrid row, and the active-record accent stripe on the left input rail.

## 2. Palette and roles
- **Paper Canvas** (`#F8FAFC`) — main window background
- **Ledger Surface** (`#FFFFFF`) — input rail, DataGrid container, form controls
- **Subtle Slate** (`#F1F5F9`) — DataGrid column headers, secondary button fill, row hover
- **Hairline Border** (`#E2E8F0`) — structural 1px dividers, table gridlines
- **Control Border** (`#CBD5E1`) — resting input and combobox borders
- **Ink Charcoal** (`#0F172A`) — primary headings, table values, tabular counters (never `#000000`)
- **Slate Secondary** (`#475569`) — field labels, header subtitles, metadata
- **Slate Muted** (`#64748B`) — helper text, empty-state descriptions, captions
- **Cobalt Academic** (`#1D4ED8`) — sole brand accent (primary button, focus ring, active edit indicator, Informatika bar segment; saturation < 80%)
- **Cobalt Hover** (`#1E40AF`) — hover and pressed state for primary controls
- **Cobalt Tint** (`#EFF6FF`) — selected row tint, active mode badge surface
- **Steel Secondary** (`#475569`) — Sistem Informasi proportional bar segment
- **Crimson Semantic** (`#BE123C`) — destructive delete action and inline error banner text
- **Crimson Tint** (`#FFF1F2`) — inline error banner surface
- **Emerald Semantic** (`#047857`) — save/operation confirmation feedback

## 3. Typography
- **Display / UI Sans:** `Segoe UI Variable Display`, `Segoe UI Variable Text`, `Segoe UI` — tight tracking on titles, hierarchy by weight (`SemiBold`/`Bold`) and color, not oversized headers.
- **Body / Controls:** `13px`–`14px` regular, relaxed legibility.
- **Mono (mandatory for numbers & IDs):** `Cascadia Mono`, `Consolas` — applied to all NIM values, Total Mahasiswa, Informatika, Sistem Informasi, Laki-laki, and Perempuan counters.
- **Banned:** `Inter`, serif fonts in dashboard UI, text gradients.

## 4. Components
- **Buttons:** Custom `ControlTemplate` with 6px radius, 1px tactile press offset (`TranslateTransform Y=1`), zero outer glow. Primary (`#1D4ED8`), Secondary (`#FFFFFF` with `#CBD5E1` border), Destructive ghost/outline (`#BE123C`).
- **Inputs & ComboBoxes:** Label positioned ABOVE (`FontSize=12`, `SemiBold`, `#475569`), `6px` gap, crisp 1px border (`#CBD5E1`) shifting to `#1D4ED8` on focus, inline validation error BELOW. No floating labels.
- **DataGrid:** Flat hairline horizontal dividers (`#E2E8F0`), uppercase tracked column headers (`11px`, `#475569`), monospaced NIM column, hairline department badge, and explicit per-row `Edit` and `Hapus` action buttons.
- **States (mandatory):**
  - *Loading:* Subtle inline progress bar in the ledger header while querying SQL Server.
  - *Empty:* Structured empty-state panel inside the DataGrid region guiding the user to add a student or reset search.
  - *Error:* Inline crimson banner with exact SQL/validation message and a `Coba Lagi` action.

## 5. Layout
- Top compact header bar (`Auto` height) with title, subtitle, and live status indicator.
- Asymmetric 2-column main grid:
  - Left column (`340px`): Input Mahasiswa form rail with mode badge (`Tambah Baru` / `Edit Data`).
  - Right column (`*`): Cohort Telemetry Strip + Search toolbar + Student DataGrid.
- Clean non-overlapping zones with `16px`–`20px` structural rhythm.

## 6. Motion
- Native WPF lightweight triggers (`IsMouseOver`, `IsPressed`, `IsKeyboardFocused`) — zero third-party animation libraries, zero continuous GPU-heavy loops.

## 7. Anti-patterns (BANNED)
- No emojis in UI chrome or buttons.
- No `Inter` font, no serif in dashboard.
- No pure `#000000` black.
- No neon purple/blue glows, no gradient headers, no drop-shadow soup.
- No three identical floating KPI cards.
- No placeholder "John Doe" data (uses Indonesian academic student records from the case study).
- No bare "No data" empty state and no silent crashes when LocalDB is unavailable.
