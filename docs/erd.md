Tentu. Untuk Ans Wedding, saya sarankan ERD-nya jangan dibuat sekadar marketplace biasa, karena PRD tadi punya tiga domain besar:

Marketplace — vendor, service, package, portfolio.
Wedding journey — profil pasangan, checklist, timeline, album.
Commerce — booking, payment, chat, review, promo.

Saya akan buat model yang cukup lengkap tetapi masih realistis untuk MVP dan bisa dikembangkan ke Phase 2/3.

1. ERD Konseptual
   USER
   │
   ├───────────────┐
   │ │
   ▼ ▼
   USER_ROLE WEDDING_PROFILE
   │ │
   │ ├── WEDDING_CHECKLIST
   │ ├── WEDDING_TASK
   │ ├── WEDDING_SCHEDULE
   │ └── ALBUM
   │ └── ALBUM_MEDIA
   │
   ├── FAVORITE
   │ ├── PACKAGE
   │ ├── VENDOR
   │ └── PORTFOLIO
   │
   ├── BOOKING
   │ │
   │ ├── BOOKING_ITEM
   │ │ └── SERVICE
   │ │
   │ ├── BOOKING_PAYMENT
   │ │
   │ └── BOOKING_STATUS_HISTORY
   │
   ├── REVIEW
   │ └── SERVICE / PACKAGE / VENDOR
   │
   ├── CHAT_CONVERSATION
   │ └── CHAT_MESSAGE
   │
   └── NOTIFICATION

CATEGORY
│
├── SERVICE
│ │
│ └── SERVICE_MEDIA
│
└── PACKAGE
│
└── PACKAGE_ITEM
│
└── SERVICE

VENDOR
│
├── VENDOR_USER
├── SERVICE
├── PACKAGE
├── PORTFOLIO
│ └── PORTFOLIO_MEDIA
├── AVAILABILITY
└── REVIEW

PROMO
│
├── PROMO_USAGE
└── BOOKING 2. Prinsip Database

Saya rekomendasikan:

PostgreSQL
Primary key menggunakan UUID
Semua timestamp menggunakan UTC di database
Frontend menampilkan timezone Indonesia (Asia/Jakarta) sesuai kebutuhan
Money disimpan sebagai BIGINT, bukan floating point
Status menggunakan enum atau lookup table
File/gambar jangan disimpan di database, hanya URL/object key
Gunakan soft delete untuk entity penting

Contoh:

price = 85000000

bukan:

price = 85000000.50

Untuk Rupiah, integer sudah cukup.

3. Core User Tables
   users

Menyimpan akun seluruh pengguna.

Field Type Constraint Description
id UUID PK ID user
email VARCHAR(255) UNIQUE, NULL Email
phone VARCHAR(30) UNIQUE, NULL Nomor telepon
password_hash TEXT NULL Password terenkripsi/hash
full_name VARCHAR(150) NOT NULL Nama user
avatar_url TEXT NULL Foto profil
gender VARCHAR(20) NULL Gender
date_of_birth DATE NULL Tanggal lahir
status VARCHAR(30) NOT NULL active/blocked/pending
email_verified_at TIMESTAMP NULL Verifikasi email
phone_verified_at TIMESTAMP NULL Verifikasi phone
last_login_at TIMESTAMP NULL Login terakhir
created_at TIMESTAMP NOT NULL Waktu dibuat
updated_at TIMESTAMP NOT NULL Waktu diubah
deleted_at TIMESTAMP NULL Soft delete
roles
Field Type Constraint
id UUID PK
name VARCHAR(50) UNIQUE
description TEXT NULL
created_at TIMESTAMP NOT NULL

Contoh:

CUSTOMER
VENDOR
ADMIN
SUPPORT
user_roles

Karena satu user bisa saja memiliki lebih dari satu role.

Field Type Constraint
user_id UUID PK, FK users.id
role_id UUID PK, FK roles.id
created_at TIMESTAMP NOT NULL 4. Wedding Profile
wedding_profiles

Ini sangat penting karena dashboard customer berorientasi pada pasangan.

Field Type Constraint Description
id UUID PK
user_id UUID FK users.id
partner_name VARCHAR(150) NULL Nama pasangan
bride_name VARCHAR(150) NULL Nama pengantin wanita
groom_name VARCHAR(150) NULL Nama pengantin pria
wedding_date DATE NULL Tanggal pernikahan
wedding_location TEXT NULL Lokasi
venue_name VARCHAR(255) NULL Nama venue
guest_count INT NULL Jumlah tamu
budget_min BIGINT NULL Budget minimum
budget_max BIGINT NULL Budget maksimum
wedding_style VARCHAR(50) NULL modern/traditional/etc
wedding_type VARCHAR(50) NULL intimate/large/etc
story TEXT NULL Cerita pasangan
status VARCHAR(30) NOT NULL planning/completed
created_at TIMESTAMP NOT NULL
updated_at TIMESTAMP NOT NULL
Relationship
users 1 ──── 0..N wedding_profiles

Saya sengaja tidak memaksa 1:1, karena suatu akun secara teknis dapat pernah membuat lebih dari satu wedding profile.

5. Vendor
   vendors
   Field Type Constraint Description
   id UUID PK
   owner_user_id UUID FK users.id
   name VARCHAR(200) NOT NULL
   slug VARCHAR(220) UNIQUE
   description TEXT NULL
   logo_url TEXT NULL
   cover_url TEXT NULL
   phone VARCHAR(30) NULL
   email VARCHAR(255) NULL
   website_url TEXT NULL
   address TEXT NULL
   city VARCHAR(100) NULL
   province VARCHAR(100) NULL
   latitude DECIMAL(10,7) NULL
   longitude DECIMAL(10,7) NULL
   verification_status VARCHAR(30) NOT NULL
   status VARCHAR(30) NOT NULL
   average_rating DECIMAL(3,2) DEFAULT 0
   total_reviews INT DEFAULT 0
   total_bookings INT DEFAULT 0
   created_at TIMESTAMP NOT NULL
   updated_at TIMESTAMP NOT NULL
   deleted_at TIMESTAMP NULL

average_rating, total_reviews, dan total_bookings boleh berupa denormalized/cache field untuk mempercepat listing.

6. Vendor Categories
   categories
   Field Type Constraint
   id UUID PK
   parent_id UUID FK categories.id, NULL
   name VARCHAR(100) NOT NULL
   slug VARCHAR(120) UNIQUE
   description TEXT NULL
   icon VARCHAR(100) NULL
   image_url TEXT NULL
   sort_order INT DEFAULT 0
   status VARCHAR(30) NOT NULL
   created_at TIMESTAMP NOT NULL
   updated_at TIMESTAMP NOT NULL

Parent-child memungkinkan:

Makeup
├── Bridal Makeup
├── Groom Makeup
└── Family Makeup

atau:

Photography
├── Pre Wedding
├── Wedding Day
└── Cinematic 7. Services

Service adalah produk/jasa yang dapat dibeli secara individual.

services
Field Type Constraint
id UUID PK
vendor_id UUID FK vendors.id
category_id UUID FK categories.id
name VARCHAR(200) NOT NULL
slug VARCHAR(220) UNIQUE
description TEXT NULL
short_description VARCHAR(500) NULL
price BIGINT NOT NULL
price_type VARCHAR(30) NOT NULL
min_price BIGINT NULL
max_price BIGINT NULL
unit VARCHAR(50) NULL
duration_minutes INT NULL
capacity_min INT NULL
capacity_max INT NULL
location_type VARCHAR(30) NULL
status VARCHAR(30) NOT NULL
created_at TIMESTAMP NOT NULL
updated_at TIMESTAMP NOT NULL
deleted_at TIMESTAMP NULL

Contoh price_type:

FIXED
STARTING_FROM
RANGE
CUSTOM

Contoh:

Makeup Bridal
Rp5.000.000
FIXED

atau:

Catering
Starting from Rp25.000.000
STARTING_FROM 8. Service Media
service_media
Field Type Constraint
id UUID PK
service_id UUID FK services.id
media_type VARCHAR(30) NOT NULL
url TEXT NOT NULL
thumbnail_url TEXT NULL
alt_text VARCHAR(255) NULL
sort_order INT DEFAULT 0
created_at TIMESTAMP NOT NULL

media_type:

IMAGE
VIDEO 9. Package

Package adalah kumpulan service.

packages
Field Type Constraint
id UUID PK
vendor_id UUID FK vendors.id
category_id UUID FK categories.id, NULL
name VARCHAR(200) NOT NULL
slug VARCHAR(220) UNIQUE
description TEXT NULL
short_description VARCHAR(500) NULL
cover_url TEXT NULL
base_price BIGINT NOT NULL
original_price BIGINT NULL
guest_capacity INT NULL
duration_days INT NULL
wedding_style VARCHAR(50) NULL
featured BOOLEAN DEFAULT FALSE
status VARCHAR(30) NOT NULL
average_rating DECIMAL(3,2) DEFAULT 0
total_reviews INT DEFAULT 0
total_bookings INT DEFAULT 0
created_at TIMESTAMP NOT NULL
updated_at TIMESTAMP NOT NULL
deleted_at TIMESTAMP NULL 10. Package Items
package_items

Relasi package → service.

Field Type Constraint
id UUID PK
package_id UUID FK packages.id
service_id UUID FK services.id
quantity INT DEFAULT 1
price_override BIGINT NULL
is_optional BOOLEAN DEFAULT FALSE
notes TEXT NULL
sort_order INT DEFAULT 0
created_at TIMESTAMP NOT NULL

Contoh:

Elegant Wedding Package
│
├── Catering 500 Pax
├── Decoration
├── Bridal Makeup
├── Groom Makeup
├── Wedding Attire
└── Photography 11. Portfolio
portfolios

Portfolio merepresentasikan satu wedding story/project.

Field Type Constraint
id UUID PK
vendor_id UUID FK vendors.id
title VARCHAR(200) NOT NULL
slug VARCHAR(220) UNIQUE
couple_name VARCHAR(200) NULL
description TEXT NULL
wedding_date DATE NULL
location VARCHAR(255) NULL
guest_count INT NULL
wedding_style VARCHAR(50) NULL
cover_url TEXT NULL
budget_range_min BIGINT NULL
budget_range_max BIGINT NULL
is_featured BOOLEAN DEFAULT FALSE
status VARCHAR(30) NOT NULL
created_at TIMESTAMP NOT NULL
updated_at TIMESTAMP NOT NULL 12. Portfolio Media
portfolio_media
Field Type Constraint
id UUID PK
portfolio_id UUID FK portfolios.id
media_type VARCHAR(30) NOT NULL
url TEXT NOT NULL
thumbnail_url TEXT NULL
caption VARCHAR(255) NULL
category VARCHAR(50) NULL
sort_order INT DEFAULT 0
created_at TIMESTAMP NOT NULL

Kategori:

PRE_WEDDING
CEREMONY
RECEPTION
FAMILY
DECORATION
MAKEUP
ATTIRE
DETAIL
OTHER 13. Portfolio ↔ Services

Karena satu portfolio dapat melibatkan beberapa vendor/service.

portfolio_services
Field Type Constraint
portfolio_id UUID PK, FK
service_id UUID PK, FK
created_at TIMESTAMP NOT NULL

Contoh:

Portfolio:
Aulia & Rizky

Used Services:

- Rose Bridal Makeup
- Elegant Decoration
- XYZ Photography
- ABC Catering

14. Vendor Availability
    vendor_availabilities
    Field Type Constraint
    id UUID PK
    vendor_id UUID FK vendors.id
    service_id UUID FK services.id, NULL
    date DATE NOT NULL
    status VARCHAR(30) NOT NULL
    notes TEXT NULL
    created_at TIMESTAMP NOT NULL
    updated_at TIMESTAMP NOT NULL

Status:

AVAILABLE
BOOKED
BLOCKED 15. Booking

Ini merupakan tabel transaksi utama.

bookings
Field Type Constraint
id UUID PK
booking_number VARCHAR(50) UNIQUE
user_id UUID FK users.id
wedding_profile_id UUID FK wedding_profiles.id
vendor_id UUID FK vendors.id
package_id UUID FK packages.id, NULL
wedding_date DATE NOT NULL
venue_name VARCHAR(255) NULL
venue_address TEXT NULL
guest_count INT NULL
subtotal BIGINT NOT NULL
discount_amount BIGINT DEFAULT 0
service_fee BIGINT DEFAULT 0
tax_amount BIGINT DEFAULT 0
total_amount BIGINT NOT NULL
dp_amount BIGINT NULL
paid_amount BIGINT DEFAULT 0
remaining_amount BIGINT DEFAULT 0
status VARCHAR(40) NOT NULL
payment_status VARCHAR(40) NOT NULL
customer_notes TEXT NULL
cancellation_reason TEXT NULL
cancelled_at TIMESTAMP NULL
completed_at TIMESTAMP NULL
created_at TIMESTAMP NOT NULL
updated_at TIMESTAMP NOT NULL 16. Booking Items

Penting untuk mendukung:

Package + custom item.

booking_items
Field Type Constraint
id UUID PK
booking_id UUID FK bookings.id
service_id UUID FK services.id
package_item_id UUID FK package_items.id, NULL
service_name VARCHAR(200) NOT NULL
quantity INT NOT NULL
unit_price BIGINT NOT NULL
discount_amount BIGINT DEFAULT 0
total_price BIGINT NOT NULL
notes TEXT NULL
created_at TIMESTAMP NOT NULL

Penting: service_name dan unit_price disimpan sebagai snapshot.

Jadi kalau vendor kemudian mengubah harga service dari:

5 juta → 7 juta

booking lama tetap menunjukkan harga:

5 juta 17. Booking Status History
booking_status_histories
Field Type Constraint
id UUID PK
booking_id UUID FK bookings.id
from_status VARCHAR(40) NULL
to_status VARCHAR(40) NOT NULL
changed_by UUID FK users.id
note TEXT NULL
created_at TIMESTAMP NOT NULL

Contoh:

Pending Payment
↓
Confirmed
↓
In Preparation
↓
Completed 18. Payment

Saya sarankan payment dipisahkan dari booking karena satu booking dapat memiliki beberapa pembayaran.

payments
Field Type Constraint
id UUID PK
booking_id UUID FK bookings.id
payment_number VARCHAR(50) UNIQUE
amount BIGINT NOT NULL
payment_type VARCHAR(30) NOT NULL
method VARCHAR(50) NOT NULL
provider VARCHAR(50) NULL
external_transaction_id VARCHAR(255) NULL
status VARCHAR(30) NOT NULL
payment_url TEXT NULL
paid_at TIMESTAMP NULL
expired_at TIMESTAMP NULL
failure_reason TEXT NULL
metadata JSONB NULL
created_at TIMESTAMP NOT NULL
updated_at TIMESTAMP NOT NULL

payment_type:

DP
INSTALLMENT
FULL_PAYMENT
REFUND 19. Promo
promos
Field Type Constraint
id UUID PK
code VARCHAR(50) UNIQUE
name VARCHAR(150) NOT NULL
description TEXT NULL
discount_type VARCHAR(30) NOT NULL
discount_value BIGINT NOT NULL
max_discount BIGINT NULL
min_transaction BIGINT NULL
usage_limit INT NULL
usage_per_user INT DEFAULT 1
starts_at TIMESTAMP NOT NULL
ends_at TIMESTAMP NOT NULL
status VARCHAR(30) NOT NULL
created_at TIMESTAMP NOT NULL
updated_at TIMESTAMP NOT NULL

Discount:

PERCENTAGE
FIXED_AMOUNT 20. Promo Usage
promo_usages
Field Type Constraint
id UUID PK
promo_id UUID FK promos.id
user_id UUID FK users.id
booking_id UUID FK bookings.id
discount_amount BIGINT NOT NULL
used_at TIMESTAMP NOT NULL 21. Favorites

Satu tabel polymorphic sederhana:

favorites
Field Type Constraint
id UUID PK
user_id UUID FK users.id
target_type VARCHAR(30) NOT NULL
target_id UUID NOT NULL
created_at TIMESTAMP NOT NULL

Target:

PACKAGE
VENDOR
PORTFOLIO
SERVICE

Tambahkan unique:

UNIQUE(user_id, target_type, target_id) 22. Reviews
reviews
Field Type Constraint
id UUID PK
user_id UUID FK users.id
booking_id UUID FK bookings.id
vendor_id UUID FK vendors.id
package_id UUID FK packages.id, NULL
service_id UUID FK services.id, NULL
rating SMALLINT NOT NULL
title VARCHAR(150) NULL
comment TEXT NULL
is_verified BOOLEAN DEFAULT FALSE
status VARCHAR(30) NOT NULL
created_at TIMESTAMP NOT NULL
updated_at TIMESTAMP NOT NULL

Rating:

1–5

is_verified = true jika review berasal dari booking yang benar-benar selesai.

23. Review Media
    review_media
    Field Type Constraint
    id UUID PK
    review_id UUID FK reviews.id
    url TEXT NOT NULL
    thumbnail_url TEXT NULL
    created_at TIMESTAMP NOT NULL
24. Chat Conversation
    conversations
    Field Type Constraint
    id UUID PK
    type VARCHAR(30) NOT NULL
    customer_id UUID FK users.id
    vendor_id UUID FK vendors.id, NULL
    booking_id UUID FK bookings.id, NULL
    subject VARCHAR(255) NULL
    status VARCHAR(30) NOT NULL
    last_message_at TIMESTAMP NULL
    created_at TIMESTAMP NOT NULL
    updated_at TIMESTAMP NOT NULL

Type:

SUPPORT
VENDOR 25. Conversation Participants

Lebih scalable jika chat tidak hanya bergantung kepada customer/vendor.

conversation_participants
Field Type Constraint
conversation_id UUID PK, FK conversations.id
user_id UUID PK, FK users.id
joined_at TIMESTAMP NOT NULL
last_read_at TIMESTAMP NULL
is_muted BOOLEAN DEFAULT FALSE

Dengan model ini satu conversation bisa memiliki:

Customer
Vendor
Support
Admin 26. Chat Messages
messages
Field Type Constraint
id UUID PK
conversation_id UUID FK conversations.id
sender_id UUID FK users.id
message_type VARCHAR(30) NOT NULL
content TEXT NULL
metadata JSONB NULL
reply_to_id UUID FK messages.id, NULL
sent_at TIMESTAMP NOT NULL
edited_at TIMESTAMP NULL
deleted_at TIMESTAMP NULL

Message type:

TEXT
IMAGE
FILE
SYSTEM
BOOKING
PAYMENT 27. Message Attachments
message_attachments
Field Type Constraint
id UUID PK
message_id UUID FK messages.id
file_name VARCHAR(255) NOT NULL
file_url TEXT NOT NULL
mime_type VARCHAR(100) NOT NULL
file_size BIGINT NULL
created_at TIMESTAMP NOT NULL 28. Notifications
notifications
Field Type Constraint
id UUID PK
user_id UUID FK users.id
type VARCHAR(50) NOT NULL
title VARCHAR(200) NOT NULL
message TEXT NOT NULL
data JSONB NULL
read_at TIMESTAMP NULL
created_at TIMESTAMP NOT NULL

Contoh type:

BOOKING_CONFIRMED
PAYMENT_REMINDER
PAYMENT_SUCCESS
NEW_MESSAGE
SCHEDULE_REMINDER
PROMO
SYSTEM 29. Wedding Checklist
checklist_templates

Template global yang disediakan Ans Wedding.

Field Type
id UUID PK
title VARCHAR(200)
description TEXT
wedding_phase VARCHAR(50)
days_before_wedding INT
sort_order INT
is_default BOOLEAN
created_at TIMESTAMP
updated_at TIMESTAMP

Contoh:

Book Venue
days_before = 300
phase = 9_MONTHS
wedding_tasks

Task milik customer.

Field Type Constraint
id UUID PK
wedding_profile_id UUID FK wedding_profiles.id
template_id UUID FK checklist_templates.id, NULL
title VARCHAR(200) NOT NULL
description TEXT NULL
due_date DATE NULL
priority VARCHAR(20) NULL
status VARCHAR(20) NOT NULL
completed_at TIMESTAMP NULL
sort_order INT DEFAULT 0
created_at TIMESTAMP NOT NULL
updated_at TIMESTAMP NOT NULL

Status:

TODO
IN_PROGRESS
COMPLETED
SKIPPED 30. Wedding Schedule
wedding_schedules
Field Type
id UUID PK
wedding_profile_id UUID FK
booking_id UUID FK NULL
title VARCHAR(200)
description TEXT
start_at TIMESTAMP
end_at TIMESTAMP
location TEXT
reminder_minutes INT
status VARCHAR(30)
created_at TIMESTAMP
updated_at TIMESTAMP

Contoh:

Makeup Trial
12 October 2026
10:00–13:00
Rose Bridal Studio 31. Customer Album
albums
Field Type
id UUID PK
wedding_profile_id UUID FK
title VARCHAR(200)
description TEXT
cover_url TEXT
privacy VARCHAR(30)
status VARCHAR(30)
created_at TIMESTAMP
updated_at TIMESTAMP

Privacy:

PRIVATE
FAMILY_SHARED
PUBLIC 32. Album Media
album_media
Field Type
id UUID PK
album_id UUID FK
url TEXT
thumbnail_url TEXT
media_type VARCHAR(30)
title VARCHAR(200)
caption TEXT
category VARCHAR(50)
sort_order INT
uploaded_by UUID FK users.id
created_at TIMESTAMP 33. Wedding Inspiration

Karena PRD Phase 3 memiliki inspiration feed, sebaiknya struktur dasarnya sudah dipikirkan.

inspirations
Field Type
id UUID PK
author_user_id UUID FK users.id, NULL
vendor_id UUID FK vendors.id, NULL
title VARCHAR(200)
description TEXT
content_type VARCHAR(30)
cover_url TEXT
status VARCHAR(30)
published_at TIMESTAMP
created_at TIMESTAMP
updated_at TIMESTAMP

Namun tabel ini tidak perlu diimplementasikan pada MVP.

34. Vendor Availability — Enhancement

Untuk wedding, availability sebenarnya bisa lebih kompleks daripada sekadar tanggal.

Jika vendor memiliki beberapa team/resource, nantinya bisa dibuat:

vendor_resources

Contoh:

Rose Bridal
├── Team A
├── Team B
└── Team C

Namun untuk MVP cukup:

vendor_availabilities 35. Address

Untuk MVP, address boleh berupa field di vendor.

Jika nantinya vendor memiliki banyak lokasi, gunakan:

addresses
Field Type
id UUID PK
owner_type VARCHAR(30)
owner_id UUID
label VARCHAR(100)
address_line TEXT
city VARCHAR(100)
province VARCHAR(100)
postal_code VARCHAR(20)
country VARCHAR(100)
latitude DECIMAL(10,7)
longitude DECIMAL(10,7)
is_primary BOOLEAN
created_at TIMESTAMP
updated_at TIMESTAMP

Untuk MVP belum wajib.

36. Vendor Documents

Untuk verifikasi vendor.

vendor_documents
Field Type
id UUID PK
vendor_id UUID FK
document_type VARCHAR(50)
file_url TEXT
status VARCHAR(30)
reviewed_by UUID FK users.id
reviewed_at TIMESTAMP
rejection_reason TEXT
created_at TIMESTAMP

Contoh:

BUSINESS_LICENSE
IDENTITY
BANK_ACCOUNT
OTHER 37. Bank Account Vendor

Untuk payout.

vendor_bank_accounts
Field Type
id UUID PK
vendor_id UUID FK
bank_name VARCHAR(100)
account_name VARCHAR(150)
account_number VARCHAR(100)
is_primary BOOLEAN
verification_status VARCHAR(30)
created_at TIMESTAMP
updated_at TIMESTAMP

Data sensitif harus mendapat security consideration khusus.

38. Payout

Jika Ans Wedding mengambil commission, vendor membutuhkan payout.

vendor_payouts
Field Type
id UUID PK
vendor_id UUID FK
booking_id UUID FK
gross_amount BIGINT
commission_amount BIGINT
net_amount BIGINT
status VARCHAR(30)
paid_at TIMESTAMP
created_at TIMESTAMP
updated_at TIMESTAMP

Contoh:

Customer pays
Rp100M

Vendor gross
Rp100M

Ans commission
Rp10M

Vendor receives
Rp90M 39. Recommended Complete ERD

Berikut struktur relasi yang saya rekomendasikan:

                                    ┌──────────────┐
                                    │    ROLES     │
                                    └──────┬───────┘
                                           │
                                    ┌──────▼───────┐
                              ┌─────│ USER_ROLES   │
                              │     └──────┬───────┘
                              │            │
                         ┌────▼────────────▼────┐
                         │        USERS         │
                         └────┬────────┬────────┘
                              │        │
                ┌─────────────┘        └──────────────────┐
                ▼                                         ▼
      ┌──────────────────┐                       ┌────────────────┐
      │ WEDDING_PROFILES │                       │    VENDORS     │
      └───────┬──────────┘                       └───────┬────────┘
              │                                          │
      ┌───────┼───────────┐                ┌─────────────┼─────────────┐
      ▼       ▼           ▼                ▼             ▼             ▼

TASKS SCHEDULES ALBUMS SERVICES PACKAGES PORTFOLIOS
│ │ │ │
▼ │ ▼ ▼
ALBUM_MEDIA │ PACKAGE_ITEMS PORTFOLIO_MEDIA
│ │
│ ▼
│ SERVICES
│
▼
SERVICE_MEDIA

CATEGORY ──────────────┬────────── SERVICES
│
└────────── PACKAGES

USERS
│
├──────── FAVORITES ───────── PACKAGE
│ VENDOR
│ PORTFOLIO
│
├──────── BOOKINGS ───────────┐
│ │
│ ▼
│ BOOKING_ITEMS
│ │
│ ▼
│ SERVICES
│
│
├──────── PAYMENTS ◄────── BOOKINGS
│
├──────── REVIEWS ─────────── VENDOR
│ PACKAGE
│ SERVICE
│
├──────── CONVERSATIONS
│ │
│ ▼
│ PARTICIPANTS
│ │
│ ▼
│ MESSAGES
│ │
│ ▼
│ ATTACHMENTS
│
└──────── NOTIFICATIONS

BOOKINGS
│
├── BOOKING_STATUS_HISTORY
├── PAYMENTS
├── PROMO_USAGE ───────── PROMOS
└── VENDOR_PAYOUTS ───── VENDORS
