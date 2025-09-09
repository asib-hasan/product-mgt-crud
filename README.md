
A Laravel-based application for managing products and categories with support for multiple categories per product, image uploads, and proper validation. This project follows **SOLID principles** and ensures safe database operations using **transactions**.

---

## Features

- **Category Management**
    - Create, update, delete categories
    - Unique slug generation
    - Prevent deletion if a category is assigned to products

- **Product Management**
    - Create, update, delete products
    - Assign multiple categories per product
    - Upload product images
    - Validate product data (title, SKU, price, description)

- **Database Safety**
    - Transactions for create/update operations
    - Error handling with try-catch

- **User-friendly Form**
    - Tailwind CSS for clean input forms
    - Validation error messages
    - Multi-select categories

---

## Requirements

- PHP >= 8.1
- MySQL / SQLite
- Node.js >= 20 (for Vite and frontend assets)
- Composer
- Optional: npm or yarn for frontend
