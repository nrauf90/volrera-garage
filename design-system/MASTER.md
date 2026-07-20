# Voltera Garage — Design System

## Brand
- **Name:** Voltera Garage
- **Domain:** volteragarage.com
- **Emails:** hello@volteragarage.com · admin@volteragarage.com · noreply@volteragarage.com
- **Positioning:** Trustworthy mobile oil change & basic car care at the customer’s driveway
- **Tone:** Clear, confident, helpful — no jargon overload
- **Logo:** `/public/assets/img/logo-light.png` (dark UI) · `/public/assets/img/logo-dark.png` (light UI)

## Colors
| Role | Hex | Usage |
|------|-----|--------|
| Primary navy | `#0B1F3A` | Headers, nav, authority |
| Navy deep | `#061426` | Footer |
| Accent orange | `#F97316` | CTAs, highlights, stars |
| Accent dark | `#EA580C` | CTA hover |
| Slate | `#334155` | Body text |
| Mist | `#F1F5F9` | Section backgrounds |
| White | `#FFFFFF` | Surfaces |

## Typography
- **Display:** Barlow Condensed (600–800) — brand, section titles
- **Body:** Source Sans 3 (400–700) — UI copy, forms

## Layout patterns
- Mobile-first; primary CTA always reachable
- Hero: full-bleed photo + dark navy overlay; brand first, one headline, one support line, CTA group
- Sections: one purpose, one headline, short support copy
- Logo in nav, footer, admin login
- Trust strip under hero (credentials, guarantee)

## Motion
- Hero fade-up on load + Ken Burns background
- Scroll reveals / staggered cards
- Testimonial carousel slide
- CTA / service card hover lift (150–300ms)
- Respect `prefers-reduced-motion`

## Anti-patterns
- No purple AI gradients
- No Inter/Roboto as primary fonts
- No emoji as icons
- No cluttered hero (stats, schedules, address blocks)
