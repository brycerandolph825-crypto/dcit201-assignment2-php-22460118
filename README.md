# dcit201-assignment2-php-22460118
//Agyeman Randolph Kwesi
//22460118
Repository: https://github.com/brycerandolph825-crypto/dcit201-assignment2-php-22460118

## Question 1

Run: `cd q1-encapsulation` then `php index.php`

Output:

```
Average with no scores: 0
DCIT 201, 85: added
DCIT 203, 72: added
STAT 111, 64: added
CBAS 210, 105: rejected
CBAS 210, -5: rejected
DCIT 201 again: rejected
dcit201: rejected
Score for DCIT 201: 85
Courses: 3
Average: 73.67
Grade DCIT 201: A
Grade DCIT 203: B
Grade STAT 111: C
Grade CBAS 210: N/A
Name: Ama Owusu
Error: Name cannot be empty
Error: Student ID must be exactly 8 digits
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
```



`$studentId` is public and readonly because anyone can see it but no one should change it. `$scores` is private because it changes, and it should only change through `addScore()`, which checks the data.

## Question 2

Run: `cd q2-inheritance` then `php index.php`

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.00, expires 2026-01-15
LED TV (EL-001) - GHS 2,500.00, 24 months warranty
Galaxy A15 (PH-001) - GHS 1,800.00, 12 months warranty, 128GB storage
Rice expired: no
Milk expired: yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1,620.00, 12 months warranty, 128GB storage
Phone SKU: PH-001, price: 1620
SmartPhone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

`$name` is protected, so child classes can use it. `$sku` is private, so only `Product` can use it. `SmartPhone` has to call `getSku()` instead.

Overriding `getSku()` in `FoodItem` results in:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 14
```

This is because `getSku()` is `final`, so child classes are not given the chance to override it.

## Question 3

Run: `cd q3-polymorphism` then `php index.php`

Output:

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Error: Invalid mobile money number: 12345
```


To add a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod`. I would not change `checkout()`, the interface or the other classes.

## Question 4

Run: `cd q4-abstraction` then `php index.php`

Output:

```
ID,Name,Score
11111111,Ama,85
22222222,Kwame,72
33333333,Esi,64

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 11111111 | Ama | 85 |
| 22222222 | Kwame | 72 |
| 33333333 | Esi | 64 |

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
```

`export()` is final because the steps (header, rows, footer) must be the same for every exporter. `formatHeader()` and `formatRow()` are abstract because each exporter formats them differently.

- The interface `Exportable` says what an exporter must be able to do.
- The abstract class `ReportExporter` holds the shared code and steps.
- The trait `Timestampable` adds the reusable `stamp()` method.

## 
I used AI to find errors , in places where I got stuck I asked it for help too , but the writing of codes was not AI made.
