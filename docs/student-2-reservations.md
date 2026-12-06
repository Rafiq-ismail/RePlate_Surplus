# Student 2: Reservations

## Listing integration contract

This module intentionally does not create or alter the `food_listings` table. Until Student 3's migration is available, the reservation code assumes `FoodListing` maps to a table with:

- `id`
- `name`
- `price` (the pre-discount unit price)
- `discount_percentage` (from 0 to 100)
- `quantity_available` (integer stock)
- `pickup_deadline` (date and time)

If Student 3's PBL schema uses different names or stores the discounted unit price directly, align the reservation request, action, `FoodListing` casts, and test fixture before integration. Ensure the food-listing migration runs before `2026_11_10_203000_create_reservations_table.php`; do not run migrations until both are present.

## Behavior

- Reservations snapshot the discounted unit price and total so later listing price changes do not alter reservation history.
- Creation rejects invalid quantities, insufficient stock, and listings past their pickup deadline. Listing rows are locked in a database transaction while stock is reduced.
- Students can cancel only their own active reservations before the pickup deadline. Cancellation restores stock in the same transaction.
- No dependencies were added. Routes are `student.reservations.create` and `student.reservations.index`.

## Verification

`tests/Feature/StudentReservationsTest.php` uses an in-test `food_listings` table fixture matching the contract above. Run that feature test after installing dependencies and integrating Student 3's migration.
