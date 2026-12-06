# Student 3: Vendor Surplus Food Listings & Inventory Management

## Module Overview
Student 3 implements Domain Module 2 (Inventory & Facilities Management) for **RePlate - Campus Food Rescue & Surplus Marketplace**, corresponding to Section 4.1 of the Mini Project assignment brief.

This module provides the complete lifecycle for campus food vendors to publish, manage, and monitor surplus food items at discounted prices before closing deadlines. It also integrates seamlessly with the Student Reservations module (Student 2) and prepares the schema for Collection & Pickups (Student 4).

---

## 1. Database Architecture & Migrations
- **`2026_08_11_000001_create_vendors_table.php`**:
  - `user_id` (FK to `users.id`, `unique`, `onDelete('cascade')`)
  - `business_name`, `location`, `contact_number`
- **`2026_08_11_000002_create_food_categories_table.php`**:
  - `name` (`unique`), `description`
- **`2026_08_11_000003_create_food_listings_table.php`**:
  - `vendor_id` (FK to `vendors.id`, `onDelete('cascade')`)
  - `category_id` (FK to `food_categories.id`, `onDelete('restrict')`)
  - `food_name`, `description`, `original_price`, `discounted_price`, `quantity`, `pickup_deadline`, `status`
  - Canonical and legacy fields synchronized via Eloquent hooks.

---

## 2. Eloquent Models & Relationships
- **`App\Models\Vendor`**:
  - `belongsTo(User::class)`
  - `hasMany(FoodListing::class)`
- **`App\Models\FoodCategory`**:
  - `hasMany(FoodListing::class, 'category_id')`
- **`App\Models\FoodListing`**:
  - `belongsTo(Vendor::class)`
  - `belongsTo(FoodCategory::class, 'category_id')`
  - `hasMany(Reservation::class)`
  - Scopes: `available()`, `forVendor($vendorId)`
  - Accessors: dynamic discount percentage, savings amount, countdown status.

---

## 3. Authorization & Security Policies
- **`App\Policies\FoodListingPolicy`**:
  - `viewAny()` / `view()`: Any student, vendor, or admin.
  - `create()`: Restricted to `vendor` and `admin`.
  - `update()`: Restricted to the **owning vendor** (`$user->vendor?->id === $foodListing->vendor_id`) or admin.
  - `delete()`: Restricted to the **owning vendor** or admin.

---

## 4. Single-Responsibility Action Classes & Form Requests
- **Form Requests**:
  - `App\Http\Requests\StoreFoodListingRequest`: Backend validation ensuring `discounted_price <= original_price`, positive stock, valid category, and future deadline.
  - `App\Http\Requests\UpdateFoodListingRequest`: Validates edits and authorizes owning vendor.
- **Action Classes**:
  - `App\Actions\FoodListings\CreateFoodListingAction`: Encapsulates listing creation within a database transaction and computes discount percentages.
  - `App\Actions\FoodListings\UpdateFoodListingAction`: Handles listing mutations and auto-marks `sold_out` when stock reaches 0.
  - `App\Actions\FoodListings\DeleteFoodListingAction`: Respects restrictive foreign keys by deactivating listings with reservation histories rather than breaking data integrity.

---

## 5. Reactive UI (Livewire + Flux UI + Alpine.js)
1. **Vendor Inventory Dashboard** (`App\Livewire\Vendor\Listings\Index`):
   - Real-time search filter and status filter.
   - Livewire table showing portion counts, deadline, and pricing.
   - **Alpine.js Modal**: Confirmation dialog (`x-data="{ showDeleteModal: false }"`) for safe deletions.
2. **Vendor Listing Form** (`App\Livewire\Vendor\Listings\Create`):
   - Implements **Wireframe Screen 3**.
   - **Alpine.js Dynamic Calculations**: Real-time discount percentage and student savings preview.
3. **Vendor Edit Form** (`App\Livewire\Vendor\Listings\Edit`).
4. **Marketplace Feed** (`App\Livewire\Marketplace\Index`):
   - Implements **Wireframe Screen 1** with categories, search, price sorting, and countdown badges.
5. **Listing Detail & Reserve** (`App\Livewire\Marketplace\Show`):
   - Implements **Wireframe Screen 2** with stall counter instructions, dynamic portion quantity picker, and instant total calculator.

---

## 6. Automated Testing Suite (Pest PHP)
All tests pass cleanly:
- `tests/Unit/FoodListingActionTest.php` (7 tests)
- `tests/Unit/FoodListingPolicyTest.php` (3 tests)
- `tests/Feature/VendorFoodListingsTest.php` (4 tests)
- `tests/Feature/MarketplaceTest.php` (2 tests)

Run with:
```powershell
php artisan test --filter "FoodListing|VendorFoodListings|Marketplace"
```
