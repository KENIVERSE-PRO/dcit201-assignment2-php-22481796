# DCIT 201 Assignment 2 — Object-Oriented Programming Principles in PHP

- **Full Name:** GBENYO KENNEDY
- **Student ID:** 22481796
- **Repository:** `https://github.com/<your-username>/dcit201-assignment2-php-22481796`

---

## How to Run Each Question

Make sure PHP 8.1+ is installed and run from the repository root:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

---

## Output of Each Question

### Question 1: Encapsulation
```text
=== Q1: Encapsulation (Student Academic Record) ===

Student ID: 22481796
Student Name: Gbenyo Kennedy

Adding valid scores:
bool(true)
bool(true)
bool(true)
bool(true)

Testing rejected scores:
Score above 100 (DCIT 205, 105): Rejected
Duplicate course (DCIT 201, 90): Rejected
Badly formatted course code (dcit201, 80): Rejected

Course Count: 4
Average Score: 66.88
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for UGRC 210: F
Grade for DCIT 999 (not added): N/A

Empty name rejected: Name cannot be empty.
Cannot access $scores: Cannot access private property StudentRecord::$scores
Cannot modify $studentId: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2: Inheritance
```text
=== Q2: Inheritance (Campus Shop Products) ===

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-11-30
Peak Milk Tin (FD-002) - GHS 25.50 | Expires: 2027-06-15
HP Pavilion 15 (EL-101) - GHS 8500.00 | Warranty: 24 months
Samsung Galaxy A55 (SP-201) - GHS 4200.00 | Warranty: 12 months | Storage: 256GB

Is Jasmine Rice expired on 2026-12-28? Yes
Is Peak Milk expired on 2026-12-28? No

Applying 10% discount to smartphone...
Updated phone: Samsung Galaxy A55 (SP-201) - GHS 3780.00 | Warranty: 12 months | Storage: 256GB

Is $phone instanceof Product? Yes
Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product
```

### Question 3: Polymorphism
```text
=== Q3: Polymorphism (Checkout Payment Methods) ===

Method: Mobile Money (MTN - 0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card (**** 4444) | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash on Delivery | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid MobileMoney rejected: Phone number must be 10 digits starting with 0.
```

### Question 4: Abstraction
```text
=== Q4: Abstraction (Report Exporters) ===

--- CSV Export ---
Student ID,Name,Score
22481796,Gbenyo Kennedy,88
22481102,Ama Mensah,79
22481954,Kofi Boateng,92
Total records: 3 | Generated on 2026-12-28

Saved CSV to: .../q4-abstraction/output/lab_scores.csv

--- Markdown Export ---
# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22481796 | Gbenyo Kennedy | 88 |
| 22481102 | Ama Mensah | 79 |
| 22481954 | Kofi Boateng | 92 |
Total records: 3 | Generated on 2026-12-28

Saved Markdown to: .../q4-abstraction/output/lab_scores.md

Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter
```

---

## "In your README" Answers

### Question 1: Encapsulation
**Difference between `private` and `readonly`, and why `$studentId` is `public readonly` while `$scores` is `private`:**
- `private` controls **visibility** (who can access the property). Only methods inside the same class can read or write a `private` property.
- `readonly` controls **mutability** (whether the property can be changed after initialization). A `readonly` property can be assigned only once (typically in the constructor) and cannot be overwritten later.
- `$studentId` is `public readonly` because external code needs to read the student's ID directly, but it must never be changed once the `StudentRecord` is created.
- `$scores` is `private` because external code must not freely read or modify the raw array; all scores must go through `addScore()` so validation (course code format, range 0–100, and duplicate check) is always enforced.

### Question 2: Inheritance
**Why `SmartPhone` can use `$this->name` but not `$this->sku`:**
- `$name` is declared `protected` in `Product`, so it is accessible inside `Product` and all its subclasses (`ElectronicItem` and `SmartPhone`).
- `$sku` is declared `private` in `Product`, so it is accessible **only** inside `Product`. Subclasses like `SmartPhone` must use the inherited `getSku()` method instead.

**Attempting to override `getSku()` in `FoodItem`:**
```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line ...
```
- **Explanation:** `getSku()` is marked `final` in `Product`, which explicitly prevents any subclass from overriding it. This guarantees that SKU retrieval behaves identically across all product types.

### Question 3: Polymorphism
**How `checkout()` gives a different result for each object although its code never changes:**
- `checkout()` accepts any object implementing the `PaymentMethod` interface. At runtime, PHP uses **dynamic dispatch** (polymorphism) to call the `getName()` and `getFee()` implementation belonging to the actual object passed in, without `checkout()` needing to know the concrete class.

**Adding a new payment type (e.g., a Gift Voucher):**
- **What you would need to add:** A new class (e.g., `GiftVoucher`) that implements `PaymentMethod` with its own `getName()` and `getFee()` methods, and then instantiate it when calling `checkout()`.
- **What you would NOT need to change:** `PaymentMethod`, any existing payment classes, or the `checkout()` function itself.

### Question 4: Abstraction
**Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`:**
- `export()` defines the fixed overall algorithm (header, rows, footer) — the **Template Method pattern**. Marking it `final` ensures subclasses cannot break or skip steps in that workflow.
- `formatHeader()` and `formatRow()` are `abstract` because each output format (CSV vs. Markdown) formats columns and rows differently, so subclasses are required to provide those implementations.

**Roles of the interface, abstract class, and trait:**
- **Interface (`Exportable`):** Defines the public contract (`export()` and `getFileExtension()`) that any exporter must satisfy so functions like `saveReport()` can work with any `Exportable` object.
- **Abstract class (`ReportExporter`):** Shares common properties (`$title`, `$date`), implements the fixed `export()` template method and default `formatFooter()`, and declares abstract formatting hooks for subclasses.
- **Trait (`Timestampable`):** Provides reusable horizontal behavior (`stamp(string $date)`) that can be mixed into `ReportExporter` (or other unrelated classes) without using up single inheritance.

---

## AI Tool Usage Statement
An AI assistant was used to help structure the PHP classes, verify edge-case handling, and draft documentation. I reviewed the code, understand every line, and am able to explain and demonstrate it during the lab.
