# FamilyDrive

> Shared car management for households — book, approve, and coordinate family vehicles without WhatsApp threads.

---

## 🧠 Concept

### What problem are you solving?

In Belgium, many families share one or two cars across multiple household members — parents, adult children, partners. Coordinating who uses the car and when typically happens through chat groups, sticky notes on the fridge, or just plain conflict at the front door.

**FamilyDrive** replaces that chaos with a structured booking system: members request a car, admins approve or reject it, and everyone sees the same calendar in real time.

### Why does this matter in Belgium?

- **Car ownership is high but shared** — Belgium has roughly 6.5 million registered passenger vehicles for ~5 million households. Many families own one or two cars expected to serve multiple drivers.
- **Public transport gaps** — outside Brussels, Antwerp, and Ghent, public transport coverage is limited. The family car remains essential for work, school runs, and medical appointments.
- **Multi-generational living** — multigenerational households and co-housing arrangements are increasingly common in Belgium. Multiple adults, one shared asset, zero coordination system.

### Who are the users?

| Role | Scenario |
|------|----------|
| **Household admin** | Parent or primary car owner who approves/rejects booking requests and manages household members |
| **Household member** | Adult child, partner, or co-habitant who books the car and waits for approval |
| **Multi-household member** | Someone belonging to more than one household (e.g. splits time between two homes) — sees all their cars in one unified calendar |

---

## ⚙️ Installation

### Requirements

- PHP 8.2+
- Composer
- Node.js 18+ & npm
- MySQL 8+ or MariaDB 10.6+

### 1. Clone the repository

```bash
git clone https://github.com/your-username/familydrive.git
cd familydrive
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and fill in your database credentials:

```env
APP_NAME=FamilyDrive
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=familydrive
DB_USERNAME=root
DB_PASSWORD=your_password
```

| Variable | Description |
|----------|-------------|
| `APP_NAME` | Name shown in the browser tab |
| `APP_URL` | Full base URL of your installation |
| `DB_DATABASE` | MySQL database name (must be created manually) |
| `DB_USERNAME` / `DB_PASSWORD` | MySQL credentials |

### 4. Create the database

```sql
CREATE DATABASE familydrive CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run migrations + seed

```bash
php artisan migrate --seed
```

This creates all tables and populates them with:

| Table | Records |
|-------|---------|
| Users | 5 (including a fixed test account) |
| Households | 3 with full address data |
| Household members | ~3 members each, with admin/member roles |
| Cars | 2 per household (6 total) |
| Bookings | ~5 per household spread over the current month |
| Booking approvals | 70% of bookings have an approval record |
| Approval rules | 2 per household |

### 6. Build frontend assets

```bash
# Development (with hot reload via Vite)
npm run dev

# Production build
npm run build
```

### 7. Start the server

```bash
php artisan serve
```

Go to [http://127.0.0.1:8000](http://127.0.0.1:8000) and log in with:

```
Email:    wout@vanlommel.com
Password: password
```

---

## 🧪 Usage

### Dashboard & Calendar

The home screen shows:

- A **monthly calendar** with all bookings from your households
- Each calendar event shows the **start time + car name**, colour-coded per vehicle
- A small dot indicates booking status — yellow for pending, red for rejected (no dot = approved)
- **Household filter tabs** appear automatically when you belong to multiple households
- Navigate months with the arrow buttons, or click **Today** to jump back to the current month

### Creating a booking

1. Click **+ New Booking** from the dashboard or bookings page
2. Select the household and the car you need
3. Set start and end date/time
4. Optionally add a reason (visible to the admin)
5. Submit — the booking enters **pending** status until an admin acts on it

### Approving or rejecting

Any admin of the household can open a pending booking and click **Approve** or **Reject**. The status updates immediately and the calendar reflects it in real time on next load.

### Managing a household

- Create a household — you automatically become its admin
- From the household detail page, add members by email address and assign them a role
- Each household has its own car fleet, member list, and booking history

### Bookings list

The bookings page groups bookings into **Upcoming** and **Past** sections. Use the filter bar at the top to show only pending, approved, or rejected bookings, or filter by household.

### Example scenarios

**Scenario 1 — Saturday grocery run**
> Lena (member) books the Toyota Yaris for Saturday 09:00–12:00. Her father (admin) approves it. The car block turns solid on the calendar and no one else will accidentally take it.

**Scenario 2 — Conflicting requests**
> Pieter requests the same Yaris on Saturday 10:00–14:00. The admin sees the overlap, rejects Pieter's request, and Pieter sees the rejection in his bookings list.

**Scenario 3 — Multi-household user**
> An au pair lives with two different families and belongs to both households. She sees both households' cars in one calendar. She can filter to either household with one click.

---

## 🔥 Momentum Factor

### What makes this app powerful?

- **Zero coordination overhead** — every booking is structured, timestamped, and requires explicit approval. "I thought you weren't using it" stops being a conversation.
- **Multi-household in one account** — the calendar merges all your households without confusion. Filter with one click when you need focus.
- **Approval rules engine** — the `approval_rules` table lays the foundation for automated logic: max days in advance, time-slot restrictions per user, maximum bookings per week. Currently reviewed manually — trivially extensible to run automatically on every new booking.
- **Soft deletes throughout** — nothing is destroyed, only archived. Audit who had the car on any given date without losing data.
- **Role-based access built in** — admins and members have different capabilities without heavyweight permission packages. The pattern is clean and easy to extend.

### How could it scale into a real product?

| Feature | What it unlocks |
|---------|----------------|
| **Push / email notifications** | Alert members when a booking is approved or rejected; notify admins of new requests |
| **Recurring bookings** | "Every Tuesday morning" for commuters with predictable patterns |
| **Conflict detection** | Automatically block overlapping bookings for the same car |
| **Invite links** | Join a household via a shareable link instead of email lookup by an admin |
| **Mobile app** | A React Native wrapper around the same API — same data, native feel |
| **Insurance & usage logs** | Exportable log of who drove when — useful for claims and parental oversight of young drivers |
| **Cooperative fleet** | Scale households into organisations — neighbourhood car-sharing, office fleets, co-housing communities |

The data model is clean enough that FamilyDrive could grow from a family tool into a **community car-sharing platform** with minimal architectural changes. Households become organisations, members get subscription plans, and bookings feed into billing.

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 13 (PHP 8.2+) |
| Frontend | Blade templates + Tailwind CSS |
| Database | MySQL 8 |
| Auth | Laravel built-in session auth |
| Data safety | Eloquent `SoftDeletes` on all major models |
| Dev tooling | Vite, Laravel Factories & Seeders |

---

## License

MIT
