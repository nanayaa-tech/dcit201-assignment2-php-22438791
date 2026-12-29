Ofei Sally Asor Nana Yaa 
22438791

Link to public repository: https://github.com/nanayaa-tech/dcit201-assignment2-php-22438791.git


#How To Run Each Question  
I installed php runtime and set it up, after i right click in the file i want to run and click on "Run 'filename(PHP Script)' " in the options and then the program runs. 

#Code Output For Each Question
Question 1 - Encapsulation
STUDENT ACADEMIC RECORD
=======================
Student Name: Philip Daniels
Student ID: 12345678

ADDING SCORES
DCIT 201: bool(true)
MATH 121: bool(true)

TESTING INVALID SCORES
Score above 100: bool(false)
Duplicate course: bool(false)
Badly formatted course code: bool(false)

ACADEMIC RESULTS
Course Count: 2
Average Score: 79.50
DCIT 201 Grade: A
STAT 212 Grade: B
Unknown Course Grade: N/A

TESTING ENCAPSULATION
Empty name rejected: Name cannot be empty.
Private scores access rejected: Cannot access private property StudentRecord::$scores
Readonly student ID change rejected: Cannot modify readonly property StudentRecord::$studentId

Process finished with exit code 0


Question 2 - Inheritance
CAMPUS SHOP PRODUCTS
====================
Don Simon Cranberry 1L (FD-001) - GHS 65.00 | Expires: 2026-03-19
Sugar cubes (FD-002) - GHS 50.00 | Expires: 2027-06-30
Bluetooth Speaker (EL-001) - GHS 300.00 | Warranty: 12 months
Android Smartphone (PH-001) - GHS 3000.00 | Warranty: 24 months | Storage: 256 GB

EXPIRY CHECK
Don Simon Cranberry 1L expired? Yes
Sugar cubes expired? No

SMARTPHONE DISCOUNT
Original price: GHS 3,000.00
Price after 10% discount: GHS 2,700.00
Android Smartphone (PH-001) - GHS 2700.00 | Warranty: 24 months | Storage: 256 GB

INHERITANCE TEST
Is SmartPhone a Product? Yes
SmartPhone's direct parent class: ElectronicItem
Is SmartPhone a subclass of Product? Yes

Process finished with exit code 0




Question 3 - Polymorphism
ONLINE CHECKOUT SYSTEM
======================

Payment Method: MTN Mobile Money (0244543421)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
----------------------

Payment Method: Card ending in 2216
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
----------------------

Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
----------------------

Payment Method: GCB Bank Transfer
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
----------------------

TOTAL FEES
===========
Total fees collected: GHS 10.50

TESTING INVALID MOBILE MONEY NUMBER
===================================
Mobile money payment created successfully.

Process finished with exit code 0


Question 4 - Abstraction
CSV REPORT
==========
DCIT 205 Student Scores
Student ID,Name,Course,Score
10973456,"Ryan Reynolds","DCIT 205",85
22325443,"Giselle Yeboah","DCIT 205",76
34567890,"Portia Frimps","DCIT 205",91

Total records: 3
Generated on 2026-12-29

MARKDOWN REPORT
===============
# DCIT 205 Student Scores

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 10973456 | Ryan Reynolds | DCIT 205 | 85 |
| 22325443 | Giselle Yeboah | DCIT 205 | 76 |
| 34567890 | Portia Frimps | DCIT 205 | 91 |


**Total records:** 3

Generated on 2026-12-29

SAVING REPORTS
==============
CSV report saved to: C:\Users\lenovo\IdeaProjects\dcit201-assignment2-php-22438791\q4-abstraction/output\student_scores.csv
Markdown report saved to: C:\Users\lenovo\IdeaProjects\dcit201-assignment2-php-22438791\q4-abstraction/output\student_scores.md

TESTING ABSTRACT CLASS
======================
ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter

Process finished with exit code 0



In your README.md questions:
Question 1

Explain the difference between private and readonly, and why $studentId is public and readonly while $scores is private.

private and readonly serve different purposes in PHP.
-private controls visibility. A private property can only be accessed directly from within the class where it is declared.
-readonly controls modification. A readonly property can be initialized once and cannot be reassigned afterwards.
The $studentId property is public and readonly because other parts of the program need to access the student's ID, but the ID must not change after the StudentRecord object is created.
The $scores property is private because scores should not be accessed or modified directly from outside the class. Instead, the addScore() method controls how scores are added and checks that they meet the required conditions.


Question 2

Explain why SmartPhone can use $this->name but not $this->sku.
-The $name property is declared as protected in the Product class. Protected properties can be accessed within the class and its subclasses.
-Since SmartPhone inherits from ElectronicItem, which inherits from Product, it can access the protected $name property.
-However, $sku is declared as private in Product. Private properties can only be accessed directly inside the class where they are declared. Therefore, SmartPhone cannot directly access $this->sku.
-If SmartPhone needs the SKU, it can use the public getSku() method inherited from Product.

Try to override getSku() in FoodItem, paste the error, and explain it.
Fatal error: Cannot override final method Product::getSku() in C:\Users\lenovo\IdeaProjects\dcit201-assignment2-php-22438791\q2-inheritance\FoodItem.php on line 54
Stack trace:
#0 {main}
Process finished with exit code 25

Explanation: This happens because getSku() is declared as a final method in the Product class.
The final keyword prevents subclasses from overriding that method. This ensures that the original implementation of getSku() remains unchanged in all subclasses.


Question 3


Question 4


Usage Of AI Tools
I used an AI tool, ChatGPT, to help explain some codes I need to use and how to go about certain parts of the assigment.