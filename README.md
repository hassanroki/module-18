# Product Management System (LocalStorage CRUD)

A client-side Product Management web application built with **Laravel 12** and JavaScript. This application allows users to perform complete CRUD (Create, Read, Update, Delete) operations for product data, storing images and product details directly in the browser's `localStorage` as Base64 strings.

---

## 📖 Overview & Workflow Guidelines

### How LocalStorage CRUD Works
1. **No Backend Database Required:** All product records (ID, Name, Description, Price, Stock, Image) are persisted locally in your web browser using JavaScript's `localStorage` API.
2. **Image Encoding:** When a user uploads a product image, the browser reads the file via `FileReader` and encodes it into a `Base64` string format before saving.
3. **Data Persistence:** Stored data remains available across page refreshes. However, clearing your browser's site data/cache or switching browsers will reset the stored product list.

### Sample Input Guidelines (Testing Data)
When creating or testing products, you can use the following structure:
- **Product ID:** `PRD-1001`
- **Name:** `Wireless Bluetooth Headphones`
- **Description:** `High-quality over-ear wireless headphones with active noise cancellation and 30-hour battery life.`
- **Price:** `2999`
- **Stock:** `50`
- **Image:** Select any small image file (`.png`, `.jpg`, `.jpeg`).

---

## 🛠️ System Requirements

Ensure your environment meets the following dependencies (from `composer.json`):

- **PHP:** `^8.2` or higher
- **Composer:** `^2.0`
- **Node.js:** `^18.0` or higher & **npm**
- **Laravel Framework:** `^12.0`

---

## 📥 Installation & Setup Guide

Follow these step-by-step instructions to clone, set up, and run the project locally:

### 1. Clone the Repository
```bash
git clone [https://github.com/hassanroki/localstorage-crud.git](https://github.com/hassanroki/localstorage-crud.git)
cd localstorage-crud
