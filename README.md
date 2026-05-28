# 🌾 Smart Crop Insurance System (Master Documentation)

> **AgriProtect & GreenShield Platform**: An end-to-end digitized crop insurance marketplace, policy, and claims tracker. Designed to eliminate manual processing delays, secure transactions, and bring complete transparency to agricultural risk management.

---

## 📖 Table of Contents
1. [Project Overview](#-project-overview)
2. [Key Architecture & System Flow](#-key-architecture--system-flow)
3. [User Roles & Portals](#-user-roles--portals)
4. [Claims State Machine & Verification Engine](#-claims-state-machine--verification-engine)
5. [Database Schema (Detailed Columns & Relations)](#-database-schema-detailed-columns--relations)
6. [MVC Directory & Controller Structure](#-mvc-directory--controller-structure)
7. [Tech Stack](#-tech-stack)
8. [Live Server Credentials & Access](#-live-server-credentials--access)
9. [Local Deployment Guide](#-local-deployment-guide)
10. [Future Roadmap](#-future-roadmap)

---

## 📌 Project Overview
Traditional crop insurance relies on paper documents, manual surveying, and disjointed communication channels. Payouts for droughts, storms, or pest damage can take months, threatening the livelihoods of farmers.

The **Smart Crop Insurance System** solves this by establishing a direct, digitized relationship between **Farmers**, **Insurance Companies (Proposers)**, and **Administrators**:
*   **Farmers** configure land size, crop types, and GPS coordinates, instantly view available coverages, purchase policies, and file claims.
*   **Insurers** configure premiums, coverage caps, audit claims, trigger field audits, and record status logs.
*   **Administrators** monitor system-wide compliance, active risk pools, and platform health.

---

## 🏛️ Key Architecture & System Flow

```mermaid
graph TD
    %% Role Portals
    Farmer[👨‍🌾 Farmer Portal]
    Insurer[🏢 Proposer / Insurer Portal]
    Admin[⚙️ Admin Dashboard]
    
    %% Engine Middleware
    Auth[🔑 Laravel Auth & Role Middleware]
    
    %% DB SQLite
    DB[(🗄️ SQLite Database)]
    
    %% Visual Connections
    Farmer --> Auth
    Insurer --> Auth
    Admin --> Auth
    
    Auth -->|Queries & Updates| DB
    
    %% Features
    DB -->|Read/Write Profiles & Policies| Farmer
    DB -->|Read/Write Claims & Plans| Insurer
    DB -->|Audit Logs & Global Overview| Admin
```

---

## 🎯 User Roles & Portals

### 1. 👨‍🌾 Farmers (Beneficiaries)
*   **Dynamic Land Profile**: Set land area (Acres), crop category, geographic region, and exact GPS coordinates (Latitude & Longitude).
*   **Marketplace Comparison**: Browse plans, compare premium/coverage ratios, and purchase policies.
*   **Claim Submission**: Initiate claims by choosing damage types (e.g., *Drought, Flood, Pest, Storm*), explaining damage, and inputting the damage percentage.
*   **Live Payout Estimation**: Built-in formula estimates the potential payout amount:
    $$\text{Payout} = \text{Plan Coverage} \times \left( \frac{\text{Damage \%}}{100} \right)$$
*   **Claim Timeline Tracker**: Interactive graphic tracker displaying logs at every step.

### 2. 🏢 Proposers (Insurers / Underwriters)
*   **Plan Publisher**: Create crop plans with crop type constraints, premium rates, duration limits, and coverage amounts.
*   **Underwriting Console**: Approve or reject policy registrations.
*   **Claims Assessor**: Inspect filed claims, view geographical damage coordinates, and set verification flags.
*   **Field Audit Dispatcher**: Escalate claims needing physical inspection by transitioning them to `field_verification`.

### 3. ⚙️ System Administrators
*   **Central Audit Ledger**: Inspect complete system logs, system assets, active policies, and claim volumes.
*   **User Management & Moderation**: Block or verify insurance providers and farmer accounts.
*   **Global Diagnostics**: View app stats and platform metrics.

---

## 🔄 Claims State Machine & Verification Engine

Every claim undergoes a strict lifecycle state engine to ensure full transparency and auditability:

```mermaid
stateDiagram-v2
    [*] --> Submitted : Farmer Files Claim
    Submitted --> Under_Review : Insurer Opens Claim
    Under_Review --> Field_Verification : On-Site Audit Triggered
    Under_Review --> Approved : Claims Authorized
    Field_Verification --> Approved : Audit Matches Claims
    Field_Verification --> Rejected : Audit Disproves Claims
    Under_Review --> Rejected : Fraud / Out of Coverage
    Approved --> [*]
    Rejected --> [*]
```

### 📋 Status Matrix Definitions:
*   **Submitted**: Initial report from the farmer; system automatically calculates proposed compensation.
*   **Under Review**: Currently evaluated by the insurance provider.
*   **Field Verification**: Flagged for on-site damage inspection. Flags include `pending_inspection`, `inspected`, or `disputed` with text reasons.
*   **Approved / Rejected**: Final states. Triggers automated logs, records remarks, and locks claims from further editing.

---

## 💾 Database Schema (Detailed Columns & Relations)

Below is the exact physical layout of the SQLite database tables:

### 1. `users` (Credentials & Access control)
*   `id` (BigInt, Primary Key)
*   `name` (String)
*   `email` (String, Unique)
*   `password` (String)
*   `role` (Enum: `admin`, `proposer`, `farmer`)
*   `timestamps`

### 2. `farmer_profiles` (Farmer metadata)
*   `id` (BigInt, Primary Key)
*   `user_id` (Foreign Key -> `users.id` cascade)
*   `land_size` (String, e.g., "10 Acres")
*   `crop_type` (String)
*   `region` (String, e.g., "North")
*   `latitude` (Decimal 10,8)
*   `longitude` (Decimal 11,8)
*   `timestamps`

### 3. `proposer_profiles` (Insurance company metadata)
*   `id` (BigInt, Primary Key)
*   `user_id` (Foreign Key -> `users.id` cascade)
*   `company_name` (String)
*   `timestamps`

### 4. `insurance_plans` (Available coverages)
*   `id` (BigInt, Primary Key)
*   `proposer_id` (Foreign Key -> `users.id` cascade)
*   `crop_type` (String)
*   `region` (String)
*   `premium` (Decimal 10,2)
*   `coverage` (Decimal 10,2)
*   `duration` (Integer, months)
*   `timestamps`

### 5. `policies` (Subscriptions)
*   `id` (BigInt, Primary Key)
*   `farmer_id` (Foreign Key -> `users.id`)
*   `plan_id` (Foreign Key -> `insurance_plans.id`)
*   `status` (Enum: `pending`, `active`, `expired`, `rejected`)
*   `start_date` (Date)
*   `end_date` (Date)
*   `timestamps`

### 6. `claims` (Loss filing records)
*   `id` (BigInt, Primary Key)
*   `policy_id` (Foreign Key -> `policies.id` cascade)
*   `status` (Enum: `Submitted`, `Under Review`, `field_verification`, `Approved`, `Rejected`)
*   `verification_flag` (String: e.g. `pending_inspection`, `verified`)
*   `verification_reason` (Text)
*   `damage_type` (String: `flood`, `drought`, `pest`, `storm`)
*   `damage_percentage` (Integer: 0 to 100)
*   `calculated_amount` (Decimal 12,2)
*   `description` (Text)
*   `remarks` (Text, rejection/approval notes)
*   `timestamps`

### 7. `claim_logs` (Immutable timeline audits)
*   `id` (BigInt, Primary Key)
*   `claim_id` (Foreign Key -> `claims.id` cascade)
*   `status` (String, state transition tag)
*   `timestamps`

### 8. `audit_logs` & `notifications`
*   Track global admin system interactions and automated user updates.

---

## 📂 MVC Directory & Controller Structure

The business logic is neatly isolated inside Laravel's standard MVC architecture:

```
app/
├── Http/
│   └── Controllers/
│       ├── Auth/                    # Complete Breeze auth routing (Login, Register, Password)
│       ├── AdminController.php      # Manages Admin dashboard queries and system moderation
│       ├── FarmerController.php     # Manages profiles, policy marketplace, and claim filing
│       ├── ProposerController.php   # Manages plan creations, underwriting, and audits
│       ├── ClaimController.php      # Controls the Claims state transitions and logs
│       ├── PolicyController.php     # Handles policy creations and subscriptions
│       ├── ProfileController.php    # Standard profile settings updater
│       └── Controller.php           # Base Controller class
├── Models/
│   ├── User.php                     # User core authentication model & relations
│   ├── FarmerProfile.php            # Geo coordinates and crop configs
│   ├── ProposerProfile.php          # Insurer company metadata
│   ├── InsurancePlan.php            # Insurance plan details
│   ├── Policy.php                   # Active policies relations
│   ├── Claim.php                    # Claim records and payout calculations
│   └── ClaimLog.php                 # Immutable state timeline logs
```

---

## 🛠️ Tech Stack
*   **Core Backend**: PHP 8.5+ with **Laravel 12** framework
*   **Database**: SQLite 3 (Fully relational, zero-setup, lightning-fast file DB)
*   **CSS / UI Style**: **Tailwind CSS** (v4.0) with clean layout components
*   **Frontend Reactivity**: **Alpine.js** (for smooth modals and state transitions)
*   **Asset Bundler**: **Vite 7.3**

---

## 🔑 Live Server Credentials & Access

The project development server is actively running on your system! 

👉 **Access Link**: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

Log in to any of the seeded roles using the password **`password`**:

| Role Portal | Test Email Address | Pre-Seeded Scenario Data |
| :--- | :--- | :--- |
| **Admin User** | `admin@admin.com` | Access system-wide metrics and user directories. |
| **Farmer (John)** | `farmer@admin.com` | Has active Wheat policy; filed a Drought claim (Under Review). |
| **Farmer (Jane)** | `farmer2@admin.com` | Has Corn policy; filed a storm damage claim (Verification). |
| **Insurer (AgriProtect)** | `proposer@admin.com` | Manages 3 distinct plans; audits John's Wheat claim. |
| **Insurer (GreenShield)** | `proposer2@admin.com` | Manages 3 distinct plans; sets Jane's claim to verification. |

---

## 🚀 Local Deployment Guide

If you need to redeploy or clone this to another machine, execute the following commands:

```bash
# 1. Install Composer dependencies
composer install

# 2. Setup Environment Configuration
copy .env.example .env

# 3. Generate Encryption Key
php artisan key:generate

# 4. Create local SQLite Database
# PowerShell:
New-Item -ItemType File -Path database/database.sqlite -Force
# Unix:
touch database/database.sqlite

# 5. Build Database Schemas & Run Seeders
php artisan migrate:fresh --seed

# 6. Install NodeJS Packages & Compile Assets
npm install
npm run build

# 7. Start the Development Server
php artisan serve
```

---

## 🔮 Future Roadmap
1.  **AI Satellite & Drone Damage Verification**: Integration of GIS/satellite imagery to automate damage percentage calculation.
2.  **Weather Index Parametric Insurance**: Integration with Weather APIs to automatically trigger claims when rainfall drops below a threshold.
3.  **Smart Payout Gateways**: Real-time banking API integrations for automated payouts within seconds of approval.
4.  **Multi-signature Fraud Prevention**: Multi-level authorization checkpoints for claims exceeding set threshold amounts.
