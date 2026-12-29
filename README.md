# DCIT 201 Assignment 2: OOP in PHP

- Name: Stacy Amankwaa
- Student ID: 22475328
- Repository: https://github.com/stacyamankwaa6-cell/dcit201-assignment2-php-22475328

## AI statement

I used Claude (an AI tool by Anthropic) to write the code for all four questions, to draft the explanations in this README, and to guide me in installing PHP and using Git.

## Question 1: Encapsulation

Run: `php q1-encapsulation/index.php`

Output:

```
Record: 22475328 - Stacy Amankwaa
Average with no scores: 0
DCIT 201, 85: added
DCIT 203, 72: added
CBAS 210, 64: added
MATH 223, 105: rejected
DCIT 201 again: rejected
dcit201: rejected
Score for DCIT 201: 85
Courses: 3
Average: 73.67
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for CBAS 210: C
Grade for MATH 223: N/A
Caught: Name cannot be empty.
Caught: Student ID must be exactly 8 digits.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

`private` controls who can access a property: only code inside the class. `readonly` controls changes: once set, the value cannot be replaced. `$studentId` is public so other code can read it, and readonly so it cannot change. `$scores` is private so scores can only be added through `addScore()`, which checks them. It is not readonly because it changes when a score is added.

## Question 2: Inheritance

Run: `php q2-inheritance/index.php`

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-12-01
LED TV 32 inch (EL-001) - GHS 1,500.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 2,000.00, warranty 24 months, 128GB storage
FD-001 is not expired
FD-002 is expired
After 10% off: Galaxy A15 (PH-001) - GHS 1,800.00, warranty 24 months, 128GB storage
Caught: Discount must be 0 to 100.
Phone instanceof SmartPhone: yes
Phone instanceof ElectronicItem: yes
Phone instanceof Product: yes
Phone instanceof FoodItem: no
Parent of SmartPhone: ElectronicItem
```

`SmartPhone` can use `$this->name` because `$name` is protected, so subclasses can access it. It cannot use `$this->sku` because `$sku` is private to `Product`; it has to call `getSku()`. Overriding `getSku()` in `FoodItem` fails because the method is `final`, so no subclass may replace it. The error is at the end of this README.

## Question 3: Polymorphism

Run: `php q3-polymorphism/index.php`

Output:

```
Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0.
```

`checkout()` calls `getName()` and `getFee()` on whatever object it receives, and PHP runs the version in that object's class. To support a gift voucher I would add a `GiftVoucher` class that implements `PaymentMethod` and create an object of it. `checkout()`, the interface and the other classes would not change.

## Question 4: Abstraction

Run: `php q4-abstraction/index.php`

Output:

```
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,64
Records: 3. Generated on 2026-12-29

Saved to output/lab-scores.csv

# DCIT 201 Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 64 |

Records: 3. Generated on 2026-12-29

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

`export()` is final so every report keeps the same order: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown format them differently. The interface says what an exporter can do, the abstract class holds the shared steps, and the trait provides the reusable `stamp()` method.

## Q2: error from overriding getSku()

```

Fatal error: Cannot override final method Product::getSku() in /private/tmp/q2demo/q2-inheritance/FoodItem.php on line 24
```
