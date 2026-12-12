# AU Electronics System Architecture & Developer Guide

## System Guidelines
- Single-vendor B2C e-commerce platform for AU Electronics (Kigali, Rwanda).
- Dual running mode:
  1. Standard Apache web application in XAMPP (`http://localhost/au-electronics-showroom/`).
  2. Vite React frontend with live HMR (`npm run dev`).
- Local PHP & MySQL backend endpoints in `api/`:
  - `api/db.php`: Database connection with resilient SQLite/JSON fallback.
  - `api/products.php`: Product catalog endpoints (GET, POST, PUT, DELETE).
  - `api/orders.php`: Order placement, tracking, and status transitions.
  - `api/setup_db.php`: Schema generator & seeder.
