# PRD — Ans Wedding

## 1. Product Overview

**Nama Produk:** Ans Wedding

**Kategori:** Wedding Planning & Wedding Service Marketplace

**Tagline:**

> *Plan Your Dream Wedding, Your Way.*

**Konsep:**

Ans Wedding adalah platform digital yang membantu calon pengantin menemukan, membandingkan, memilih, dan memesan kebutuhan pernikahan dalam satu aplikasi.

Pengguna dapat memilih:

* Paket wedding lengkap
* Paket berdasarkan kebutuhan
* Vendor/item satuan
* Catering
* Dekorasi
* Makeup Artist
* Busana Pengantin
* Dokumentasi
* Venue
* Entertainment
* Undangan
* Souvenir
* Wedding organizer
* Dan layanan pendukung lainnya

Selain transaksi, pengguna memiliki dashboard pribadi untuk memantau booking, pembayaran, jadwal, vendor, album pernikahan, dan komunikasi dengan customer support.

---

# 2. Problem Statement

Persiapan pernikahan biasanya melibatkan banyak vendor dan informasi yang tersebar.

Calon pengantin harus:

1. Mencari vendor melalui media sosial.
2. Menghubungi vendor satu per satu.
3. Membandingkan harga secara manual.
4. Menanyakan ketersediaan tanggal.
5. Mengatur pembayaran secara terpisah.
6. Menyimpan berbagai informasi vendor di banyak tempat.
7. Kesulitan mengetahui progress persiapan pernikahan.

Ans Wedding menyederhanakan proses tersebut menjadi satu platform.

---

# 3. Target User

## Primary User

### Calon Pengantin

Target usia:
**20–35 tahun**

Karakteristik:

* Aktif menggunakan smartphone.
* Terbiasa menggunakan marketplace/social media.
* Menginginkan proses yang praktis.
* Sensitif terhadap harga tetapi tetap memperhatikan kualitas.
* Suka melihat foto/video portofolio.
* Membutuhkan transparansi harga dan paket.
* Membutuhkan komunikasi cepat dengan vendor/support.

## Secondary User

### Vendor Wedding

Vendor dapat menawarkan:

* Paket wedding
* Produk/service individual
* Portofolio
* Harga
* Availability
* Promo
* Informasi layanan

### Admin Ans Wedding

Mengelola:

* User
* Vendor
* Paket
* Produk
* Booking
* Pembayaran
* Chat
* Konten
* Review
* Promo
* Komplain

---

# 4. Value Proposition

### Untuk Pengantin

> Semua kebutuhan pernikahan dalam satu tempat.

Pengguna dapat:

**Discover → Compare → Customize → Book → Pay → Manage**

tanpa harus berpindah-pindah platform.

### Untuk Vendor

Vendor mendapatkan:

* Exposure
* Marketplace
* Lead/customer
* Booking management
* Portfolio showcase
* Transaction management

---

# 5. Product Structure

Struktur utama aplikasi:

```text
Ans Wedding
│
├── Landing Page
│
├── Authentication
│   ├── Login
│   ├── Register
│   └── Forgot Password
│
├── Explore
│   ├── Wedding Packages
│   ├── Vendors
│   ├── Categories
│   └── Portfolio
│
├── Package Detail
│
├── Vendor Detail
│
├── Booking
│   ├── Select Date
│   ├── Customize Package
│   ├── Customer Information
│   ├── Payment
│   └── Booking Confirmation
│
├── Chat
│
├── Customer Dashboard
│   ├── Overview
│   ├── My Booking
│   ├── Payment
│   ├── Wedding Checklist
│   ├── Schedule
│   ├── Favorite
│   ├── Album
│   └── Profile
│
└── Admin Dashboard
```

---

# 6. Wedding Categories

Kategori utama:

### 1. Catering

Contoh:

* Buffet
* Food stall
* Dessert
* Beverage
* Traditional food

### 2. Decoration

Contoh:

* Pelaminan
* Table decoration
* Entrance
* Floral decoration
* Stage
* Lighting

### 3. Makeup Artist

Contoh:

* Makeup pengantin wanita
* Makeup pengantin pria
* Family makeup
* Bridesmaid makeup

### 4. Busana Pengantin

Contoh:

* Wedding gown
* Kebaya
* Beskap
* Traditional attire
* Groom suit
* Family attire

### 5. Photography & Videography

Contoh:

* Pre-wedding
* Wedding photography
* Cinematic video
* Same-day edit
* Album

### 6. Venue

Contoh:

* Ballroom
* Hotel
* Garden
* Outdoor venue
* Gedung

### 7. Entertainment

Contoh:

* Band
* Singer
* Acoustic
* DJ
* Traditional performance

### 8. Wedding Organizer

Contoh:

* Full wedding organizer
* Day-of coordinator
* Wedding planner

### 9. Invitation

* Digital invitation
* Printed invitation
* Website invitation

### 10. Souvenir

* Custom gift
* Merchandise
* Guest souvenir

---

# 7. Core Feature

## A. Landing Page

Tujuan utama:

**Inspire → Explore → Convert**

### Hero Section

Headline:

> **Your Dream Wedding Starts Here.**

Subheadline:

> Temukan paket dan vendor pernikahan terbaik, sesuaikan dengan kebutuhan dan budget kamu.

CTA:

* **Explore Packages**
* **Find Your Wedding Style**

Visual:

Foto wedding editorial dengan nuansa elegant dan romantic.

---

### Featured Packages

Menampilkan paket populer.

Card:

```text
[PHOTO]

Elegant Wedding Package

Rp 85.000.000

500 Guests
Decoration
Catering
Makeup
Documentation

★★★★☆ 4.8

[View Package]
```

---

### Categories

Horizontal cards:

* Catering
* Decoration
* Makeup
* Busana
* Photography
* Venue
* Entertainment

---

### Portfolio

Section:

> **Real Weddings, Real Stories**

Menampilkan hasil pernikahan customer sebelumnya.

Filter:

* Traditional
* Modern
* Intimate
* Outdoor
* Luxury
* Minimalist

---

### How It Works

```text
01
Explore

Cari paket dan vendor yang sesuai.

↓

02
Customize

Sesuaikan kebutuhan dan budget.

↓

03
Book

Pilih tanggal dan lakukan booking.

↓

04
Celebrate

Nikmati hari spesialmu.
```

---

### CTA

> **Ready to plan your forever?**

Button:

**Start Planning**

---

# 8. Package Marketplace

Halaman utama daftar paket.

### Filter

* Budget
* Guest capacity
* Wedding style
* Location
* Wedding date
* Package type
* Rating

### Sort

* Recommended
* Lowest Price
* Highest Rating
* Most Popular
* Newest

---

# 9. Package Type

Ans Wedding sebaiknya memiliki dua model.

## Full Package

Contoh:

**Elegant Wedding Package**

Rp 85.000.000

Includes:

* Catering 500 pax
* Decoration
* Makeup bride & groom
* Wedding attire
* Photography
* Wedding coordinator

---

## Build Your Wedding

Pengguna dapat memilih item satu per satu.

Contoh:

```text
Catering
500 pax
Rp 25.000.000

Decoration
Elegant Garden
Rp 20.000.000

Makeup
Premium Bridal
Rp 5.000.000

Photography
8 Hours
Rp 8.000.000

────────────────

Estimated Total
Rp 58.000.000
```

CTA:

**Continue Booking**

---

# 10. Package Detail

Halaman detail harus sangat visual.

Struktur:

```text
Gallery

Package Name

Rating
Location
Vendor

Price

What's Included

Catering
Decoration
Makeup
Attire
Photography

Package Benefits

Terms & Conditions

Available Date

Reviews

Similar Packages

[Book Now]
```

CTA sticky di mobile:

**Book Package — Rp XX.XXX.XXX**

---

# 11. Portfolio

Portfolio menjadi salah satu fitur utama karena wedding sangat visual.

### Portfolio Card

```text
[Large Wedding Photo]

Rizky & Aulia

Elegant Garden Wedding

Jakarta

Modern · Outdoor · 500 Guests

[View Story]
```

Portfolio detail:

* Cover
* Wedding story
* Gallery
* Vendor yang digunakan
* Package
* Budget range
* Wedding style
* Location

CTA:

> **I want this wedding**

---

# 12. Booking Flow

Flow utama:

```text
Package
 ↓
Choose Date
 ↓
Check Availability
 ↓
Customize
 ↓
Customer Information
 ↓
Order Summary
 ↓
Payment
 ↓
Booking Confirmed
```

---

# 13. Booking

User mengisi:

* Nama pengantin
* Nomor telepon
* Email
* Wedding date
* Venue
* Jumlah tamu
* Catatan khusus

Kemudian sistem menampilkan:

```text
Wedding Date
20 December 2026

Guest
500 People

Package
Elegant Wedding

Total
Rp 85.000.000

Down Payment
Rp 25.000.000
```

---

# 14. Payment

Metode pembayaran:

* Bank transfer
* Virtual account
* E-wallet
* QRIS
* Payment gateway

Status:

* Waiting Payment
* Payment Verification
* Paid
* Partially Paid
* Fully Paid
* Failed
* Refunded

Untuk wedding service, sistem sebaiknya mendukung **DP / installment payment**.

Contoh:

```text
Total Package
Rp 85.000.000

DP 30%
Rp 25.500.000

Remaining
Rp 59.500.000

Next Payment
30 September 2026
```

---

# 15. Customer Dashboard

Dashboard merupakan pusat aktivitas pengantin.

## Overview

```text
Good Morning, Aulia & Rizky ❤️

Wedding Countdown
127 Days

20 December 2026

────────────────

Booking
3 Active

Payment
Rp 59.500.000 Remaining

Upcoming
Makeup Trial
12 October

────────────────

Wedding Checklist
72% Complete

[Continue Planning]
```

---

# 16. Wedding Checklist

Fitur penting untuk engagement.

Contoh:

### 12 Months Before

* [ ] Tentukan tanggal
* [ ] Tentukan budget
* [ ] Booking venue
* [ ] Booking wedding organizer

### 9 Months Before

* [ ] Pilih dekorasi
* [ ] Pilih catering
* [ ] Pilih makeup artist
* [ ] Pilih busana

### 6 Months Before

* [ ] Pre-wedding
* [ ] Undangan
* [ ] Souvenir

### 1 Month Before

* [ ] Final guest list
* [ ] Technical meeting
* [ ] Final fitting
* [ ] Final payment

Progress:

**72% completed**

---

# 17. Wedding Timeline

Dashboard menampilkan timeline:

```text
AUG 20
Wedding Planning Started

SEP 10
Venue Confirmation

OCT 12
Makeup Trial

NOV 02
Wedding Dress Fitting

DEC 01
Final Payment

DEC 20
❤️ WEDDING DAY
```

---

# 18. Album Pengantin

Fitur album khusus customer.

Nama fitur:

**Our Wedding Album**

Isi:

* Pre-wedding
* Engagement
* Wedding day
* Family
* Ceremony
* Reception
* Highlight

Album dapat memiliki privacy settings:

* Private
* Shared with family
* Public portfolio

Jika customer memberikan izin, wedding mereka dapat ditampilkan di Portfolio Ans Wedding.

---

# 19. Chat

Chat digunakan untuk:

### Customer ↔ Ans Support

Untuk:

* Bantuan booking
* Pembayaran
* Komplain
* Pertanyaan umum

### Customer ↔ Vendor

Untuk:

* Detail layanan
* Request
* Customization
* Meeting
* Technical discussion

UI:

```text
Ans Wedding Support

[Vendor Name]

Today

Admin:
Halo Aulia, ada yang bisa kami bantu?

Aulia:
Saya ingin mengubah jumlah catering
menjadi 600 pax.

Admin:
Tentu, kami bantu cek...
```

---

# 20. Notification

Notifikasi untuk:

* Booking confirmation
* Payment reminder
* Payment success
* Upcoming appointment
* Vendor message
* Schedule
* Wedding countdown
* Promo

Contoh:

> 🔔 Payment Reminder
> Pembayaran tahap 2 untuk Elegant Wedding Package jatuh tempo dalam 7 hari.

---

# 21. Favorite

User dapat menyimpan:

* Package
* Vendor
* Portfolio

Contoh:

**My Favorites**

```text
♡ Elegant Garden Decoration
♡ Rose Bridal Makeup
♡ Grand Ballroom Package
```

---

# 22. Authentication

### Login

* Email
* Password
* Google Login

### Register

* Full Name
* Email
* Phone
* Password
* Wedding Date (optional)

Setelah register:

> **Let's plan your dream wedding.**

User dapat memasukkan:

* Wedding date
* Budget
* Location
* Estimated guests

Data tersebut digunakan untuk personalization.

---

# 23. Personalization

Saat pertama kali masuk, onboarding:

### Step 1

> When are you getting married?

### Step 2

> What's your estimated budget?

Options:

* < Rp25M
* Rp25–50M
* Rp50–100M
* Rp100–250M
* Rp250M+

### Step 3

> How many guests?

### Step 4

> What's your wedding style?

* Modern
* Traditional
* Minimalist
* Luxury
* Garden
* Intimate

Setelah itu:

> **Your wedding plan is ready.**

Sistem memberikan rekomendasi package/vendor.

---

# 24. Search

Search global:

> Search packages, vendors, or wedding ideas...

Contoh:

* "Paket wedding 300 pax"
* "Makeup Bandung"
* "Garden wedding"
* "Kebaya modern"
* "Wedding decoration"

---

# 25. Review & Rating

Setelah service selesai, customer dapat memberikan:

* Rating
* Review
* Photo
* Service quality
* Communication
* Value for money

Rating vendor:

**4.8 / 5**

---

# 26. Promo

Ans Wedding dapat memiliki:

* Flash deal
* Early booking
* Wedding season promo
* Bundle discount
* Voucher
* Referral

Contoh:

> **Book Your Wedding 6 Months Early**
>
> Save up to Rp5.000.000

---

# 27. Admin Dashboard

Admin dapat melihat:

### Overview

```text
Total Users
12,430

Active Bookings
486

Revenue
Rp 2.4B

Pending Payment
32

Active Vendors
184
```

### Management

* User Management
* Vendor Management
* Package Management
* Category Management
* Booking Management
* Payment Management
* Chat Management
* Review Management
* Portfolio Management
* Promo Management
* CMS Landing Page

---

# 28. Vendor Dashboard

Walaupun MVP dapat fokus customer, vendor dashboard sebaiknya dipersiapkan sejak awal.

Vendor dapat:

* Manage profile
* Upload portfolio
* Create packages
* Set price
* Set availability
* Manage booking
* Chat customer
* Manage orders
* View revenue
* Manage reviews

---

# 29. Design Direction

## Brand Personality

Ans Wedding harus terasa:

* Elegant
* Romantic
* Modern
* Warm
* Trustworthy
* Young
* Premium tetapi tidak terlalu eksklusif

Hindari desain wedding yang terlalu:

* Kuno
* Terlalu floral
* Terlalu formal
* Terlalu banyak ornamen

Targetnya adalah **Gen Z / young millennial wedding experience**.

---

# 30. Recommended Visual Theme

### Concept

**Modern Romantic Luxury**

Warna:

```text
Primary
Deep Burgundy

Secondary
Warm Champagne

Background
Ivory / Cream

Text
Dark Charcoal

Accent
Soft Rose
```

Contoh palette:

```text
#641C2D
#D6B98C
#F9F5EF
#292626
#C98F98
```

---

# 31. Typography

### Heading

**Playfair Display**

Digunakan untuk:

* Hero headline
* Wedding title
* Section heading

### Body

**Inter**

Digunakan untuk:

* Navigation
* Description
* Button
* Form
* Dashboard

Kombinasi:

> **Playfair Display + Inter**

memberikan kesan editorial wedding tetapi tetap modern.

---

# 32. UI Style

Gunakan:

* Large photography
* Rounded cards
* Soft shadows
* Minimal border
* Generous whitespace
* Elegant typography
* Subtle animation

Radius:

**12–20px**

Button:

* Rounded 10–12px
* Medium weight
* Tidak terlalu pill kecuali filter/tag

---

# 33. Landing Page Layout

```text
┌─────────────────────────────────────────┐
│ ANS WEDDING      Explore  Portfolio     │
│                 Packages    Login       │
├─────────────────────────────────────────┤
│                                         │
│       YOUR DREAM WEDDING                │
│          STARTS HERE                    │
│                                         │
│  Plan your perfect wedding with         │
│  trusted vendors and curated packages.  │
│                                         │
│   [ Explore Packages ]                  │
│                                         │
│          [ HERO WEDDING IMAGE ]         │
│                                         │
├─────────────────────────────────────────┤
│ Popular Wedding Packages                │
│                                         │
│ [Card] [Card] [Card]                    │
├─────────────────────────────────────────┤
│ Explore Wedding Services                │
│                                         │
│ Catering Decoration Makeup Attire       │
│ Photo    Venue      Entertainment       │
├─────────────────────────────────────────┤
│ Real Weddings                           │
│                                         │
│ [Large] [Small] [Small]                │
├─────────────────────────────────────────┤
│ How Ans Wedding Works                   │
├─────────────────────────────────────────┤
│ Testimonials                            │
├─────────────────────────────────────────┤
│ Start Planning Your Wedding             │
├─────────────────────────────────────────┤
│ Footer                                  │
└─────────────────────────────────────────┘
```

---

# 34. Mobile Navigation

Karena target user kemungkinan besar mobile-first:

```text
Home
Explore
Bookings
Chat
Profile
```

Bottom navigation:

```text
⌂ Home
⌕ Explore
♡ Saved
▣ Booking
☻ Profile
```

Chat dapat muncul sebagai notification/badge.

---

# 35. Customer Dashboard Mobile

```text
Good Morning, Aulia ❤️

Your Wedding

20 DEC 2026

127
DAYS TO GO

────────────────

Upcoming
Makeup Trial
12 Oct
[View Details]

────────────────

My Bookings

Elegant Wedding
Confirmed

────────────────

Planning Progress

████████░░ 72%

[Continue Planning]

────────────────

Quick Actions

[Checklist]
[Payments]
[Album]
[Chat]
```

---

# 36. Main User Journey

## Journey 1 — Find Package

```text
Landing
 ↓
Explore Packages
 ↓
Filter
 ↓
Package Detail
 ↓
View Portfolio
 ↓
Book
```

## Journey 2 — Build Custom Wedding

```text
Explore
 ↓
Build Your Wedding
 ↓
Catering
 ↓
Decoration
 ↓
Makeup
 ↓
Attire
 ↓
Photography
 ↓
Review
 ↓
Booking
```

## Journey 3 — Manage Wedding

```text
Login
 ↓
Dashboard
 ↓
Checklist
 ↓
Booking
 ↓
Payment
 ↓
Schedule
 ↓
Chat Vendor
 ↓
Wedding Day
 ↓
Album
 ↓
Review
```

---

# 37. MVP Scope

Untuk versi pertama, jangan langsung membuat semua fitur.

### MVP wajib:

**Authentication**

* Login
* Register
* Forgot password

**Landing Page**

* Hero
* Categories
* Featured packages
* Portfolio
* CTA

**Marketplace**

* Package listing
* Category listing
* Search
* Filter
* Package detail

**Booking**

* Select date
* Booking
* Order summary
* Payment/DP
* Booking status

**Customer**

* Dashboard
* Booking
* Payment
* Profile

**Communication**

* Chat support

**Portfolio**

* Wedding portfolio
* Gallery

---

# 38. Phase 2

Setelah MVP stabil:

* Vendor marketplace
* Vendor dashboard
* Customer ↔ vendor chat
* Wedding checklist
* Wedding timeline
* Album
* Review
* Favorite
* Promo
* Personalized recommendation
* Installment payment
* Notification

---

# 39. Phase 3

Advanced features:

### Wedding Budget Planner

User memasukkan budget:

**Rp100.000.000**

Sistem membantu membagi:

```text
Venue          20%
Catering       25%
Decoration     15%
Attire          8%
Makeup          5%
Photo/Video     8%
Entertainment   5%
Others         14%
```

### AI Wedding Recommendation

Contoh:

> Budget kamu Rp75 juta, 300 tamu, dan style modern minimalist.

Ans Wedding merekomendasikan:

* 3 package
* 5 decoration vendors
* 3 makeup artists
* 3 photographers

### Wedding Inspiration

Feed seperti Pinterest/Instagram khusus wedding.

---

# 40. Business Model

Ans Wedding dapat menggunakan:

### Commission

Persentase dari setiap transaksi vendor.

Contoh:

**5–15% commission**

### Vendor Subscription

Vendor premium mendapatkan:

* Featured placement
* More portfolio slots
* Analytics
* Priority leads
* Verified badge

### Featured Listing

Vendor membayar untuk muncul di:

* Homepage
* Recommended
* Search top result

### Premium Customer

Fitur:

* Wedding planner
* Personal consultant
* Exclusive vendors
* Priority support

---

# 41. Important Business Rules

### Booking

Booking tidak langsung dianggap confirmed sebelum:

1. Availability vendor tersedia.
2. User menyelesaikan DP.
3. Payment berhasil diverifikasi.

### Cancellation

Setiap package memiliki cancellation policy.

Contoh:

```text
>90 days before wedding
Full refund

60–90 days
75% refund

30–59 days
50% refund

<30 days
Non-refundable
```

Angka di atas hanya contoh dan harus disesuaikan dengan kebijakan bisnis/vendor.

---

# 42. Status Booking

Gunakan status yang mudah dipahami:

```text
Draft
Pending Payment
Payment Verification
Confirmed
In Preparation
Completed
Cancelled
Refunded
```

---

# 43. Data Model Utama

Entity:

```text
User
Vendor
Category
Service
Package
PackageItem
Portfolio
Booking
BookingItem
Payment
Review
Chat
Message
Favorite
Notification
WeddingProfile
WeddingChecklist
WeddingSchedule
Album
Promo
Voucher
```

Relasi sederhananya:

```text
Vendor
  │
  ├── Services
  ├── Packages
  └── Portfolio

Package
  │
  └── Package Items

User
  │
  ├── Wedding Profile
  ├── Booking
  ├── Favorite
  ├── Chat
  ├── Album
  └── Reviews

Booking
  │
  ├── Payment
  ├── Schedule
  └── Booking Items
```

---

# 44. Success Metrics

### Acquisition

* Landing → Register conversion
* Register → Explore conversion

### Marketplace

* Package view
* Portfolio view
* Favorite
* Add to booking

### Transaction

* Booking conversion rate
* Payment completion rate
* Average booking value

### Engagement

* Monthly active users
* Chat usage
* Checklist completion
* Album usage

### Business

* GMV
* Commission revenue
* Vendor retention
* Customer repeat/referral rate

---

# 45. Recommended Information Architecture

```text
HOME
│
├── Explore
│   ├── Packages
│   ├── Vendors
│   ├── Categories
│   └── Portfolio
│
├── Plan
│   ├── Build Wedding
│   ├── Budget Planner
│   └── Checklist
│
├── Booking
│   ├── Active
│   ├── Upcoming
│   └── History
│
├── Chat
│
└── Profile
    ├── Personal Info
    ├── Wedding Profile
    ├── Payment
    ├── Favorite
    ├── Album
    └── Settings
```

---

# 46. Recommended Figma Pages

Untuk pengerjaan UI/UX, struktur file Figma:

```text
00 — Cover

01 — Design System
    ├── Colors
    ├── Typography
    ├── Icons
    ├── Buttons
    ├── Inputs
    ├── Cards
    ├── Navigation
    └── Components

02 — Landing Page

03 — Authentication

04 — Explore

05 — Package

06 — Vendor

07 — Portfolio

08 — Booking

09 — Payment

10 — Customer Dashboard

11 — Checklist

12 — Schedule

13 — Album

14 — Chat

15 — Profile

16 — Notifications

17 — Admin Dashboard

18 — Vendor Dashboard

19 — Responsive / Mobile
```

---

# 47. Core Screens Prioritas

Jika ingin mulai desain sekarang, saya sarankan jangan langsung membuat seluruh halaman.

Buat **12 screen utama** terlebih dahulu:

1. Landing Page
2. Login
3. Register
4. Explore Packages
5. Package Detail
6. Portfolio Detail
7. Build Your Wedding
8. Booking Checkout
9. Payment
10. Customer Dashboard
11. Booking Detail
12. Chat

Jika 12 screen ini sudah bagus, sisanya relatif mudah diturunkan dari design system.

---

# 48. Brand Experience

Ans Wedding sebaiknya tidak terasa seperti marketplace biasa.

Jangan membuat pengalaman seperti:

> Tokopedia versi wedding.

Lebih baik terasa seperti:

> **Pinterest + Wedding Planner + Marketplace + Booking Platform**

Pengalaman ideal:

**Inspiration → Discovery → Planning → Booking → Management → Memories**

Dengan demikian Ans Wedding bukan hanya tempat membeli jasa wedding, tetapi menjadi **digital companion bagi calon pengantin sejak mulai merencanakan sampai setelah hari pernikahan.**

---

# 49. Recommended Product Positioning

Positioning utama:

> **Ans Wedding — One place for your wedding journey.**

Alternatif tagline:

> **Plan. Book. Celebrate.**

atau

> **From “Yes” to “I Do”.**

atau untuk pasar Indonesia:

> **Dari Rencana Jadi Pernikahan Impian.**

Saya paling merekomendasikan:

### **Ans Wedding**

**From “Yes” to “I Do”.**

Karena pendek, emosional, mudah diingat, dan cocok untuk brand yang menyasar calon pengantin muda.
