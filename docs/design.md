# Ans Wedding — Design System & UI/UX Specification

> **Product:** Ans Wedding
> **Design Direction:** Modern Romantic Luxury
> **Platform:** Responsive Web + Mobile-first
> **Primary Audience:** Calon pengantin usia 20–35 tahun
> **Design Principle:** Elegant, warm, trustworthy, youthful, visual-first

---

# 1. Design Vision

Ans Wedding bukan sekadar marketplace vendor pernikahan.

Pengalaman desain harus membuat pengguna merasa sedang memasuki perjalanan menuju hari pernikahan mereka.

Core experience:

```text
INSPIRE
   ↓
EXPLORE
   ↓
PLAN
   ↓
CUSTOMIZE
   ↓
BOOK
   ↓
PREPARE
   ↓
CELEBRATE
   ↓
REMEMBER
```

Secara visual, produk harus menggabungkan:

- Wedding editorial
- Modern marketplace
- Personal wedding planner
- Premium booking experience

Referensi rasa visual:

```text
Pinterest
+
Modern Wedding Magazine
+
Airbnb
+
Wedding Planner
```

Bukan:

```text
Traditional Wedding Website
atau
Generic Marketplace
```

---

# 2. Design Principles

## 2.1 Photography First

Wedding adalah produk yang sangat visual.

Foto harus menjadi salah satu elemen terbesar dalam UI.

Gunakan:

- Large hero image
- Full-width wedding photography
- Editorial gallery
- Portfolio grid
- Image-led package cards

Hindari card yang terlalu penuh dengan teks.

---

## 2.2 Elegant but Accessible

Premium tidak berarti sulit digunakan.

Gunakan:

- whitespace besar
- typography hierarchy jelas
- CTA yang jelas
- informasi harga mudah ditemukan
- navigasi sederhana

---

## 2.3 Mobile First

Mayoritas calon pengguna kemungkinan akan menggunakan smartphone.

Prioritas:

```text
Mobile
  ↓
Tablet
  ↓
Desktop
```

Semua flow penting harus nyaman digunakan dengan satu tangan.

---

## 2.4 Emotional Design

Gunakan microcopy yang terasa personal.

Contoh:

Bukan:

> Booking berhasil.

Gunakan:

> Your date is officially saved. ❤️

Bukan:

> Dashboard.

Gunakan:

> Your Wedding Journey

Bukan:

> 127 days remaining.

Gunakan:

> 127 days until your forever.

Tetap gunakan bahasa Indonesia pada bagian yang berkaitan dengan transaksi/legal agar tidak membingungkan pengguna.

---

# 3. Brand Personality

Ans Wedding memiliki 5 karakter utama:

| Personality | Implementasi                   |
| ----------- | ------------------------------ |
| Romantic    | Photography, soft colors       |
| Elegant     | Serif typography               |
| Modern      | Clean layout                   |
| Warm        | Cream background               |
| Trustworthy | Clear pricing & booking status |

Brand harus terasa:

**Young + Elegant + Human**

---

# 4. Color System

## 4.1 Primary Palette

### Burgundy

```text
Primary 900
#4A1422

Primary 800
#5A1829

Primary 700
#641C2D

Primary 600
#7A2A3C

Primary 500
#914052
```

Primary digunakan untuk:

- CTA
- Active navigation
- Important labels
- Brand elements

---

# 4.2 Champagne

```text
Champagne 700
#A9875D

Champagne 600
#B99A70

Champagne 500
#D6B98C

Champagne 400
#E2CDAA

Champagne 300
#EDE0C6
```

Digunakan sebagai accent.

Jangan menggunakan champagne sebagai background utama tombol dalam jumlah besar.

---

# 4.3 Neutral

```text
Neutral 950
#1F1B1C

Neutral 900
#292526

Neutral 800
#3A3435

Neutral 700
#544D4E

Neutral 600
#6F6768

Neutral 500
#8D8586

Neutral 400
#AEA6A6

Neutral 300
#D0C9C9

Neutral 200
#E5E0DF

Neutral 100
#F1EEEB

Neutral 50
#F9F5EF

White
#FFFFFF
```

---

# 4.4 Semantic Colors

### Success

```text
#287A52
```

### Warning

```text
#B87920
```

### Error

```text
#B63838
```

### Info

```text
#416E96
```

---

# 5. Background

Default application background:

```text
#F9F5EF
```

White digunakan untuk:

- Cards
- Forms
- Modals
- Bottom sheets
- Navigation

Gunakan cream sebagai canvas agar aplikasi terasa lebih warm dibanding marketplace biasa.

---

# 6. Typography

## 6.1 Display Font

**Playfair Display**

Digunakan untuk:

- Hero
- Wedding title
- Large emotional statements
- Portfolio titles

### Display

```text
Display XL
64px / 72px
Weight: 500

Display L
52px / 60px
Weight: 500

Display M
44px / 52px
Weight: 500

Display S
36px / 44px
Weight: 500
```

Desktop only.

---

## 6.2 UI Font

**Inter**

Digunakan untuk seluruh interface.

### Typography Scale

```text
Heading XL
32px / 40px
600

Heading L
28px / 36px
600

Heading M
24px / 32px
600

Heading S
20px / 28px
600

Body L
18px / 28px
400

Body M
16px / 24px
400

Body S
14px / 20px
400

Caption
12px / 18px
400
```

---

# 7. Typography Rules

Gunakan kombinasi:

```text
Playfair Display
        +
Inter
```

Contoh:

```text
YOUR DREAM
WEDDING

starts here.
```

`YOUR DREAM` → Inter

`WEDDING` → Playfair Display

Ini menciptakan editorial feeling.

---

# 8. Spacing System

Gunakan basis 4px.

```text
4
8
12
16
20
24
32
40
48
64
80
96
120
```

Default spacing:

```text
Card padding
24px

Section gap
80–120px

Component gap
16px

Mobile section gap
48–64px
```

---

# 9. Border Radius

```text
XS
6px

SM
8px

MD
12px

LG
16px

XL
20px

2XL
28px

Pill
999px
```

Rekomendasi:

- Input → 10px
- Button → 10px
- Card → 16px
- Large image → 20px
- Bottom sheet → 24px

---

# 10. Shadow

Gunakan shadow secara minimal.

### Card

```text
0 4px 20px rgba(41, 37, 38, 0.06)
```

### Floating

```text
0 10px 40px rgba(41, 37, 38, 0.12)
```

Sebisa mungkin gunakan border + whitespace dibanding shadow berat.

---

# 11. Grid

## Desktop

Container:

```text
max-width: 1280px
```

Grid:

```text
12 columns
24px gutter
```

Horizontal padding:

```text
32px
```

---

## Tablet

```text
8 columns
20px gutter
24px padding
```

---

## Mobile

```text
4 columns
16px gutter
16px horizontal padding
```

---

# 12. Responsive Breakpoints

```text
Mobile
< 640px

Tablet
640px – 1023px

Desktop
1024px – 1279px

Large Desktop
≥ 1280px
```

---

# 13. Buttons

## Primary

```text
Background:
Primary 700

Text:
White

Height:
48px

Radius:
10px
```

Example:

```text
[ Explore Packages ]
```

---

## Secondary

```text
Background:
Transparent

Border:
Primary 700

Text:
Primary 700
```

---

## Ghost

Tidak menggunakan border.

```text
Text:
Primary 700
```

---

## Destructive

Digunakan untuk:

- Cancel booking
- Delete album
- Remove item

Background:

```text
Error
```

---

# 14. Button States

Setiap button wajib memiliki:

```text
Default
Hover
Pressed
Focus
Disabled
Loading
```

Loading:

```text
[ ◌ Processing... ]
```

Jangan mengganti seluruh layout ketika loading.

---

# 15. Input

Input style:

```text
Height:
48px

Border:
1px Neutral 300

Radius:
10px

Background:
White
```

Focus:

```text
Border:
Primary 600
```

Error:

```text
Border:
Error
```

Helper text:

```text
14px
Neutral 600
```

---

# 16. Search

Global search:

```text
┌──────────────────────────────────────┐
│ 🔍 Search packages, vendors, ideas...│
└──────────────────────────────────────┘
```

Desktop:

Search berada di navigation.

Mobile:

Search menjadi prominent component di Explore.

---

# 17. Navigation

## Desktop

```text
ANS WEDDING

Explore
Packages
Portfolio
Inspiration

                Search

                ♡
                Chat
                Profile
```

Navigation background:

```text
#F9F5EF
```

Sticky.

---

## Mobile

Bottom navigation:

```text
┌─────────────────────────────────────────┐
│ Home  Explore  Saved  Booking  Profile │
└─────────────────────────────────────────┘
```

Height:

```text
72px
```

Safe area diperhitungkan untuk iOS.

---

# 18. Iconography

Gunakan icon set yang konsisten.

Rekomendasi:

**Lucide Icons**

Style:

- Outline
- 1.75–2px stroke
- Rounded

Contoh:

```text
Search
Heart
Calendar
MessageCircle
User
CreditCard
Check
ChevronRight
ArrowLeft
Filter
MapPin
Clock
```

Hindari mencampur berbagai icon style.

---

# 19. Image Guidelines

Photography merupakan komponen utama.

Prioritas:

1. Natural
2. Emotional
3. High quality
4. Human-focused
5. Real wedding
6. Editorial composition

Hindari:

- Stock photo terlalu obvious
- Foto dengan watermark
- Foto low-resolution
- Foto yang terlalu staged

---

# 20. Image Ratio

### Hero

```text
16:9
```

atau full viewport.

### Package Card

```text
4:3
```

### Portfolio

```text
4:5
```

### Avatar

```text
1:1
```

### Album

Campuran:

```text
4:5
1:1
16:9
```

---

# 21. Card System

## Package Card

```text
┌──────────────────────────────┐
│                              │
│          PHOTO               │
│                              │
│ ♡                            │
├──────────────────────────────┤
│ Elegant Garden Wedding       │
│ ★ 4.8 · Jakarta              │
│                              │
│ 500 Guests                   │
│ Decoration · Catering        │
│                              │
│ Starting from               │
│ Rp 85.000.000               │
│                              │
│ [ View Package ]             │
└──────────────────────────────┘
```

---

# 22. Vendor Card

```text
┌──────────────────────────────┐
│ [Avatar] Rose Bridal         │
│         Makeup Artist        │
│                              │
│ ★ 4.9                       │
│ 120 weddings                │
│                              │
│ Bandung                     │
│                              │
│ [ View Vendor ]             │
└──────────────────────────────┘
```

---

# 23. Portfolio Card

Portfolio lebih visual.

```text
┌──────────────────────────────┐
│                              │
│         WEDDING IMAGE        │
│                              │
├──────────────────────────────┤
│ Aulia & Rizky                │
│ Modern Garden Wedding        │
│ Bandung · 500 Guests         │
└──────────────────────────────┘
```

---

# 24. Landing Page

## Section 01 — Navbar

Desktop:

```text
Logo
Explore
Packages
Portfolio
Inspiration

Search

Login
[ Start Planning ]
```

Mobile:

```text
Logo                         ☰
```

---

# 25. Hero Section

Hero harus menjadi visual statement terbesar.

Layout desktop:

```text
┌───────────────────────────────────────────────┐
│                                               │
│  PLAN YOUR                                    │
│  DREAM WEDDING.              [Wedding Image] │
│                                               │
│  Everything you need                         │
│  for your special day.                       │
│                                               │
│  [ Explore Packages ]                        │
│                                               │
└───────────────────────────────────────────────┘
```

Headline:

> **Plan Your Dream Wedding.**

Supporting copy:

> Temukan vendor terpercaya, paket pernikahan yang sesuai, dan kelola perjalanan menuju hari spesialmu dalam satu tempat.

CTA:

**Explore Packages**

Secondary:

**Build Your Wedding**

---

# 26. Featured Packages

Heading:

> Curated For Your Big Day

Subtitle:

> Paket wedding pilihan untuk berbagai style dan budget.

Layout desktop:

```text
[ Large Card ] [ Card ] [ Card ]
```

Mobile:

Horizontal carousel.

---

# 27. Category Section

Heading:

> Everything You Need

Category grid:

```text
Catering
Decoration
Makeup
Busana Pengantin

Photography
Venue
Entertainment
Wedding Organizer
```

Icon + image kecil.

---

# 28. Portfolio Section

Heading:

> Real Weddings, Real Stories

Layout:

```text
┌───────────────┬───────┬───────┐
│               │       │       │
│               │ Image │ Image │
│    Large      │       │       │
│    Image      ├───────┼───────┤
│               │       │       │
│               │ Image │ Image │
└───────────────┴───────┴───────┘
```

CTA:

**Explore Wedding Stories**

---

# 29. How It Works

Gunakan 4 step.

```text
01
Discover

02
Customize

03
Book

04
Celebrate
```

Setiap step memiliki:

- Number
- Icon
- Short description

---

# 30. Testimonials

Card:

```text
“Ans Wedding made everything
feel much easier than we expected.”

— Aulia & Rizky
Jakarta
```

Tambahkan foto customer jika tersedia dan telah mendapatkan izin.

---

# 31. Final CTA

Background burgundy.

Text:

> **Your forever starts with a plan.**

Subtitle:

> Let's make your wedding unforgettable.

Button:

**Start Planning**

---

# 32. Explore Page

Header:

```text
Explore Wedding Services

Find everything for your special day.

[ Search........................ ]
```

Tabs:

```text
All
Packages
Vendors
Portfolio
```

Filter:

```text
Budget
Location
Date
Style
Guests
Rating
```

---

# 33. Package Listing

Desktop:

```text
Filters              Results

Budget               124 packages
Location

Style                 [Card][Card][Card]
Guests                [Card][Card][Card]
Date                  [Card][Card][Card]
```

Mobile:

```text
124 packages

[ Filter ] [ Sort ]

[ Package ]
[ Package ]
[ Package ]
```

---

# 34. Package Detail

Hero:

```text
┌─────────────────────────────┐
│                             │
│         IMAGE GALLERY       │
│                             │
└─────────────────────────────┘

Elegant Garden Wedding

★ 4.8
Jakarta
500 Guests

Rp 85.000.000
```

Sticky booking CTA:

```text
Rp 85.000.000
[ Book Now ]
```

---

# 35. Package Detail Information Architecture

```text
Overview
What's Included
Package Items
Gallery
Vendor
Availability
Reviews
Terms
```

Mobile menggunakan tab horizontal atau anchor navigation.

---

# 36. Build Your Wedding

Ini salah satu fitur diferensiasi utama.

Heading:

> Build Your Wedding

Subheading:

> Pick the services you love and create a package that feels like you.

Step navigation:

```text
01 Catering
02 Decoration
03 Makeup
04 Attire
05 Photo
06 Review
```

---

# 37. Service Selection

Contoh:

```text
CATERING

○ 300 Guests
○ 500 Guests
○ 700 Guests

────────────────────

Premium Buffet

Rp 25.000.000

Includes:
✓ 5 Main Dishes
✓ 3 Side Dishes
✓ Dessert
✓ Beverage

[ Select ]
```

Selected state:

```text
✓ Selected
```

---

# 38. Build Wedding Summary

Desktop:

```text
Selected Services

Catering           Rp25M
Decoration         Rp20M
Makeup              Rp5M
Attire              Rp8M
Photography         Rp8M

────────────────────

Estimated Total     Rp66M

[ Continue ]
```

Mobile:

Summary dibuat sticky bottom sheet.

---

# 39. Booking Checkout

Checkout dibagi menjadi 4 bagian:

```text
01 Wedding Details
02 Services
03 Payment
04 Confirmation
```

Progress indicator:

```text
●────●────○────○
```

---

# 40. Wedding Details

Fields:

```text
Bride Name
Groom Name

Wedding Date
Wedding Location

Number of Guests

Phone Number
Email

Additional Notes
```

---

# 41. Order Summary

Harus selalu jelas:

```text
Wedding Package

Elegant Garden Wedding

Wedding Date
20 Dec 2026

Guests
500

────────────────

Package
Rp85.000.000

Discount
-Rp5.000.000

Service Fee
Rp500.000

────────────────

Total
Rp80.500.000

DP Required
Rp24.150.000
```

---

# 42. Payment Screen

Payment UI harus terasa aman.

```text
Payment

Choose payment method

○ Bank Transfer
○ Virtual Account
○ QRIS
○ E-Wallet

────────────────

Amount to Pay

Rp24.150.000

[ Pay Now ]
```

Tambahkan:

```text
🔒 Secure Payment
```

---

# 43. Booking Success

Jangan hanya menampilkan "Success".

Gunakan emotional confirmation.

```text
        ✓

Your Wedding
is officially booked!

Aulia & Rizky

20 December 2026

Booking ID
ANS-20261220-001

[ View Booking ]

[ Go To Dashboard ]
```

---

# 44. Customer Dashboard

Dashboard merupakan home setelah login.

Header:

> Good morning, Aulia & Rizky ❤️

Wedding countdown:

```text
127

DAYS TO GO

20 December 2026
```

---

# 45. Dashboard Components

Urutan:

```text
Wedding Countdown
↓
Upcoming Schedule
↓
Active Booking
↓
Payment Progress
↓
Planning Progress
↓
Recommended Services
↓
Wedding Album
```

---

# 46. Booking Status Card

```text
Elegant Wedding Package

Confirmed ✓

Wedding:
20 December 2026

Payment:
30% paid

[ View Details ]
```

Status badge:

- Pending
- Confirmed
- Preparing
- Completed
- Cancelled

---

# 47. Wedding Checklist

Visual:

```text
Your Wedding Checklist

72% Complete

████████████░░░

✓ Choose venue
✓ Choose catering
✓ Book makeup

○ Choose invitation
○ Final fitting
○ Confirm guest list

[ View Checklist ]
```

---

# 48. Wedding Timeline

Timeline visual:

```text
●──── Venue
│
●──── Catering
│
●──── Makeup Trial
│
●──── Dress Fitting
│
●──── Final Payment
│
♥──── Wedding Day
```

Gunakan burgundy untuk completed/current state.

---

# 49. Album

Heading:

> Our Wedding Album

Card:

```text
┌────────────────────────┐
│                        │
│     COVER PHOTO        │
│                        │
├────────────────────────┤
│ Aulia & Rizky          │
│ 248 Photos             │
│                        │
│ [ Open Album ]         │
└────────────────────────┘
```

---

# 50. Album Detail

Gallery layout:

```text
[ Large ] [ Small ]
[ Large ] [ Small ]
[ Small ] [ Small ]
```

Categories:

```text
All
Pre-Wedding
Ceremony
Reception
Family
Friends
```

---

# 51. Chat UI

## Desktop

```text
┌─────────────┬────────────────────────────┐
│ Conversations│ Ans Wedding Support       │
│             │                            │
│ Support     │ Hello Aulia!               │
│ Vendor      │ How can we help?           │
│ Makeup      │                            │
│             │ Aulia:                     │
│             │ I want to change catering. │
│             │                            │
│             │ [ Type message... ] [Send] │
└─────────────┴────────────────────────────┘
```

---

# 52. Chat Design

Message bubble:

### Customer

Primary burgundy.

### Support/Vendor

White with border.

Timestamp:

12px Neutral 500.

Unread:

```text
●
```

---

# 53. Profile

Profile page:

```text
[Avatar]

Aulia Putri
aulia@email.com

Wedding Profile

Bride:
Aulia

Groom:
Rizky

Wedding Date:
20 Dec 2026

Location:
Bandung

Budget:
Rp80–100M
```

Menu:

```text
Personal Information
Wedding Profile
Payment Methods
Favorites
Notifications
Privacy
Help Center
Logout
```

---

# 54. Favorite

Favorite screen:

Tabs:

```text
Packages
Vendors
Portfolio
```

Empty state:

> Save the wedding ideas you love.

CTA:

**Explore Inspiration**

---

# 55. Notifications

Notification grouping:

```text
Today

Payment reminder
Your next payment is due in 7 days.

Vendor message
Rose Bridal sent you a message.

Yesterday

Booking confirmed
Your wedding package is confirmed.
```

---

# 56. Vendor Profile

Vendor detail:

```text
[Cover]

[Logo]

Rose Bridal
Makeup Artist

★ 4.9
120 Reviews
Bandung

[ Chat ]
[ Book Service ]

About
Services
Portfolio
Reviews
Availability
```

---

# 57. Vendor Portfolio

Masonry/editorial grid.

```text
[Photo] [Photo]
[Photo]
[Photo] [Photo]
```

Portfolio should dominate the page.

---

# 58. Reviews

Review card:

```text
★★★★★

“Makeup-nya bagus banget dan
timnya sangat profesional.”

Aulia
Wedding — Dec 2026

[Wedding Photo]
```

---

# 59. Empty States

Empty states harus tetap terasa premium.

### No Booking

> Your wedding journey hasn't started yet.

**[ Explore Packages ]**

### No Favorite

> Save the ideas you love and find them here later.

### No Album

> Your memories will live here soon.

---

# 60. Loading States

Gunakan skeleton.

Contoh:

```text
┌──────────────────────┐
│ ███████████████      │
│                      │
│ ███████              │
│ ███████████          │
└──────────────────────┘
```

Hindari spinner besar pada seluruh halaman jika hanya sebagian data yang loading.

---

# 61. Error States

Contoh:

> Something went wrong.

> We couldn't load this package right now.

CTA:

**Try Again**

Untuk transaksi:

> We couldn't confirm your payment yet. Please don't make another payment until we verify the transaction.

---

# 62. Toast

Success:

> ✓ Added to your favorites.

Booking:

> ✓ Booking created successfully.

Error:

> Something went wrong. Please try again.

Toast:

- Bottom desktop
- Above bottom navigation mobile

---

# 63. Modal

Gunakan modal untuk:

- Confirm cancellation
- Delete album
- Logout
- Important payment confirmation

Contoh:

```text
Cancel Booking?

Are you sure you want to cancel
this booking?

This action may be subject to
the vendor's cancellation policy.

[ Keep Booking ] [ Cancel Booking ]
```

---

# 64. Bottom Sheet

Mobile menggunakan bottom sheet untuk:

- Filter
- Sort
- Payment details
- Package customization
- Quick actions

---

# 65. Accessibility

Minimum target:

**WCAG 2.2 AA**

Requirements:

- Text contrast cukup
- Keyboard navigation
- Focus state
- Touch target minimum 44×44px
- Form error jelas
- Jangan mengandalkan warna saja
- Alt text pada image
- Screen reader label untuk icon button

---

# 66. UX Writing

Tone:

**Warm + Friendly + Clear**

Gunakan "kamu" untuk customer-facing content jika brand ingin terasa muda.

Contoh:

> Cari vendor yang cocok untuk hari spesialmu.

> Yuk mulai susun wedding impianmu.

Untuk pembayaran/legal:

> Pembayaran belum diterima.

Bukan:

> Kayaknya pembayaran kamu belum masuk.

---

# 67. CTA Hierarchy

Primary CTA:

```text
Book Now
Start Planning
Explore Packages
Continue
Pay Now
```

Secondary:

```text
View Details
Save
Compare
Chat
```

Tertiary:

```text
Learn More
View All
See Reviews
```

Jangan memberikan 3 primary CTA dalam satu viewport.

---

# 68. Design Tokens

Contoh struktur token:

```text
color.primary.700
color.primary.600
color.secondary.500

color.background.default
color.background.surface

color.text.primary
color.text.secondary
color.text.muted

color.success
color.warning
color.error

spacing.1
spacing.2
spacing.3
spacing.4

radius.sm
radius.md
radius.lg
radius.xl

font.display
font.body

shadow.card
shadow.floating
```

---

# 69. Component Architecture

Komponen utama:

```text
Button
Input
Select
DatePicker
SearchBar
FilterChip
Badge
Avatar
Card
PackageCard
VendorCard
PortfolioCard
Rating
Price
Gallery
Navbar
BottomNav
Sidebar
Modal
Drawer
BottomSheet
Toast
Tabs
Accordion
Timeline
ProgressBar
ChatBubble
MessageInput
PaymentCard
BookingCard
```

---

# 70. Component Naming

Gunakan naming konsisten di Figma/development.

Contoh:

```text
Button / Primary / Default
Button / Primary / Hover
Button / Primary / Disabled

Card / Package / Default
Card / Package / Featured

Input / Text / Default
Input / Text / Error

Badge / Booking / Confirmed
Badge / Booking / Pending
```

---

# 71. Design System Figma

Struktur Figma:

```text
ANS WEDDING
│
├── 00 Cover
│
├── 01 Foundations
│   ├── Colors
│   ├── Typography
│   ├── Spacing
│   ├── Grid
│   ├── Radius
│   └── Shadows
│
├── 02 Components
│   ├── Buttons
│   ├── Inputs
│   ├── Cards
│   ├── Navigation
│   ├── Feedback
│   └── Booking
│
├── 03 Patterns
│   ├── Search
│   ├── Filters
│   ├── Checkout
│   └── Dashboard
│
├── 04 Desktop
│
├── 05 Mobile
│
└── 06 Prototype
```

---

# 72. Desktop Layout Strategy

Desktop harus menggunakan whitespace besar.

Contoh:

```text
1280px viewport

32px margin
│
├──── 1216px content ────┤
│                         │
│       Main Content      │
│                         │
└─────────────────────────┘
```

Maximum content:

**1280px**

Jangan membuat content full-width pada layar besar kecuali:

- Hero
- Photography
- CTA section

---

# 73. Mobile Layout Strategy

Mobile:

```text
16px
│
├──── content ────┤
│                 │
│                 │
└─────────────────┘
```

Card dapat menggunakan horizontal scroll untuk discovery.

Contoh:

```text
Popular Packages

[ Card ][ Card ] →
```

Jangan memaksa semua card menjadi grid panjang.

---

# 74. Sticky Elements

Mobile:

### Booking

Sticky bottom:

```text
┌─────────────────────────────────┐
│ Rp85.000.000    [ Book Now ]   │
└─────────────────────────────────┘
```

### Build Wedding

Sticky:

```text
3 Items
Rp58.000.000

[ Review Selection ]
```

---

# 75. Homepage UX Priority

Urutan visual:

```text
1. Hero
2. Search
3. Featured Packages
4. Categories
5. Portfolio
6. How It Works
7. Testimonials
8. CTA
```

Tujuan utama homepage:

**Membuat user menemukan sesuatu yang menarik dalam <10 detik.**

---

# 76. Package UX Priority

User harus dapat mengetahui dalam beberapa detik:

1. Apa paketnya?
2. Berapa harganya?
3. Untuk berapa tamu?
4. Lokasinya di mana?
5. Apa saja yang termasuk?
6. Ratingnya berapa?
7. Bisa booking tanggal kapan?

Informasi tersebut jangan disembunyikan terlalu dalam.

---

# 77. Booking UX Priority

Checkout harus minim friction.

Target:

```text
Package
→ Date
→ Details
→ Payment
```

Hindari form panjang dalam satu halaman.

Gunakan progressive disclosure.

---

# 78. Trust Elements

Karena transaksi wedding bernilai tinggi, trust sangat penting.

Tambahkan:

```text
✓ Verified Vendor
✓ Secure Payment
✓ Real Reviews
✓ Transparent Pricing
✓ Cancellation Policy
```

Vendor dapat memiliki badge:

**Verified**

---

# 79. Premium Experience

Untuk paket premium:

```text
Featured
Editor's Pick
Popular
Best Value
Verified
```

Gunakan badge secara selektif.

Jangan membuat semua package memiliki badge.

---

# 80. Recommended Home Personalization

Jika user sudah login:

Hero berubah dari:

> Plan Your Dream Wedding.

menjadi:

> Welcome back, Aulia.
> Let's keep planning your big day.

Lalu tampilkan:

```text
127 days to go ❤️

Continue Planning
```

Ini membuat produk terasa seperti personal wedding assistant.

---

# 81. Design MVP Priority

### P0 — Harus ada

```text
Landing
Authentication
Explore
Package Listing
Package Detail
Booking
Payment
Dashboard
Chat Support
```

### P1 — Sangat disarankan

```text
Portfolio
Favorites
Wedding Checklist
Wedding Timeline
Vendor Profile
Reviews
Notifications
```

### P2 — Future

```text
Wedding Album
Budget Planner
AI Recommendation
Wedding Inspiration Feed
Vendor Dashboard
Advanced Analytics
```

---

# 82. Prototype Flow

Prototype Figma utama:

```text
Landing
 ↓
Explore Packages
 ↓
Package Detail
 ↓
Book Now
 ↓
Wedding Details
 ↓
Payment
 ↓
Booking Success
 ↓
Dashboard
 ↓
Booking Detail
 ↓
Chat
```

Flow kedua:

```text
Landing
 ↓
Portfolio
 ↓
Wedding Story
 ↓
Package Used
 ↓
View Package
 ↓
Book
```

Flow ketiga:

```text
Explore
 ↓
Build Your Wedding
 ↓
Select Catering
 ↓
Select Decoration
 ↓
Select Makeup
 ↓
Select Attire
 ↓
Review
 ↓
Book
```

---

# 83. Final Design Direction

Ans Wedding harus terlihat seperti:

> **A premium wedding editorial that you can actually book from.**

Visual hierarchy:

```text
PHOTOGRAPHY
    ↓
EMOTION
    ↓
INFORMATION
    ↓
PRICE
    ↓
ACTION
```

Bukan:

```text
PRICE
↓
PRODUCT
↓
TEXT
↓
IMAGE
```

Karena keputusan wedding sangat dipengaruhi oleh visual dan emosi.

---

# 84. Final Product Experience

Keseluruhan aplikasi harus terasa seperti perjalanan:

```text
          ANS WEDDING

              ↓

        “We're getting married!”

              ↓

          Inspiration

              ↓

       Find Your Style

              ↓

       Explore Packages

              ↓

       Build Your Wedding

              ↓

            Booking

              ↓

            Payment

              ↓

       Wedding Dashboard

              ↓

         Wedding Countdown

              ↓

          Wedding Day

              ↓

          Our Album ❤️
```

**Core principle:**

> Ans Wedding bukan hanya membantu pengguna membeli jasa pernikahan. Ans Wedding membantu mereka merencanakan, menjalani, dan mengingat perjalanan menuju hari pernikahan mereka.
