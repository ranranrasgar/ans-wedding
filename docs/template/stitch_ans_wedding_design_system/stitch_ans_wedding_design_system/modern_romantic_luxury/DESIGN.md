---
name: Modern Romantic Luxury
colors:
  surface: '#fff8f8'
  surface-dim: '#e1d8d9'
  surface-bright: '#fff8f8'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#fbf1f2'
  surface-container: '#f5eced'
  surface-container-high: '#efe6e7'
  surface-container-highest: '#e9e0e1'
  on-surface: '#1f1b1c'
  on-surface-variant: '#544244'
  inverse-surface: '#342f30'
  inverse-on-surface: '#f8eeef'
  outline: '#877274'
  outline-variant: '#d9c1c3'
  surface-tint: '#974354'
  primary: '#470519'
  on-primary: '#ffffff'
  primary-container: '#641c2d'
  on-primary-container: '#e58293'
  inverse-primary: '#ffb2bd'
  secondary: '#715b35'
  on-secondary: '#ffffff'
  secondary-container: '#fadbac'
  on-secondary-container: '#765f39'
  tertiary: '#22211d'
  on-tertiary: '#ffffff'
  tertiary-container: '#373632'
  on-tertiary-container: '#a19f9a'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffd9dd'
  primary-fixed-dim: '#ffb2bd'
  on-primary-fixed: '#3f0013'
  on-primary-fixed-variant: '#792c3d'
  secondary-fixed: '#fddeaf'
  secondary-fixed-dim: '#e0c295'
  on-secondary-fixed: '#271900'
  on-secondary-fixed-variant: '#584320'
  tertiary-fixed: '#e6e2dc'
  tertiary-fixed-dim: '#c9c6c0'
  on-tertiary-fixed: '#1c1c18'
  on-tertiary-fixed-variant: '#484743'
  background: '#fff8f8'
  on-background: '#1f1b1c'
  surface-variant: '#e9e0e1'
  surface-white: '#FFFFFF'
  border-subtle: '#E9E0E1'
  text-variant: '#544244'
typography:
  display-lg:
    fontFamily: Playfair Display
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 36px
    fontWeight: '700'
    lineHeight: 44px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Playfair Display
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
  headline-md:
    fontFamily: Playfair Display
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  title-caps:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.1em
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '400'
    lineHeight: 20px
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 16px
  label-sm:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 14px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  section-mobile: 64px
  section-desktop: 100px
  gutter: 24px
  margin-mobile: 20px
  container-max: 1280px
---

## Brand & Style

The design system for this brand is anchored in a **Modern Romantic Luxury** aesthetic, specifically curated for the Indonesian wedding market. The brand personality is sophisticated, timeless, and aspirational, designed to evoke the emotional warmth of a high-end wedding editorial. 

The design style is a blend of **Minimalism** and **Modern Corporate**, utilizing generous whitespace and a "visual-first" layout. The interface acts as a silent frame for high-quality wedding photography, prioritizing clarity and elegance over decorative clutter.

**Key Visual Principles:**
- **Editorial Breathing Room:** Use significant vertical spacing (section gaps) to create a premium feel.
- **Sophisticated Warmth:** A cream-based foundation avoids the clinical coldness of pure white while maintaining a high-end look.
- **Trust & Precision:** Clean UI elements and structured typography provide a sense of reliability and professional expertise.

## Colors

The palette uses deep, heritage-inspired tones paired with warm neutrals to create a sense of celebration and elegance.

- **Primary (Burgundy):** Used for key actions (Call to Action), brand identifiers, and emphasis. 
- **Secondary (Champagne):** Used for accents, secondary button borders, and premium badges to add a touch of luxury.
- **Background (Cream):** The default canvas for the application. It provides a softer, more organic feel than pure white.
- **Neutral (Off-Black):** Used for typography and iconography to ensure maximum legibility and a grounded, professional appearance.

**Color Usage Notes:**
- Use **Surface White (#FFFFFF)** for interactive containers like cards and modals to lift them off the **Cream** background.
- UI borders should use **Border Subtle** to maintain a soft interface.

## Typography

This system uses a "High-Low" pairing strategy to balance editorial elegance with functional clarity.

- **Playfair Display (Serif):** Reserved for large displays and headings. It conveys the romantic and luxurious tone of the brand.
- **Inter (Sans-Serif):** Used for all body text, UI labels, and functional components. Its neutrality ensures the interface remains easy to navigate and professional.

**Stylistic Rules:**
- **Title Caps:** Use `title-caps` (Inter) in all caps as a secondary header or overline ("kicker") above a `display-lg` heading.
- **Hierarchy:** Maintain clear contrast between serif headlines and sans-serif body text. Avoid using Playfair Display for text blocks longer than two lines.

## Layout & Spacing

The layout is based on a **Fluid Grid** that prioritizes large-scale imagery and editorial flow.

- **Grid System:** 12-column grid for desktop with 24px gutters. 4-column grid for mobile with 16px gutters and 20px side margins.
- **Vertical Rhythm:** A strict 4px baseline shift is used.
- **Sectioning:** Dramatic vertical spacing is a signature of this system. Use `section-desktop` (100px) between major landing page sections to ensure a luxurious, unhurried pace.
- **Reflow:** On mobile, content blocks should stack vertically, and horizontal padding should be strictly maintained at 20px to ensure touch targets remain clear.

## Elevation & Depth

Hierarchy is primarily communicated through tonal layering and very subtle ambient shadows rather than traditional skeuomorphism.

- **Tonal Layering:** The primary method of showing depth is placing **Surface White** elements (cards, inputs, containers) on top of the **Background Cream** surface.
- **Ambient Shadows:** Use only one type of shadow for cards and elevated elements: a highly diffused, low-opacity shadow (`0 4px 20px rgba(31, 27, 28, 0.06)`). This creates a "soft lift" that feels modern and airy.
- **Flat Borders:** For secondary elements, use a `1px` border in **Border Subtle** instead of shadows to maintain a clean, editorial look.

## Shapes

The shape language is "Sophisticated Rounded." It avoids the extreme playfulness of pill shapes while softening the interface to feel inviting.

- **Interactive Elements:** Buttons and Input fields use the standard `rounded` (8px to 10px) to feel modern and accessible.
- **Containment:** Cards and large containers use `rounded-lg` (16px).
- **Featured Visuals:** Large gallery images and hero banners can use `rounded-xl` (24px) for a more framed, portrait-like appearance.
- **Mobile Patterns:** Bottom sheets should only have top-side rounding (24px) to nest against the bottom of the device.

## Components

Components are designed to be clear and elegant, using Indonesian terminology for all user-facing labels.

### Tombol (Buttons)
- **Primary:** Background `Primary Burgundy`, Text `White`. Use for main actions like **"Pesan Sekarang"** or **"Cek Ketersediaan"**.
- **Secondary:** Transparent background, `1px` solid `Secondary Champagne` border, `Neutral` text. Use for **"Lihat Detail"** or **"Unduh Brosur"**.
- **Tertiary:** Text only in `Primary Burgundy` with a subtle underline.

### Bidang Input (Input Fields)
- **Style:** `Surface White` background with a `1px` `Border Subtle`.
- **Focus:** Border transitions to `Secondary Champagne`.
- **Label:** Use `label-md` (Inter) positioned strictly above the field.

### Kartu (Cards)
- **Editorial Card:** Used for **"Paket Pernikahan"**. Features a `Surface White` background, 16px corner radius, and ambient shadow. Internal image radius should be 12px.
- **Vendor Card:** Image-dominant with vendor name in `headline-md` and location in `body-sm`.

### Daftar & Navigasi (Lists & Navigation)
- **Menu Navigasi:** Use clear Indonesian labels: **Beranda** (Home), **Paket** (Packages), **Vendor**, **Tentang Kami** (About Us), and **Kontak**.
- **Chips/Badges:** For status or categories (e.g., "Tersedia", "Premium"), use `Secondary Champagne` at 15% opacity with dark text.

### Iconography
- Use thin-stroke icons (1.75px) in `Neutral` color to match the refined typography.