# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Mohammed Ayisha Kaa-Imabo

**Student ID:** 22464140

**Repository:** https://github.com/YOUR-USERNAME/dcit201-assignment2-php-22464140


## Questions

1. ## Question 1: Encapsulation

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
2. ## Question 2: Inheritance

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
3. Polymorphism (q3-polymorphism)
4. Abstraction (q4-abstraction)