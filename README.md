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

**What problem could occur if `$scores` were public?**

If `$scores` were public, any code could write to it directly and skip the checks in `addScore()`. Someone could store a score like 500 or a wrong course code, and then the grades and average would be wrong.
2. Inheritance (q2-inheritance)
3. Polymorphism (q3-polymorphism)
4. Abstraction (q4-abstraction)