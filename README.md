Justina Asiedu

22471287


Link: https://github.com/Asiedu16/dcit201-assignment2-php-22471287

q1-encapsulation

How to run code

Right Click index.php 
Choose run to run code

Code Output

Readme Answers

Difference Between Private and Readonly
Private:

A private property can only be accessed inside the class where it is declared. It cannot be accessed directly from outside the class.
Private properties can still be changed by methods inside their class.

Readonly:

A readonly property can be accessed according to its visibility, but it cannot be reassigned after initialization.
In this project, $studentId is public and readonly, meaning other parts of the program can read the student's ID but cannot change it after it has been initialized.

Why Student ID Is Public and Readonly

The $studentId property is public because other parts of the program need to display and access the student's identification number.
It is readonly because a student's identification number should remain constant after the student record has been created.
This prevents accidental modification of the student's ID.

Why Scores Are Private

The $scores property is private because course scores should not be modified directly from outside the class.
Keeping it private protects the data and ensures that scores are added only through the addScore() method.
This method validates the course code, checks the score range, and prevents duplicate courses.

q2-inheritance

How to run

Right Click index.php 
Choose run to run code

Code Output

Readme Answers

Error Output

Fatal error: Cannot override final method Product::getSku()

Explanation

The error occurs because getSku() was declared as a final method in the Product class.
In PHP, a final method cannot be overridden by a child class.
This restriction protects the original implementation of the method and ensures that child classes use the inherited version.

q3-Polymorphism

How to run

Right Click index.php 
Choose run to run code

Code Output

Readme Answer

How checkout() Gives Different Results Without Changing Its Code

The checkout function accepts a PaymentMethod object rather than a specific payment class.
It calls getName() and getFee() on the object it receives.
Each payment class has its own implementation of these methods.

For example:

MobileMoney calculates a 1% fee.
CardPayment calculates a 2.5% fee.
CashPayment returns a fee of zero.
BankTransfer returns a fixed fee of GHS 3.50.
PHP automatically executes the correct method belonging to the object passed into checkout().
This means the checkout function produces different results depending on the payment object, even though its code never changes.

To support a new payment method such as a GiftVoucher, I would create a new GiftVoucher class that implements the PaymentMethod interface.

The new class would provide its own implementations of:

getName()
getFee()
For example, a gift voucher could have no transaction fee.

I would add a GiftVoucher object to the payments array in index.php.

Supporting a New Payment Method: Gift Voucher

To support a new payment method such as a GiftVoucher, I would create a new GiftVoucher class that implements the PaymentMethod interface.
The new class would provide its own implementations of:

getName()
getFee()

For example, a gift voucher could have no transaction fee.

I would add a GiftVoucher object to the payments array in index.php.

What needs to change:

Create the new GiftVoucher class.
Implement the PaymentMethod interface.

Add the new payment object to the payments array.
What does not need to change:

The PaymentMethod interface.
The existing MobileMoney class.
The existing CardPayment class.
The existing CashPayment class.
The existing BankTransfer class.
The checkout() function.
This demonstrates the flexibility and extensibility of polymorphism.

q4-abstraction

How to run

Right Click index.php 
Choose run to run code

Code output

Student ID,Name,Course,Score
12345678,John Mensah,DCIT 201,85
23456789,Mary Owusu,DCIT 203,78
34567890,Peter Asante,DCIT 205,92
Total records: 3 | Generated on 2026-12-26

Readme Answers

Why export() Is Final
The export() method is final because the overall exporting process must remain the same for every report format.

It performs three main operations:

Generates the header.
Processes every row.
Generates the footer.
Making it final prevents subclasses from changing this common process.

This ensures that every exporter follows the same structure and reduces code duplication.

Why formatHeader() and formatRow() Are Abstract

These methods are abstract because different report formats require different formatting rules.
CsvExporter separates values using commas.
MarkdownExporter uses headings, table columns and Markdown table separators.
The abstract methods force every subclass to provide its own implementation while allowing the parent class to control the overall exporting process.

Difference Between Interface, Abstract Class and Trait
Interface:

The interface defines what a class must do. In this project, Exportable requires every exporter to implement export() and getFileExtension().

Abstract class:

The abstract class provides shared structure and common functionality. ReportExporter contains the common export process, title, date and footer formatting.

It also requires child classes to implement their own header and row formatting.

Trait:

The trait provides reusable methods that can be included in a class. Timestampable provides the stamp() method without requiring another parent class.

AI Usage Declaration

I acknowledge that AI tools were used responsibly as a supplementary aid in preparing this assignment. Specifically, AI was used to assist with generating ideas, improving clarity, refining code structure, and checking syntax and semantic errors. However, the AI tool was not used as a substitute for my own understanding, critical thinking, or academic effort. I reviewed, evaluated, and edited the generated suggestions to ensure that the final work reflects my own understanding and meets the academic requirements of the assignment. I take full responsibility for the accuracy, originality, integrity, and final content of the work submitted.