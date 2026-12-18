# TASHA Kitchen

Kitchen appliances ki e-commerce website — HTML, CSS, Bootstrap aur JavaScript se bani hui.
Banane wala: Ghazanfar Mehmood, Karachi.

## Pages
- `index.html` / `home.html` — Home
- `shop.html`, `categories.html` — Shop aur categories
- `card*.html` — Har product ki detail page (Back button, Add to Cart, Buy Now)
- `cart.html` — Cart aur order form
- `about.html`, `contact.html`, `feedbackform.html`, `form.html` (Login/Register)

## Backend Database (PHP + MySQL)
- `database/tasha_kitchen.sql` — Database ki file. phpMyAdmin me `tasha_kitchen`
  naam ki database bana kar ye file Import karo. Is me 5 tables hain:
  products (150 asal products ke saath), users, orders, order_items, messages.
- `backend/config.php` — Database connection. Hosting par apni details yahan likho.
- `backend/api/products.php` — Products database se laata hai.
- `backend/api/order.php` — Order database me save karta hai.
- `backend/api/register.php` / `login.php` — User register aur login.
- `backend/api/message.php` — Contact/feedback message save karta hai.

Note: Vercel par sirf frontend chalta hai, PHP/MySQL nahi chalta.
Backend live karne ke liye PHP hosting (masalan ProFreeHost / InfinityFree) par
yehi files upload karke SQL import karna hoga. Tab tak order WhatsApp par aata hai.
