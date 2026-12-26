# Olvane Studio — Custom WordPress Theme

One-page classic WordPress theme built for the **Olvane Studio** interior design assessment. No page builders, ready-made themes, or plugins for forms, filters, sliders, or animation.

## Quick Setup
1. Activate **Olvane Studio** under **Appearance → Themes**.
2. Set **Settings → Permalinks → Post name**.
3. Create a **Home** page and assign it under **Settings → Reading → Static page**.
4. Create and assign menus for **Primary Header Menu** and **Footer Menu** under **Appearance → Menus**.
5. Upload your **Hero** image under **Appearance → Customize → Olvane Hero Image & Copy**.
6. Update studio address, email, phone, and social links under **Appearance → Customize → Olvane Studio Details**.
7. Open **Projects** in wp-admin and upload a **Featured Image** (recommended `4:5` portrait ratio) for each project.

## What You Customize Next
- **Images:** Upload Hero image (Customizer) and Featured Images for each project (`wp-admin → Projects`). Styled placeholders render automatically until images are uploaded.
- **Header Design:** Edit markup in `header.php` and styles under `/* 2. Header Shell */` in `assets/css/main.css`.
- **Footer Design:** Edit markup in `footer.php` and styles under `/* 8. Footer Shell */` in `assets/css/main.css`.
- **Color & Type Tokens:** All tokens live in `assets/css/tokens.css` (2 typefaces: `Cormorant Garamond` + `DM Sans`, 1 accent: `#9A5A3A`, 1 easing curve: `cubic-bezier(0.22, 1, 0.36, 1)`).

## Architecture
```text
olvane-studio/
├── style.css                          # Theme header
├── functions.php                      # Supports, menus, Customizer, enqueues
├── header.php                         # Sticky header + full-screen mobile menu
├── footer.php                         # Footer menu, address, social links
├── front-page.php                     # One-page layout (Hero, Projects, Services, Contact)
├── index.php                          # Fallback template
├── inc/
│   ├── cpt-projects.php               # 'project' CPT, 'project_category', meta box
│   ├── cpt-enquiries.php              # Private 'enquiry' CPT + wp-admin columns
│   ├── ajax-handlers.php              # AJAX project filter & enquiry submission
│   └── template-parts/project-card.php# Shared card partial (initial render + AJAX)
├── assets/
│   ├── css/tokens.css                 # Colors, type scale, spacing, easing
│   ├── css/main.css                   # Layout, components, states, reduced-motion
│   └── js/main.js                     # Vanilla JS interactions (no dependencies)
└── README.md
```

## Key Technical Highlights
- **Accessibility:** Skip link, semantic landmarks, `aria-expanded` / `aria-controls`, mobile menu focus trap + `Esc` to close + focus restoration, `aria-live="polite"` project count & form status, visible `:focus-visible` outlines, full `prefers-reduced-motion: reduce` support.
- **Animation:** Single easing curve, GPU-friendly `transform` + `opacity`, masked line-by-line hero reveal finishing in `~1.02s` (`< 1.2s`), smooth CSS-grid `0fr -> 1fr` accordion (works at any content length), subtle hero scroll parallax, scroll progress hairline, staggered scroll reveals, smooth AJAX filter crossfade.
- **Security:** Nonce verification on meta boxes, AJAX filter, and contact form; hidden honeypot spam trap; input sanitization and output escaping; non-JS `admin-post.php` fallback for enquiry submissions.

## AI Usage Disclosure
Scaffolded with assistance from Antigravity for theme boilerplate, CPT/meta box registration, AJAX filter & enquiry handlers, CSS design tokens, animation mechanics, and documentation. Visual design customization, image curation/uploads, and header/footer design polish are authored directly by the candidate.
