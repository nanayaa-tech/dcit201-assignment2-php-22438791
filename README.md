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

Question 2

Question 3

Question 4


Usage Of AI Tools
I used an AI tool, ChatGPT, to help explain some codes I need to use and how to go about certain parts of the assigment.