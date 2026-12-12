# Design System: ShopEase — Online Store (CodeIgniter 4 + Bootstrap 5)

## 1. Archetype & Visual DNA (Anti-Slop Cure 5)
**Archetype D: Warm Tactile Commerce** — physical goods require a calm, silent neutral frame so products, prices, and checkout steps remain effortless to scan.

- **Canvas Background:** `#F6F5F1` (Warm Alabaster Paper)
- **Elevated Surface:** `#FFFFFF` (Crisp Card Surface)
- **Subtle Surface:** `#EFEDE7` (Input / Table Header / Muted Pill)
- **Hairline Border:** `#E4E1D9` (1px structural containment)
- **Primary Accent:** `#C2410C` (Terracotta Rust — sole brand accent, hover `#9A3412`, tint `#FFF7ED`)
- **Text Hierarchy:** `#1C1917` (Ink Charcoal, never `#000000`), `#57534E` (Stone Secondary), `#78716C` (Stone Muted)
- **Semantic Status:** Emerald `#047857` (Verified / Completed), Amber `#B45309` (Pending / Waiting Verification), Cobalt `#1D4ED8` (Processing / Shipped), Crimson `#BE123C` (Rejected / Cancelled / Destructive)

## 2. Typography (Max 2 Families)
- **Display & Body:** `Plus Jakarta Sans`, system-ui, sans-serif (tight tracking `-0.02em` on headings, relaxed `1.6` leading on body, `max-w-prose` <= 70ch)
- **Data / Prices / Order Numbers:** `JetBrains Mono`, monospace with `font-variant-numeric: tabular-nums` on every IDR price, stock count, and order number.
- Sentence-case hierarchy; zero tracked-out all-caps screaming eyebrows.

## 3. UX Axioms & Anti-Slop Guarantees
- **1-to-3 Focus Rule:** 1 clear primary CTA per section/card, max 3 secondary controls.
- **Unified Page-Level Control Bar:** Search, category filter, and price sort live in one top control bar on Catalog and Admin pages.
- **8-State Interactive Primitives:** Every button and input implements default, hover, `:focus-visible`, `:active { transform: scale(0.97) }`, disabled, loading, error, and success states (< 160ms `cubic-bezier(0.23, 1, 0.32, 1)`).
- **Zero AI Slop:** No purple/indigo glows, no raw emojis as icons (only crisp 1.5px stroke inline SVGs), no fake vanity stats, no broken image URLs.
