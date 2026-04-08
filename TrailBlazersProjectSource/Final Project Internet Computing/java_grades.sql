-- CREATE DATABASE JAVA_Grades
-- DROP DATABASE IF EXISTS JAVA_Grades;
CREATE DATABASE JAVA_Grades;
USE JAVA_Grades;

-- CREATE TABLE JAVA_Upcoming_Assignments (for upcoming assignments)
CREATE TABLE JAVA_Upcoming_Assignments (
    UJavaID INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Assigment VARCHAR(30) NOT NULL,
    AssignDate DATE NOT NULL  -- The due date of the assignment
);

-- CREATE TABLE JAVA_Completed_Assignments (for completed assignments)
CREATE TABLE JAVA_Completed_Assignments (
    CJavaID INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Assigment VARCHAR(30) NOT NULL,
    AssignDate DATE NOT NULL,  -- The due date of the assignment
    AssignGrad VARCHAR(50) NOT NULL  -- The grade for the assignment
);

-- Populate JAVA_Upcoming_Assignments (for upcoming assignments)
INSERT INTO JAVA_Upcoming_Assignments (Assigment, AssignDate) VALUES
    ('Assignment 6', '2024-12-20'),
    ('Assignment 5', '2024-11-30');

-- Populate JAVA_Completed_Assignments (for completed assignments)
INSERT INTO JAVA_Completed_Assignments (Assigment, AssignDate, AssignGrad) VALUES
    ('Assignment 1', '2024-11-30', '100/100'),
    ('Assignment 2', '2024-11-30', '100/100'),
    ('Assignment 3', '2024-11-30', '100/100'),
    ('Assignment 4', '2024-11-30', '100/100'),
    ('Quiz 1', '2024-11-30', '90/100');

-- Create the users and grant privileges to those users
GRANT SELECT, INSERT, DELETE, UPDATE
ON JAVA_Grades.*
TO java_user@localhost
IDENTIFIED BY 'pa55word';

GRANT SELECT
ON JAVA_Grades.*
TO java_tester@localhost
IDENTIFIED BY 'pa55word';
