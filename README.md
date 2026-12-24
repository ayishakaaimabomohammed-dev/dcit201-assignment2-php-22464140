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
2. Inheritance (q2-inheritance)
3. Polymorphism (q3-polymorphism)
4. Abstraction (q4-abstraction)