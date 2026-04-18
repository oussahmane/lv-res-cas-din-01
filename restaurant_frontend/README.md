# GustoDelight - Casual Dining Restaurant Frontend

A professional, beginner-friendly Vue.js 3 frontend for a casual dining restaurant. This project connects to a Laravel RESTful API to provide a seamless dining experience.

## Features
- **Modern UI/UX**: Built with Tailwind CSS and Inter font for a premium feel.
- **Dynamic Categories & Products**: Fetch directly from backend API.
- **Product Details**: View high-quality images and descriptions.
- **Interactive Shopping Cart**: Powered by Pinia for fast, reactive state management.
- **Guest Checkout**: Simple, validated form for placing orders (includes Algerian phone format support).

## Prerequisites
- Node.js (v18 or higher)
- npm (v9 or higher)
- A running Laravel Backend API (at `http://localhost:8000/api` by default)

## Getting Started

1. **Clone & Install Dependencies**:
   ```bash
   npm install
   ```

2. **Environment Setup**:
   Copy `.env.example` to `.env` and adjust the API base URL if needed:
   ```bash
   cp .env.example .env
   ```

3. **Run Development Server**:
   ```bash
   npm run dev
   ```
   Open [http://localhost:5173](http://localhost:5173) in your browser.

## Project Structure
- `src/api`: Axios instance and API service definitions.
- `src/views`: Main page components (Home, Category, Product, Cart, Checkout).
- `src/components`: Reusable UI elements, product cards, and layout (Navbar, Footer).
- `src/stores`: Pinia state management for the shopping cart.
- `src/router`: Navigation and route definitions.

## Styling
This project uses **Tailwind CSS** for styling. You can customize the theme in `tailwind.config.js`.

---
*Built for learning and scalability.*
