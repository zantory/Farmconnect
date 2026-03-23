<<<<<<< HEAD
# 🌾 FarmConnect — Farm-to-Consumer E-Commerce Marketplace

> A full-stack multi-role web platform that eliminates agricultural middlemen by directly connecting verified farmers with consumers — featuring real-time messaging, an auction system, integrated payments, and an in-house delivery network.

**Bachelor's Capstone Project | Kaunas University of Technology | Grade: First Division (74%)**

---

## 🚀 Live Features at a Glance

| Feature | Description |
|---|---|
| 🛒 Multi-vendor marketplace | Verified farmers list and sell fresh produce directly to consumers |
| 💬 Real-time messaging | Consumers chat with farmers about products before buying |
| 🏷️ Auction system | Farmers post bulk-order auctions; buyers respond with demand posts |
| 💳 PayPal integration | Secure card & PayPal checkout via PayPal Sandbox API |
| 🚚 In-house delivery | Region-based delivery assignment with live order status tracking |
| 📍 Dynamic delivery pricing | Google Maps API calculates delivery cost based on distance |
| 🔐 Farmer verification | Admin approves farmers before they can list products |
| ⭐ Ratings & reviews | Consumers rate products; farmers build reputation over time |
| 📧 SMTP email auth | Forgot-password flow with secure tokenised reset links |

---

## 🏗️ System Architecture

FarmConnect is built around **4 independent subsystems**, each with their own portal and access controls:

```
┌─────────────────────────────────────────────────────┐
│                    FarmConnect                      │
├──────────┬──────────┬──────────────┬────────────────┤
│  Admin   │  Farmer  │   Consumer   │    Delivery    │
│  Portal  │  Portal  │    Portal    │    Dashboard   │
└──────────┴──────────┴──────────────┴────────────────┘
                        │
              ┌─────────▼──────────┐
              │    MySQL Database   │
              │  (encrypted passwords│
              │   + SQL sessions)   │
              └────────────────────┘
```

**Admin** — manages the entire platform: approves farmers, handles queries, manages delivery staff, monitors orders and users.

**Farmer** — registers, submits declaration, awaits approval, then lists products, manages inventory, reviews transaction history, chats with buyers, posts auctions.

**Consumer** — browses products, adds to cart (€30 minimum), checks out via PayPal, tracks order status, chats with farmers, participates in auctions, leaves reviews.

**Delivery** — assigned by admin based on region, views assigned orders, updates delivery status in real time.

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Frontend** | HTML5, CSS3, JavaScript |
| **Backend** | PHP (with Composer for dependency management) |
| **Database** | MySQL / SQL |
| **Local Server** | XAMPP |
| **IDE** | Visual Studio Code |
| **Payments** | PayPal REST API (Sandbox) |
| **Delivery Pricing** | Google Maps Distance Matrix API |
| **Email** | SMTP (forgot password / notifications) |
| **Security** | Encrypted password storage, tokenised password reset, admin-only farmer approval |

---

## ✨ Key Features Deep Dive

### 🛒 Marketplace
- Farmers create product listings with price, stock quantity, city of origin, and description
- Consumers browse, search, filter, and view full product detail pages
- Cart with live item count in header; minimum order value of €30 enforced at checkout
- Quantity controls (+/–) and cart clearing on the cart page

### 💬 Messaging System
- Real-time chat between consumers and farmers
- Farmer-to-farmer chat also supported
- Users labelled as `Name(farmer)` vs regular username to avoid confusion
- Buyers cannot message other buyers — keeps marketplace communication focused

### 🏷️ Auction System
- Farmers post bulk-sale auction listings with product details and timestamp
- Consumers post bulk-demand listings (e.g. "need 200kg of tomatoes")
- Either party can message the other directly from the auction page
- Admin can view and moderate all auction posts

### 🚚 Delivery System
- Admin creates delivery user accounts and assigns them to specific regions
- Delivery cost is dynamically calculated using Google Maps API based on consumer's address
- Delivery personnel update order status (assigned → in transit → delivered)
- Consumers track live order status from their portal

### 🔐 Security
- All passwords stored in encrypted format in the database
- Forgot password generates a unique token sent via SMTP to registered email
- Farmer approval gate — only admin-verified farmers can list products
- Admin portal URL is hidden from all user-facing pages

---

## 📸 Screenshots

> *(Add screenshots here — home page, product listing, cart, messaging, auction page, admin console)*

---

## ⚙️ Installation & Setup

### Prerequisites
- XAMPP (Apache + MySQL)
- Composer
- A PayPal Developer account (for sandbox API keys)
- A Google Cloud account (for Maps Distance Matrix API key)

### Steps

```bash
# 1. Clone the repository
git clone https://github.com/YOUR_USERNAME/FarmConnect.git

# 2. Move project into XAMPP htdocs folder
cp -r FarmConnect /path/to/xampp/htdocs/

# 3. Install PHP dependencies
cd FarmConnect
composer install

# 4. Import the database
# Open phpMyAdmin → Create a new database called 'farmconnect'
# Import the file: database/farmconnect.sql

# 5. Configure environment
cp config/config.example.php config/config.php
# Edit config.php with your DB credentials, PayPal API keys, Google API key, SMTP settings

# 6. Start XAMPP (Apache + MySQL) and visit:
http://localhost/FarmConnect
```

---

## 🗂️ Project Structure

```
FarmConnect/
├── admin/          # Admin portal pages and logic
├── farmer/         # Farmer portal pages and logic
├── consumer/       # Consumer portal pages and logic
├── delivery/       # Delivery dashboard
├── includes/       # Shared config, DB connection, helpers
├── assets/         # CSS, JS, images
├── database/       # SQL schema and seed data
└── README.md
```

---

## 🔮 Future Improvements

- [ ] Mobile app (React Native / Flutter)
- [ ] Third-party delivery integration (DHL/FedEx)
- [ ] Migrate to a more scalable database (PostgreSQL)
- [ ] Real PayPal production environment integration
- [ ] Push notifications for order status updates
- [ ] Product recommendation engine using purchase history

---

## 👩‍💻 Author

**Vassu Duggal**
- 📍 Dublin, Ireland
- 💼 [linkedin.com/in/vassu-duggal](https://linkedin.com/in/vassu-duggal)
- 📧 vassuduggal@gmail.com

---

## 📄 Academic Context

This project was submitted as the **Final Bachelor's Degree Project** at the Faculty of Informatics, Kaunas University of Technology (Lithuania), under the supervision of Dr. Germanas Budnikas. It received a **First Division grade**.

The project addresses a real-world agricultural problem — the lack of direct digital channels between farmers and consumers — through an independently designed and implemented full-stack web platform built over approximately 3 months.
=======
# Farmconnect
Full-stack farmer-to-consumer e-commerce marketplace built with PHP, MySQL, and JavaScript. Features 4 user roles (Admin, Farmer, Consumer, Delivery), real-time messaging, bulk auction system, PayPal payments, Google Maps delivery pricing, and an in-house delivery network. Built as Bachelor's capstone at KTU — First Division.
>>>>>>> 2e27cc2cdde65f4a784dc2421aac95d592aff9db
