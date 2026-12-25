# PHP / Laravel Skills Test — Product Inventory System

A production-ready, zero-configuration web application built with **PHP**, **Twitter Bootstrap 5.3**, and pure **Ajax**, storing and synchronizing submitted data in both valid **JSON** and **XML** formats.

---

## 1. Features & Requirements Fulfilled

* **Interactive Form**: Text input fields for:
  1. *Product name*
  2. *Quantity in stock*
  3. *Price per item*
* **Dual JSON & XML Persistence**:
  - Automatically saves valid JSON into `storage/products.json`.
  - Simultaneously saves formatted, valid XML into `storage/products.xml`.
  - Auto-initializes storage files upon first launch if they do not exist.
* **Exact Data Column Ordering**:
  Underneath the form, all submitted rows are displayed ordered by **datetime submitted** with the exact required columns:
  1. **Product name**
  2. **Quantity in stock**
  3. **Price per item**
  4. **Datetime submitted**
  5. **Total value number** (calculated dynamically as `Quantity in stock * Price per item`)
  6. **Actions** (Edit / Delete)
* **Sum Total Row**:
  The last row of the table displays the grand **Sum Total of all Total Value numbers**.
* **Extra Credit — Real-Time Editing**:
  Includes an interactive edit feature to update any existing product line item via Ajax with immediate recalculation of both row values and the footer sum total.
* **Pure Ajax Workflow**:
  Forms submit, validate, and update the table in real-time with smooth loading states and no full page reload.
* **Zero-Configuration Execution**:
  Works out of the box upon extraction on any PHP web server (Apache, Nginx, or built-in PHP server) without database setup or migration blockers.

---

## 2. Directory Structure

```text
product-inventory/
├── index.php                      # Application UI and table view (Twitter Bootstrap 5.3)
├── api.php                        # Ajax router routing to controller actions
├── app/
│   ├── Controllers/
│   │   └── ProductController.php  # Handles index, store, update, destroy API endpoints
│   └── Models/
│       └── ProductRepository.php  # JSON and XML dual persistence engine
├── storage/
│   ├── products.json              # Valid JSON file storage
│   └── products.xml               # Valid XML file storage
├── assets/
│   ├── css/
│   │   └── styles.css             # Styling enhancements
│   └── js/
│       └── app.js                 # Pure Ajax fetch handlers & DOM updates
└── README.md                      # Documentation & instructions
```

---

## 3. How to Run

### Method 1: Using Built-in PHP Server (Recommended for instant testing)
Run the following command in the project directory:
```bash
php -S 127.0.0.1:8000
```
Open your browser and navigate to:
**[http://127.0.0.1:8000](http://127.0.0.1:8000)**

### Method 2: Using Apache / XAMPP
Extract the files into your web server document root (e.g. `c:/xampp/htdocs/product-inventory`) and visit:
`http://localhost/product-inventory/`

---

## 4. XML & JSON Storage Format

### JSON Format (`storage/products.json`):
```json
[
  {
    "id": "prod_687ec10f08a947.12345678",
    "product_name": "Mechanical Gaming Keyboard",
    "quantity": 10,
    "price": 89.99,
    "datetime_submitted": "2026-09-20 22:30:00",
    "total_value": 899.90
  }
]
```

### XML Format (`storage/products.xml`):
```xml
<?xml version="1.0" encoding="UTF-8"?>
<products>
  <product id="prod_687ec10f08a947.12345678">
    <product_name>Mechanical Gaming Keyboard</product_name>
    <quantity>10</quantity>
    <price>89.99</price>
    <datetime_submitted>2026-09-20 22:30:00</datetime_submitted>
    <total_value>899.90</total_value>
  </product>
</products>
```
