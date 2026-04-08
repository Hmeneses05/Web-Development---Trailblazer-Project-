-- CREATE DATABASE PY_Grades
-- DROP DATABASE IF EXISTS PY_Grades;
CREATE DATABASE PY_Grades;
USE PY_Grades;

-- CREATE TABLE PY_Upcoming_Assignments (for upcoming assignments)
CREATE TABLE PY_Upcoming_Assignments (
    UPythondID INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Assigment VARCHAR(30) NOT NULL,
    AssignDate DATE NOT NULL  -- The due date of the assignment
);

-- CREATE TABLE PY_Completed_Assignments (for completed assignments)
CREATE TABLE PY_Completed_Assignments (
    CPythondID INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Assigment VARCHAR(30) NOT NULL,
    AssignDate DATE NOT NULL,  -- The due date of the assignment
    AssignGrad VARCHAR(50) NOT NULL  -- The grade for the assignment
);

-- Populate PY_Upcoming_Assignments (for upcoming assignments)
INSERT INTO PY_Upcoming_Assignments (Assigment, AssignDate) VALUES
    ('Assignment 6', '2024-12-20'),
    ('Assignment 5', '2024-11-30');

-- Populate PY_Completed_Assignments (for completed assignments)
INSERT INTO PY_Completed_Assignments (Assigment, AssignDate, AssignGrad) VALUES
    ('Assignment 1', '2024-11-30', '100/100'),
    ('Assignment 2', '2024-11-30', '100/100'),
    ('Assignment 3', '2024-11-30', '100/100'),
    ('Assignment 4', '2024-11-30', '100/100'),
    ('Quiz 1', '2024-11-30', '90/100');

-- Create the users and grant privileges to those users
GRANT SELECT, INSERT, DELETE, UPDATE
ON PY_Grades.*
TO py_user@localhost
IDENTIFIED BY 'pa55word';

GRANT SELECT
ON PY_Grades.*
TO py_tester@localhost
IDENTIFIED BY 'pa55word';
