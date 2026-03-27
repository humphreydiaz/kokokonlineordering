# KOKOK CHICKEN INASAL - Online Ordering System (POS) with Inventory

![Project Status](https://img.shields.io/badge/status-in%20development-yellow)
![Version](https://img.shields.io/badge/version-1.0.0-blue)

---

## 📋 Table of Contents
- [Project Overview](#project-overview)
- [Design Inspiration](#design-inspiration)
- [Restaurant Information](#restaurant-information)
- [Features](#features)
- [Menu Structure](#menu-structure)
- [User Roles & Permissions](#user-roles--permissions)
- [Technology Stack](#technology-stack)
- [System Architecture](#system-architecture)
- [Installation](#installation)
- [Database Schema](#database-schema)
- [Development Roadmap](#development-roadmap)
- [Screenshots](#screenshots)

---

## 🎯 Project Overview

**Kokok Chicken Inasal Online Ordering System** is a comprehensive Point-of-Sale (POS) and inventory management solution designed specifically for restaurant operations. The system enables customers to browse the menu, place orders online, while providing staff and administrators with powerful tools to manage orders, inventory, and menu items efficiently.

### Key Objectives:
- Streamline online food ordering process
- Efficient POS system for in-store and online orders
- Real-time inventory tracking and management
- Menu management with CRUD operations
- Order processing and tracking
- Sales reporting and analytics

---

## 🎨 Design Inspiration

The design and user interface of this system is based on the **eHopper Online Ordering System** demo.

**Reference Video:** [eHopper Online Ordering Demo](https://www.youtube.com/watch?v=iXtJXQ-3S3w)

### Design Features Implemented:
- Clean, intuitive menu display with product images
- Category-based navigation
- Shopping cart functionality
- Responsive design for mobile and desktop
- Easy-to-use admin dashboard
- Staff order management interface

---

## 🏪 Restaurant Information

**Restaurant Name:** KOKOK CHICKEN INASAL

**Location:** #13 Gen. Emilio Aguinaldo St., Poblacion, Malasiqui, Pangasinan

**Specialty:** Filipino cuisine with a focus on Chicken Inasal and traditional Filipino dishes

---

## ✨ Features

### Customer Features:
- 🍽️ Browse menu by categories
- 🛒 Add items to shopping cart
- 📝 Customize orders (special instructions)
- 💳 Place orders online
- 📱 Mobile-responsive interface
- 🔍 Search menu items
- ⭐ View item details and prices

### Staff Features:
- 📋 View incoming orders
- ✅ Accept/Process orders
- 🚚 Update order status (Preparing, Ready, Completed)
- 👁️ View order history
- 📊 Daily sales summary
- 🔔 Real-time order notifications

### Admin Features:
- ➕ Add new menu items
- ✏️ Edit existing menu items (name, price, description, image)
- 🗑️ Delete menu items
- 📂 Manage categories
- 📦 Inventory management (stock tracking)
- 👥 User management (Staff accounts)
- 📈 Sales reports and analytics
- 💰 Revenue tracking
- 🔒 System settings and configuration

### Inventory Management:
- 📊 Real-time stock levels
- ⚠️ Low stock alerts
- 📥 Stock in/out tracking
- 📝 Inventory reports
- 🔄 Automatic stock deduction on orders

---

## 🍴 Menu Structure

### Category 1: KOKOK MEALS
| Item | Price |
|------|-------|
| CHICKEN | ₱180 |
| PAPAYAN (Sharing) | ₱450 |
| KARE-KARE (Sharing) | ₱520 |
| KALDERETA (Sharing) | ₱480 |
| SINIGANG na BABOY (Sharing) | ₱420 |
| BULALO (Sharing) | ₱550 |
| PORK W/ RICE | ₱150 |
| PORK GRILL W/ RICE | ₱160 |
| PIGAR PIGAR (Sharing) | ₱380 |

### Category 2: SEAFOODS DELIGHT
| Item | Price |
|------|-------|
| BUTTERED SHIRIMP | ₱380 |
| MIXED SEAFOODS | ₱350 |
| SINIGANG NA HIPON | ₱320 |
| NILASING NA HIPON | ₱360 |

### Category 3: SIZZLING (UNLI RICE & DRINKS)
| Item | Price |
|------|-------|
| SIZZLING CHICKEN | ₱220 |
| SIZZLING HUNGARIAN | ₱190 |
| SIZZLING BURGER PATTIES | ₱180 |
| SIZZLING PORKCHOP | ₱210 |
| SIZZLING LECHON KAWALI | ₱250 |
| SIZZLING LIEMPIO | ₱230 |
| SIZZLING CHICKEN INASAL | ₱220 |

### Category 4: SILOG MEALS
| Item | Price |
|------|-------|
| TOPSILOG | ₱120 |
| CHICKENSILOG | ₱130 |
| HAISILOG | ₱110 |
| LONGSILOG | ₱130 |
| PORKSILOG | ₱125 |
| BANGSILOG | ₱115 |
| POTSILOG | ₱100 |
| SIOMSILOG | ₱110 |
| HOTTSILOG | ₱115 |
| CORNSILOG | ₱105 |
| SHANGSILOG | ₱130 |

### Category 5: KOROK'S UNLI
| Item | Price | Includes |
|------|-------|----------|
| KOROK SULIT | ₱299 | UNLI RICE, UNLI DRINKS |
| SIZZLING OINK OINK | ₱320 | UNLI RICE, UNLI DRINKS |
| KOKOK CW3 | ₱350 | UPCS WINGS, UNLI RICE, UNLI DRINKS |
| KOKOK UNLI WINGS | ₱399 | UNLI WINGS, UNLI RICE, UNLI DRINKS (2HRS) |

### A LA CARTE / COMBO MENU

**UNLI RICE:** ₱50

**SIZZ PORK SISIG**
- CW1 (SOLO) — ₱180
- CW2 (W/FRIES) — ₱220
- CW3 (UNLI RICE) — ₱250
- CW4 (UNLI WINGS) — ₱380

**CHICKEN WINGS**
- CW3 (4PCS) — ₱220
- KOKOK INASAL — ₱180
- LIEMPO INASAL — ₱200
- LECHON KAWALI — ₱220

**KS FRIED CHICKEN**
- KS1 (SOLO) — ₱120
- KS2 (UNLI RICE) — ₱180
- KS3 (JUMBO) — ₱220

**KFC FRIED CHICKEN**
- KFC1 (SOLO) — ₱130
- KFC2 (W/FRIES) — ₱170
- KFC3 (2PCS) — ₱250

### CHICKEN WINGS FLAVORS
*(Add ₱20 for extra sauce)*
- BUTTERED CREAMY
- SALTED CHEESY
- GARLIC HONEY
- BUTTERED SWEET
- BBQ TERIYAKI
- HONEY MUSTARD
- SPICY BUTTER
- BUFFALO CHILI CHEESE
- HONEY SPICY
- SPICY BBQ
- SRIRACHA SPICY KOREA
- SWEET & SPICY

---

## 👥 User Roles & Permissions

### 1. Customer (Public)
- Browse menu
- View item details
- Add to cart
- Place orders
- Track order status

### 2. Staff
- View all orders
- Process orders
- Update order status
- View daily sales
- Cannot modify menu or inventory

### 3. Admin (Owner)
- Full system access
- Manage menu items (Add/Edit/Delete)
- Manage categories
- Manage inventory
- View reports and analytics
- Manage users (staff accounts)
- System configuration

---

## 🛠️ Technology Stack

### Frontend:
- **HTML5** - Structure
- **CSS3** - Styling
- **JavaScript** - Interactivity
- **Bootstrap 5** - Responsive framework
- **jQuery** - DOM manipulation
- **AJAX** - Asynchronous requests

### Backend:
- **PHP 8.x** - Server-side logic
- **MySQL** - Database
- **Apache** - Web server (via Laragon)

### Development Environment:
- **Laragon** - Local development environment
- **VS Code** - Code editor
- **Git** - Version control

### Additional Libraries/Tools:
- **DataTables** - Table management
- **Chart.js** - Data visualization
- **SweetAlert2** - Beautiful alerts
- **Font Awesome** - Icons
- **Select2** - Enhanced dropdowns

---

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────┐
│                    CUSTOMER INTERFACE                    │
│  (Menu Display, Cart, Order Placement)                  │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│                    API LAYER (PHP)                       │
│  - Order Processing                                      │
│  - Menu Management                                       │
│  - Inventory Control                                     │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│                    DATABASE (MySQL)                      │
│  - Users, Orders, Menu Items, Inventory, Categories     │
└─────────────────────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│                  STAFF/ADMIN INTERFACE                   │
│  - Order Management                                      │
│  - Menu Management                                       │
│  - Reports & Analytics                                   │
└─────────────────────────────────────────────────────────┘
```

---

## 📦 Installation

### Prerequisites:
- Laragon installed (includes Apache, PHP, MySQL)
- Web browser (Chrome, Firefox, Edge)
- Text editor (VS Code recommended)

### Setup Steps:

1. **Clone or create the project:**
   ```bash
   cd c:\laragon\www
   mkdir kokokonlineordering
   cd kokokonlineordering
   ```

2. **Database Setup:**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create new database: `kokok_ordering_db`
   - Import the SQL file: `database/kokok_ordering_db.sql`

3. **Configure Database Connection:**
   - Edit `config/database.php`
   - Update credentials if needed:
     ```php
     $host = 'localhost';
     $dbname = 'kokok_ordering_db';
     $username = 'root';
     $password = '';
     ```

4. **Start Laragon:**
   - Start All services
   - Access: http://localhost/kokokonlineordering

5. **Default Admin Login:**
   - URL: http://localhost/kokokonlineordering/admin
   - Username: `admin`
   - Password: `admin123`

---

## 🗄️ Database Schema

### Tables Structure:

#### 1. `users`
```sql
- id (INT, PK, AUTO_INCREMENT)
- username (VARCHAR)
- password (VARCHAR, hashed)
- full_name (VARCHAR)
- role (ENUM: 'admin', 'staff')
- email (VARCHAR)
- phone (VARCHAR)
- status (ENUM: 'active', 'inactive')
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

#### 2. `categories`
```sql
- id (INT, PK, AUTO_INCREMENT)
- name (VARCHAR)
- description (TEXT)
- display_order (INT)
- status (ENUM: 'active', 'inactive')
- created_at (TIMESTAMP)
```

#### 3. `menu_items`
```sql
- id (INT, PK, AUTO_INCREMENT)
- category_id (INT, FK)
- name (VARCHAR)
- description (TEXT)
- price (DECIMAL)
- image (VARCHAR)
- is_available (BOOLEAN)
- stock_quantity (INT)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

#### 4. `orders`
```sql
- id (INT, PK, AUTO_INCREMENT)
- order_number (VARCHAR, UNIQUE)
- customer_name (VARCHAR)
- customer_phone (VARCHAR)
- customer_address (TEXT)
- total_amount (DECIMAL)
- status (ENUM: 'pending', 'processing', 'ready', 'completed', 'cancelled')
- payment_method (VARCHAR)
- special_instructions (TEXT)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

#### 5. `order_items`
```sql
- id (INT, PK, AUTO_INCREMENT)
- order_id (INT, FK)
- menu_item_id (INT, FK)
- item_name (VARCHAR)
- quantity (INT)
- price (DECIMAL)
- subtotal (DECIMAL)
- special_notes (TEXT)
```

#### 6. `inventory`
```sql
- id (INT, PK, AUTO_INCREMENT)
- menu_item_id (INT, FK)
- quantity (INT)
- unit (VARCHAR)
- min_stock_level (INT)
- last_updated (TIMESTAMP)
- updated_by (INT, FK to users)
```

#### 7. `inventory_logs`
```sql
- id (INT, PK, AUTO_INCREMENT)
- menu_item_id (INT, FK)
- transaction_type (ENUM: 'stock_in', 'stock_out', 'adjustment')
- quantity (INT)
- notes (TEXT)
- created_by (INT, FK to users)
- created_at (TIMESTAMP)
```

---

## 🚀 Development Roadmap

### Phase 1: Foundation ✅ (Current)
- [x] Project structure planning
- [x] README documentation
- [ ] Database design and creation
- [ ] Basic file structure setup

### Phase 2: Backend Development
- [ ] Database connection setup
- [ ] User authentication system
- [ ] Session management
- [ ] API endpoints for CRUD operations
- [ ] Order processing logic
- [ ] Inventory management logic

### Phase 3: Customer Interface
- [ ] Home page / Menu display
- [ ] Category filtering
- [ ] Product detail view
- [ ] Shopping cart functionality
- [ ] Checkout process
- [ ] Order confirmation page
- [ ] Responsive design implementation

### Phase 4: Staff Interface
- [ ] Staff login page
- [ ] Order dashboard
- [ ] Order processing interface
- [ ] Order status updates
- [ ] Daily sales view
- [ ] Order history

### Phase 5: Admin Interface
- [ ] Admin dashboard
- [ ] Menu management (Add/Edit/Delete)
- [ ] Category management
- [ ] Inventory management
- [ ] Stock tracking
- [ ] User management
- [ ] Sales reports
- [ ] Analytics dashboard

### Phase 6: Advanced Features
- [ ] Real-time notifications
- [ ] Email notifications
- [ ] SMS integration (optional)
- [ ] Print receipt functionality
- [ ] Export reports (PDF, Excel)
- [ ] Advanced search and filters
- [ ] Order history for customers

### Phase 7: Testing & Deployment
- [ ] Unit testing
- [ ] Integration testing
- [ ] User acceptance testing
- [ ] Bug fixes
- [ ] Performance optimization
- [ ] Security hardening
- [ ] Deployment to production

---

## 📸 Screenshots

### Customer Interface

#### 1. Main Menu Display (eHopper-style Design)
**Layout Components:**
- **Top Navigation Bar**
  - Restaurant logo/name on the left ("Restaurant Demo")
  - Welcome message
  - Shopping cart icon with item counter and total amount
  - Cart display: "Cart / $0.00" with badge showing "0" items

- **Left Sidebar - Menu Categories**
  - Red "Menu Categories" button
  - Vertical list of food categories
  - Active category highlighting
  - Smooth category navigation

- **Center Area - Product Grid**
  - Grid layout displaying menu items (3-4 columns)
  - Each product card shows:
    - High-quality product image
    - Item name
    - Category label (e.g., "Desserts")
    - Price prominently displayed
  - Hover effects on product cards
  - Click to view details/add to cart

- **Right Sidebar - Shopping Cart**
  - Fixed position cart summary
  - "Shopping Cart" heading
  - "No products in the cart" message when empty
  - Cart items list (when items added)
  - Subtotal, tax, and total calculations
  - Checkout button

#### 2. Add to Cart Modal (Product Detail View)
**Modal Interface - Key Features:**

**Visual Design:**
- Clean, centered modal overlay with white background
- Semi-transparent dark backdrop
- Close button (X) in top-right corner
- Responsive modal sizing

**Product Display (Left Side):**
- Large, high-quality product image (e.g., Cherry Pie slice)
- Product photo with professional presentation
- Image dimensions: ~400px x 400px
- Clear, appetizing food photography

**Product Details (Right Side):**
- **Product Name**: Large, bold heading (e.g., "Cherry Pie")
- **Price Display**: Prominent pricing (e.g., "$6.25")
  - Large, clear font
  - Currency symbol included
  
**Quantity Selector:**
- Horizontal quantity control
- **Minus button (-)**: Decrease quantity (gray background)
- **Quantity input field**: Current quantity (center-aligned, editable)
- **Plus button (+)**: Increase quantity (yellow/gold background with hover effect)
- Min quantity: 1
- Buttons with rounded corners

**Add to Cart Button:**
- Prominent red button
- White text: "Add to cart"
- Full width or aligned to right
- Hover effect (darker shade)
- Smooth transition animation
- Disabled state when quantity is 0

**Modal Functionality:**
- Opens when customer clicks on menu item
- Displays item details and allows quantity selection
- Quantity can be adjusted using +/- buttons or direct input
- Add to cart updates cart counter in header
- Modal closes after successful add or when X is clicked
- Prevents background scrolling when modal is open
- Smooth fade-in/fade-out animation

**User Experience Flow:**
1. Customer browses menu grid
2. Clicks on desired item (e.g., Cherry Pie)
3. Modal appears with product details
4. Customer adjusts quantity using +/- buttons
5. Clicks "Add to cart" button
6. Cart counter updates (e.g., 0 → 1)
7. Cart total updates with item price
8. Modal closes automatically
9. Success notification appears (optional)
10. Customer can continue shopping or proceed to checkout

**Technical Implementation Notes:**
- Modal uses overlay/backdrop pattern
- Click outside modal to close (optional)
- ESC key to close modal
- Focus trap within modal for accessibility
- Prevent body scroll when modal is open
- AJAX call to add item to cart (session-based)
- Real-time cart update without page reload

---

#### 3. Category Sidebar Menu (Mobile Slide-out)
**Sidebar Interface - Key Features:**

**Visual Design:**
- Slide-out panel from left side
- White background with clean layout
- Semi-transparent overlay/backdrop on right
- Close button (X) in top-right corner of sidebar
- Header: "Product categories"

**Category List:**
- Vertical list of categories
- Search/filter box at top (optional)
- Clear (×) button to reset filter
- Active category highlighted with blue background
- Inactive categories with white background
- Hover effects on category items
- Smooth scrolling for long lists

**Example Categories:**
- Desserts (shown as active with blue highlight)
- Coffee
- Liquor
- Pizza
- Sandwiches
- *(Additional categories as configured)*

**Functionality:**
- Opens when "Menu Categories" button clicked
- Click category to filter menu items
- Active category stays highlighted
- Click X or outside to close sidebar
- Smooth slide-in/slide-out animation
- Mobile-friendly touch gestures
- Categories loaded from database dynamically

**Technical Implementation:**
- CSS transform for slide animation
- JavaScript event handlers for open/close
- Active state management
- Responsive design for different screen sizes
- Touch-friendly tap targets (min 44px)

---

#### 4. Shopping Cart (Right Sidebar)
**Cart Display - Key Features:**

**Visual Design:**
- Fixed position on right side
- White background
- "Shopping Cart" heading
- Scrollable cart items area
- Sticky checkout button at bottom

**Cart Items Display:**
Each item shows:
- **Product thumbnail image** (left)
- **Product name** (clickable, red text)
- **Quantity and price**: "2 × $6.25"
- **Remove button (×)**: Delete item from cart
- **Item subtotal**: Calculated automatically

**Example Cart Item:**
```
[Image] Cherry Pie                    [×]
        2 × $6.25
```

**Cart Summary:**
- **Subtotal**: Sum of all items (e.g., "$12.50")
- **Checkout Button**: 
  - Dark gray/black background
  - White text: "Checkout"
  - Full width button
  - Hover effect
  - Disabled when cart is empty

**Empty Cart State:**
- Message: "No products in the cart"
- Cart icon (optional)
- Encourage browsing message

**Cart Functionality:**
- Real-time updates when items added/removed
- Quantity changes update subtotal instantly
- Remove item with × button
- Click item name to view details
- Persistent cart using PHP sessions
- Cart count badge updates in header
- Smooth animations for add/remove

---

#### 5. Cart Page (Full Cart View)
**Detailed Cart Interface:**

**Page Header:**
- Restaurant logo/name (top left)
- "Welcome" message
- Cart total in header: "Cart / $44.75"
- Shopping cart icon with item count badge

**Success Messages:**
- Green checkmark icon
- "Cart updated." notification
- Auto-dismiss after 3 seconds
- Appears after quantity changes

**Cart Table Layout:**

**Table Headers:**
- Product (with image and details)
- Price
- Quantity
- Subtotal

**Cart Items:**
Each row displays:
- **Remove button (×)**: Red, left side
- **Product image**: Thumbnail (80-100px)
- **Product name**: Bold, red text (e.g., "Cherry Pie")
- **Product options**: 
  - Pizza Size: Large [+$2.00]
  - Exceptions: Onion [+$0.00]
  - Add-Ons: Extra Bacon [+$1.00], Extra Onion [+$0.50]
- **Unit price**: (e.g., "$6.25" or "$13.00")
- **Quantity controls**:
  - Minus button (-) in light gray
  - Quantity input field (editable)
  - Plus button (+) in light gray
- **Item subtotal**: Right-aligned (e.g., "$18.75", "$26.00)

**Example:**
```
[×]  [Image]  Cherry Pie                    $6.25    [-] 3 [+]    $18.75

[×]  [Image]  BBQ Pizza                     $13.00   [-] 2 [+]    $26.00
              Pizza Size: Large [+$2.00]
              Exceptions: Onion [+$0.00]
              Add-Ons: Extra Bacon [+$1.00],
                       Extra Onion [+$0.50]
```

**Update Cart Button:**
- Red button, right-aligned
- Text: "Update cart"
- Saves quantity changes
- Shows success message after update

---

#### 6. Checkout Page (Billing Details & Order Summary)
**Two-Column Layout:**

**Left Column - Billing Details:**

**Form Sections:**

1. **Billing Details Form:**
   - **First name** * (required)
     - Input: "Demo"
   - **Last name** * (required)
     - Input: "Customer"
   - **Email address** * (required)
     - Input: "customer@gmail.com"
   - **Phone** * (required)
     - Input: "2126518915"
   - All fields with white background
   - Red asterisk for required fields
   - Input validation on submit

2. **Additional Information:**
   - **Order notes** (optional)
   - Large textarea
   - Placeholder: "Notes about your order, e.g. special notes for delivery"
   - Light background

**Right Column - Order Summary:**

**"Your order" Panel:**
- White background box with border
- Fixed position while scrolling

**Order Details:**
- **Product** header with **Subtotal**
- List of items with quantities:
  - "Cherry Pie × 3" — $18.75
  - "BBQ Pizza × 2" — $26.00
    - Pizza Size: Large [+$2.00]
    - Exceptions: Onion [+$0.00]
    - Add-Ons: Extra Bacon [+$1.00], Extra Onion [+$0.50]

**Totals:**
- **Subtotal**: $44.75
- **Total**: $44.75 (bold, larger font)

**Place Order Button:**
- Large red button
- White text: "Place order"
- Full width of order summary box
- Hover effect (darker red)
- Validates form before submission
- Disabled until all required fields filled

**Form Validation:**
- Required fields marked with *
- Email format validation
- Phone number validation
- Inline error messages
- Form highlights invalid fields in red
- Submit button disabled until valid

---

#### 7. Order Confirmation Page
**Thank You Page Layout:**

**Header:**
- Restaurant logo: "Restaurant Demo" (red script font)
- "Welcome" text
- Cart reset to: "Cart / $0.00" with "0" badge

**Success Message:**
- Large heading: "Thank you. Your order has been received."
- Confirmation tone and professional layout

**Order Summary Bar:**
Three-column layout with key info:
- **ORDER NUMBER**: 3154
- **DATE**: February 25, 2021
- **TOTAL**: $44.75

**Order Details Section:**

**Header:** "Order details"

**Two-Column Table:**
- Left: **Product** column
- Right: **Total** column

**Order Items Listed:**
1. **Cherry Pie × 3**
   - Subtotal: $18.75

2. **BBQ Pizza × 2**
   - Pizza Size: Large($2.00)
   - Exceptions: Onion($0.00)
   - Add-Ons: Extra Bacon($1.00), Extra Onion($0.50)
   - Subtotal: $26.00

**Order Totals:**
- **Subtotal**: $44.75
- **Total**: $44.75 (bold)

**Footer:**
- Dark gray background
- White text
- Centered copyright notice
- "Copyright © 2021 | Restaurant Demo"
- eHopper branding (optional, right corner)

**Post-Order Actions:**
- Print receipt option (optional)
- Return to menu link (optional)
- Track order status (optional)
- Email confirmation sent automatically

**Order Flow Summary:**
1. Browse menu → Add items to cart
2. Review cart → Update quantities
3. Proceed to checkout
4. Fill billing details
5. Review order summary
6. Place order
7. **Order confirmation page** ← Current
8. Email confirmation sent
9. Order visible to staff for processing

---

### Future Screenshots:
- Staff order management interface
- Admin dashboard
- Menu item management (Add/Edit/Delete)
- Inventory tracking interface
- Reports and analytics
- Admin user management

---

## 📸 Staff/Admin Interface Screenshots

### Staff/Admin Interface (POS & Order Management)

#### 1. Point of Sale (POS) Interface
**Main POS Screen Layout:**

**Top Navigation Bar (Blue):**
- **Hamburger Menu** (☰): Opens main navigation
- **Quick Sale** dropdown: Select order type
- **Customer Selector**: "Demo Customer" dropdown
- **Trash Icon**: Clear current order
- **Search Bar**: "Search by item: name, serial #, UPC"

**Category Tabs (Horizontal):**
- Desserts (Active - Blue highlight with checkmark)
- Soft Drinks (Gray)
- Coffee (Gray)
- Liquor (Gray)
- Pizza (Light gray)
- Sandwiches (Light gray)

**Product Grid (Center/Right):**
- 4-column responsive grid layout
- Product cards with:
  - High-quality product image
  - Product name below image
  - Price in top-right corner (e.g., $7.50, $6.25, $6.50)
- Products shown: Cheesecake, Cherry Pie, Chocolate Cake, Ice Cream, Lemon Cake, Macarons, Meringue, Panna Cotta, Raspberries Cupcake, Strawberry Cake, Tiramisu

**Order Summary Panel (Left Side):**

**Current Order Items:**
- **Cherry Pie**: 3 × | $18.75 | [×] remove button
  - Shows: $6.25 unit price with edit icon
- **BBQ Pizza**: 2 × | $26.00 | [×] remove button
  - Customizations shown:
    - "Large, Extra Onion, Extra Bacon, NO Onion"
  - Shows: $13.00 base price with edit icon

**Order Totals:**
- Light blue background section
- **Subtotal**: $44.75
- **Discount**: $0.00
- **Total**: $44.75 (Bold, large font)

**Payment Buttons (Bottom):**
- **All Payments** (Green button, left half)
- **Cash** (Green button, right half)

**Bottom Action Bar:**
- Tables | Save | Notes | Terminal | Discount | Drawer | More (⋮)

---

#### 2. POS Interface (Empty State)
**When No Items in Cart:**

**Left Panel Message:**
- Large gray text: "Order is empty"
- Subtitle: "Add items from catalog"
- Clean, centered layout

**Order Totals (Empty State):**
- **Subtotal**: $0.00
- **Discount**: $0.00
- **Total**: $0.00

**Same Payment Options Available:**
- All Payments and Cash buttons remain active
- Bottom action bar with all options visible

---

#### 3. Orders List View (Order Management)
**Page Header:**
- Blue background bar
- **Back button** (← Back)
- **Title**: "Orders"
- **Search Bar**: "Search for order, serial #, phone" with magnifying glass icon
- **Refresh button** (🔄 Refresh) on right

**Filter Bar:**
Multiple dropdown filters:
- **Stores**: Digital Menu (dropdown)
- **Register**: All (dropdown)
- **Employee**: All (dropdown)
- **Order Source**: All (dropdown)
- **Type**: All (dropdown)
- **Status**: All (dropdown)
- **Fulfillment**: All (dropdown)

**Orders Table:**

**Column Headers:**
- Date
- Status
- Order ID
- Order Name
- Type
- Fulfillment
- Register
- Customer
- Total Sales
- Action

**Order Rows (Sample Data):**

**Row 1 - Recent Order (2/25/2021 6:14:06 PM):**
- Status: **OPEN** (yellow tag) | eCommerce eCommerce
- Order ID: 020560410310
- Type: Quick Sale, Online, Id: 3154
- Fulfillment: New
- Register: 2 Digital
- Customer: Demo Cust...
- Total Sales: $44.75
- Actions: 🛒 (cart icon) | → (arrow, view details)

**Additional Orders Shown:**
- 10/26/2020 5:08:14 PM | OPEN | 023000405000 | $2.90
- 10/26/2020 4:01:09 PM | OPEN | 023000392879 | $31.00
- 10/26/2020 3:56:14 PM | PAID | 023000384329 | $10.00
- 10/23/2020 3:25:08 PM | OPEN | 022970377142 | $14.45
- 10/23/2020 2:52:26 PM | OPEN | 022970365230 | $20.00
- 10/23/2020 2:51:17 PM | OPEN | 022970357216 | $5.00

**"Show More" Button:**
- Bottom of list with ▼ icon
- Loads additional orders

**Status Indicators:**
- **OPEN**: Yellow/gold background
- **PAID**: Green background

---

#### 4. Order Details Page
**Page Header:**
- Blue background
- **Back button** (← Back)
- **Title**: "Order Details - Register #2 - Status: Open"

**Left Sidebar - Order Information:**

**Store:**
- Digital Menu

**Order ID:**
- 020560410310

**Customer Information:**
- **Customer**: Demo Customer
- **Customer Phone #**: (212) 651-8915
- **Customer Email**: customer@gmail.com

**Employee:**
- eCommerce eCommerce

**Order Date:**
- 02/25/2021 18:14:06

**Order Source:**
- Online

**eCommerce Id:**
- 3154

**Type:**
- Quick Sale

**Status:**
- Open (with checkmark ✓)

**Tender Type:**
- -

**Fulfillment:**
- New

**Right Panel - Order Details Table:**

**Table Headers:**
- Description
- Transaction Type
- Approved by
- Quantity
- Item Price
- Discount
- Total Sales

**Order Items:**

**Item 1:**
- Description: Cherry Pie
- Transaction Type: Sale
- Quantity: 3
- Item Price: $6.25
- Total Sales: $18.75

**Item 2:**
- Description: BBQ Pizza
- Details: Large, Extra Bacon, Extra Onion, NO Onion
- Transaction Type: Sale
- Quantity: 2
- Item Price: $13.00
- Total Sales: $26.00

**Bottom Action Buttons:**
- **Print Bill** (Blue button, prominent)
- **Email Bill** (Gray button)
- **Open** (Gray button)
- **Cancel** (Red outline button)

**Key Features:**
- Complete order audit trail
- Customer contact information visible
- Itemized breakdown with customizations
- Multiple fulfillment actions available
- Print/Email receipt functionality

---

### Staff/Admin Order Management Workflow

**Order Processing Flow:**
1. **New Order Received** → Shows in Orders list with "OPEN" status
2. **Staff Views Orders** → Clicks on order to see details
3. **Review Order Details** → Verify items, customer info, customizations
4. **Process Order**:
   - Print bill for kitchen
   - Update status (Open → Processing → Ready)
   - Email confirmation to customer
5. **Complete Order** → Mark as PAID/Completed
6. **Order History** → Available for review and reports

**POS Workflow (Walk-in/Phone Orders):**
1. **Select Order Type** → Quick Sale or Walk-In
2. **Add Customer** (optional) → Demo Customer or new customer
3. **Browse Categories** → Click category tabs
4. **Add Items** → Click products to add to cart
5. **Customize Items** → Edit toppings, sizes, add-ons
6. **Review Order** → Check totals in left panel
7. **Apply Discounts** (optional) → Use discount button
8. **Process Payment** → Select payment method (Cash/Card/All Payments)
9. **Complete Transaction** → Order saved and visible in Orders list

**Key POS Features:**
- Quick item search by name/UPC
- Category-based navigation
- Real-time order total calculation
- Multiple payment methods
- Order customization support
- Save incomplete orders
- Access to tables, notes, drawer
- Discount management

---

### Future Admin Screenshots:
- Admin dashboard with sales analytics
- Menu item management (Add/Edit/Delete)
- Inventory tracking interface
- User management (Staff accounts)
- Reports and analytics
- System settings

---

## 📁 Project Structure

```
kokokonlineordering/
│
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── admin.css
│   ├── js/
│   │   ├── main.js
│   │   ├── cart.js
│   │   └── admin.js
│   └── images/
│       ├── menu/
│       └── logo/
│
├── config/
│   └── database.php
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── functions.php
│
├── admin/
│   ├── index.php
│   ├── login.php
│   ├── dashboard.php
│   ├── menu-management.php
│   ├── inventory.php
│   └── reports.php
│
├── staff/
│   ├── index.php
│   ├── login.php
│   └── orders.php
│
├── api/
│   ├── get-menu.php
│   ├── add-to-cart.php
│   ├── place-order.php
│   └── update-order.php
│
├── database/
│   └── kokok_ordering_db.sql
│
├── index.php
├── menu.php
├── cart.php
└── README.md
```

---

## 🔐 Security Features

- Password hashing (PHP `password_hash()`)
- SQL injection prevention (Prepared statements)
- XSS protection
- CSRF token validation
- Session security
- Role-based access control (RBAC)
- Input validation and sanitization

---

## 📝 Notes

- All prices are in Philippine Peso (₱)
- System supports real-time order tracking
- Inventory is automatically updated when orders are placed
- Admin can temporarily disable menu items when out of stock
- Time-based offers can be configured (e.g., 2-hour limit for unlimited wings)

---

## 🤝 Contributing

This is a proprietary project for Kokok Chicken Inasal. Contributions are managed internally.

---

## 📞 Support

For technical support or inquiries:
- Restaurant: Kokok Chicken Inasal
- Location: #13 Gen. Emilio Aguinaldo St., Poblacion, Malasiqui, Pangasinan

---

## 📄 License

© 2026 Kokok Chicken Inasal. All rights reserved.

---

**Last Updated:** February 1, 2026
**Version:** 1.0.0
**Status:** In Development
