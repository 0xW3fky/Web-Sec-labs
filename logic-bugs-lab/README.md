# Logic Bugs Lab

A small e-commerce app (cart + checkout) built with intentional business logic vulnerabilities. Built for practicing logic bug identification and exploitation

## Stack
- PHP 8.2
- SQLite
- Docker

## Vulnerabilities

**1. Price/Quantity Manipulation** (`add_to_cart.php`)
The server trusts the `price` value sent by the client instead of fetching it from the database Quantity is also not validated as a positive integer

**2. Coupon Stacking** (`apply_coupon.php`, `cart.php`)
Applying the same coupon code multiple times stacks the discount with no upper cap The total can go negative

**3. Workflow Step-Skipping** (`confirm.php`)
The order confirmation endpoint doesn't verify that the order status is `paid` before marking it `completed`. Visiting the confirm page directly skips payment entirely

## Run it

```bash
docker compose up --build
```

Then open `http://localhost:8081`

## Notes
This app has no authentication  sessions are used as a stand-in for user identity Not intended for production use in any form built purely as a learning lab