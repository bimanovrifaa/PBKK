# Design System: Student Registration Console (Week 6 — WPF + SQL Server)

## 0. Dials
VARIANCE: 6 | MOTION: 4 | DENSITY: 8

## 1. Atmosphere
A quiet, precision academic registrar desktop tool built for relational student registration management. Cool slate paper (`#F8FAFC`), crisp white ledger surfaces (`#FFFFFF`), ink-charcoal typography (`#0F172A`, never `#000000`), and one disciplined Teal Academic accent (`#0F766E`, saturation < 80%) distinguishing Week 6's relational registration console from generic blue CRUD templates.

## 1b. Signature element (mandatory, exactly one)
**The Relational Cohort Strip & Course-Load Pill** — a hairline-divided header summary strip paired with monospaced per-student `CourseCount` load pills in the DataGrid that surface relational `Registrations` JOIN metrics directly alongside each student's profile.
Sustained in: the top relational telemetry strip (Total Mahasiswa, Total Prodi, Total KRS Aktif), the hairline `MK` count badge in every DataGrid row, and the active-record accent stripe on the left registration rail.

## 2. Palette and roles
- **Paper Canvas** (`#F8FAFC`) — main window background
- **Ledger Surface** (`#FFFFFF`) — form rail, DataGrid container, controls
- **Subtle Slate** (`#F1F5F9`) — column headers, secondary button hover
- **Hairline Border** (`#E2E8F0`) — 1px structural dividers & row rules
- **Control Border** (`#CBD5E1`) — resting input borders
- **Ink Charcoal** (`#0F172A`) — primary headings, table data, tabular numbers
- **Slate Secondary** (`#475569`) — field labels, subtitles
- **Slate Muted** (`#64748B`) — captions, placeholders, empty-state copy
- **Teal Academic** (`#0F766E`) — sole primary accent (primary CTA, focus border, active edit stripe, course-load pill)
- **Teal Hover** (`#115E59`) — hover/pressed primary button state
- **Teal Tint** (`#F0FDFA`) — selected row tint & active badge surface
- **Crimson Semantic** (`#BE123C`) / `#FFF1F2` — destructive delete & inline SQL/validation error banner
- **Emerald Semantic** (`#047857`) / `#ECFDF5` — save/delete confirmation feedback

## 3. Typography
- **Display / UI Sans:** `Segoe UI Variable Display`, `Segoe UI Variable Text`, `Segoe UI`
- **Mono (mandatory for NIM, BirthDate, Counts):** `Cascadia Mono`, `Consolas`
- **Banned:** `Inter`, serif fonts in dashboard UI, text gradients.

## 4. Components & States
- Custom `ControlTemplate` buttons with 1px tactile press depression (`TranslateTransform Y=1`), zero outer glow.
- Labels ABOVE every input/combobox/datepicker, inline error feedback BELOW.
- Required states: Connection status pill, Loading bar, Empty state with guidance, Friendly inline SQL Error banner (2627/2601, 547, 4060, unreachable server) with form auto-disable when offline.

## 7. Anti-patterns (BANNED)
No emojis, no `Inter`, no `#000000`, no neon/glow/gradients, no three identical KPI cards, no generic "John Doe" data.
