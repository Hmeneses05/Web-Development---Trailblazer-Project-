-- CREATE DATABASE DBS_Grades
-- DROP DATABASE IF EXISTS DBS_Grades;
CREATE DATABASE DBS_Grades;
USE DBS_Grades;

-- CREATE TABLE DBS_Upcoming_Assignments (for upcoming assignments)
CREATE TABLE DBS_Upcoming_Assignments (
    UDBSID INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Assigment VARCHAR(30) NOT NULL,
    AssignDate DATE NOT NULL  -- The due date of the assignment
);

-- CREATE TABLE DBS_Completed_Assignments (for completed assignments)
CREATE TABLE DBS_Completed_Assignments (
    CDBSID INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Assigment VARCHAR(30) NOT NULL,
    AssignDate DATE NOT NULL,  -- The due date of the assignment
    AssignGrad VARCHAR(50) NOT NULL  -- The grade for the assignment
);

-- Populate DBS_Upcoming_Assignments (for upcoming assignments)
INSERT INTO DBS_Upcoming_Assignments (Assigment, AssignDate) VALUES
    ('Assignment 6', '2024-12-20'),
    ('Assignment 5', '2024-11-30');

-- Populate DBS_Completed_Assignments (for completed assignments)
INSERT INTO DBS_Completed_Assignments (Assigment, AssignDate, AssignGrad) VALUES
    ('Assignment 1', '2024-11-30', '100/100'),
    ('Assignment 2', '2024-11-30', '100/100'),
    ('Assignment 3', '2024-11-30', '100/100'),
    ('Assignment 4', '2024-11-30', '100/100'),
    ('Quiz 1', '2024-11-30', '90/100');

-- Create the users and grant privileges to those users
GRANT SELECT, INSERT, DELETE, UPDATE
ON DBS_Grades.*
TO dbs_user@localhost
IDENTIFIED BY 'pa55word';

GRANT SELECT
ON DBS_Grades.*
TO dbs_tester@localhost
IDENTIFIED BY 'pa55word';
