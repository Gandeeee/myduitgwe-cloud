# Design System Master File — My Duit Gwe

**Project:** My Duit Gwe — Student Expense Tracker
**Theme:** Green Money + Gold Premium
**Stack:** Laravel Blade + Tailwind CDN (zero build step)

---

## Color Palette

| Role | Hex | Tailwind |
|------|-----|----------|
| Primary | `#059669` | `emerald-600` |
| Secondary | `#10B981` | `emerald-500` |
| Accent/Gold | `#FBBF24` | `amber-400` |
| Background | `#ECFDF5` | `emerald-50` |
| Text | `#064E3B` | `emerald-900` |
| Dark Bg | `#064E3B` + `#022C22` | gradient |

**Rationale:** Green represents money/wealth. Gold adds premium feel and visual pop. No orange — gold is more sophisticated and matches the "uang" theme.

## Typography

| Role | Font | Mood |
|------|------|------|
| Heading | **Fredoka** | Playful, rounded, friendly |
| Body | **Nunito** | Clean, warm, readable |

## Decorative Elements (CDN-friendly)

- SVG blob shapes in hero backgrounds
- CSS gradient orbs (pseudo-elements with blur-3xl)
- Gold accent borders on interactive elements
- Subtle dot-grid patterns via CSS
- Floating decorative icons (coin, abstract shapes)
- Wave/slant section dividers via clip-path
- Staggered scroll reveals (fade-up, fade-left, fade-right)

## Effects

- Scroll reveal via IntersectionObserver
- Count-up animation for numbers
- Card hover: translateY(-4px) + shadow
- Button press: scale(0.97)
- Gradient text animation for hero
- Pulse glow on primary CTAs
- All animations respect prefers-reduced-motion

## Anti-Patterns

- No emoji icons — use Heroicons/Lucide SVGs
- No scale transforms on hover that shift layout
- No gradients that hurt text contrast
- No dark mode (green+white clean theme)
