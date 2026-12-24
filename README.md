# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Mohammed Ayisha Kaa-Imabo

**Student ID:** 22464140

**Repository:** https://github.com/YOUR-USERNAME/dcit201-assignment2-php-22464140


## Questions

## Question 1: Encapsulation

**How to run:**

```
cd q1-encapsulation
php index.php
```

**Output:**

```
ID: 22464140
Name: Mohammed Ayisha
Rejected: Name cannot be empty
Rejected: Student ID must be exactly 8 digits

Average with no scores: 0
DCIT 201 (85): added
MATH 220 (72.5): added
CBAS 210 (66): added
Score above 100: rejected
Duplicate course: rejected
Bad course code: rejected
DCIT 201 score: 85
Number of courses: 3
Average: 74.5

DCIT 201 grade: A
MATH 220 grade: B
CBAS 210 grade: C+
STAT 111 grade: N/A
Rejected: Cannot access private property StudentRecord::$scores
Rejected: Cannot modify readonly property StudentRecord::$studentId
ID is still: 22464140
```

**What is the difference between `private` and `readonly`?**

`private` controls who can use a property: only code inside the class. `readonly` controls changing it: it can be set once and never changed after that.

`$studentId` is public so other code can read it, and readonly because a student's ID should never change. `$scores` is private because it has to change when courses are added, but only through `addScore()`, which checks each score first.

## Question 2: Inheritance

**How to run:**

```
cd q2-inheritance
php index.php
```

**Output:**

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, Expires: 2027-06-30
Nasco 32 inch TV (EL-001) - GHS 1,500.00, Warranty: 12 months
Tecno Spark (PH-001) - GHS 1,800.00, Warranty: 12 months, Storage: 128GB
Fresh Milk 1L (FD-002) - GHS 25.00, Expires: 2026-01-15

Is the rice expired? No
Is the milk expired? Yes

After 10% discount: Tecno Spark (PH-001) - GHS 1,620.00, Warranty: 12 months, Storage: 128GB

Is the phone a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

**Why can `SmartPhone` use `$this->name` but not `$this->sku`?**

`$name` is protected, so subclasses of `Product` can use it, including `SmartPhone`. `$sku` is private, so only code inside `Product` can use it. A subclass has to call `getSku()` instead.

**Error from overriding `getSku()` in `FoodItem`:**

```
PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\Ayisha\Desktop\DCIT201\dcit201-assignment2-php-22464140\q2-inheritance\FoodItem.php on line 29
Stack trace:
#0 {main}
```

PHP gave this error because `getSku()` is marked `final` in `Product`. A final method cannot be overridden by any subclass, so the program stops before it runs.

## Question 3: Polymorphism

**How to run:**

```
cd q3-polymorphism
php index.php
```

**Output:**

```
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0
```

**How does `checkout()` give different results when its code never changes?**

`checkout()` accepts any object that implements `PaymentMethod` and calls `getName()` and `getFee()` on it. Each class has its own version of these methods, so PHP runs the one belonging to the object that was passed in.

**How would you add a gift voucher?**

I would create a new class, such as `GiftVoucher`, that implements `PaymentMethod` with its own `getName()` and `getFee()`. Then I would require the file and create the object in `index.php`. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

**How to run:**

```
cd q4-abstraction
php index.php
```

**Output:**

```
name,course,score
Ama Mensah,DCIT 201,85
Kofi Boateng,DCIT 201,72
Esi Owusu,DCIT 201,64

Records: 3. Generated on 2026-12-24

# Lab Scores

| name | course | score |
| --- | --- | --- |
| Ama Mensah | DCIT 201 | 85 |
| Kofi Boateng | DCIT 201 | 72 |
| Esi Owusu | DCIT 201 | 64 |

Records: 3. Generated on 2026-12-24

Saved: output/lab_scores.csv
Saved: output/lab_scores.md
Rejected: Cannot instantiate abstract class ReportExporter
```

**Why is `export()` final while `formatHeader()` and `formatRow()` are abstract?**

`export()` is final because every report must follow the same steps: header, rows, then footer. A subclass should not change that order. `formatHeader()` and `formatRow()` are abstract because CSV and Markdown format them differently, so each subclass must write its own.

**The interface, abstract class and trait**

The interface `Exportable` says what an exporter must be able to do, with no code. The abstract class `ReportExporter` holds the shared code and leaves the formatting to its subclasses. The trait `Timestampable` is a small reusable method, `stamp()`, that could be added to any class, even one that is not an exporter.