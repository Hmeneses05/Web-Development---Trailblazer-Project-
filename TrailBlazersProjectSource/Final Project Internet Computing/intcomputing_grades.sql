-- CREATE DATABASE InternetComputing_Grades
-- DROP DATABASE IF EXISTS InternetComputing_Grades;
CREATE DATABASE InternetComputing_Grades;
USE InternetComputing_Grades;

-- CREATE TABLE InternetComputing_Upcoming_Assignments (for upcoming assignments)
CREATE TABLE InternetComputing_Upcoming_Assignments (
    UICID INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Assigment VARCHAR(30) NOT NULL,
    AssignDate DATE NOT NULL  -- The due date of the assignment
);

-- CREATE TABLE InternetComputing_Completed_Assignments (for completed assignments)
CREATE TABLE InternetComputing_Completed_Assignments (
    CICID INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Assigment VARCHAR(30) NOT NULL,
    AssignDate DATE NOT NULL,  -- The due date of the assignment
    AssignGrad VARCHAR(50) NOT NULL  -- The grade for the assignment
);

-- Populate InternetComputing_Upcoming_Assignments (for upcoming assignments)
INSERT INTO InternetComputing_Upcoming_Assignments (Assigment, AssignDate) VALUES
    ('Assignment 6', '2024-12-20'),
    ('Assignment 5', '2024-11-30');

-- Populate InternetComputing_Completed_Assignments (for completed assignments)
INSERT INTO InternetComputing_Completed_Assignments (Assigment, AssignDate, AssignGrad) VALUES
    ('Assignment 1', '2024-11-30', '100/100'),
    ('Assignment 2', '2024-11-30', '100/100'),
    ('Assignment 3', '2024-11-30', '100/100'),
    ('Assignment 4', '2024-11-30', '100/100'),
    ('Quiz 1', '2024-11-30', '90/100');

-- Create the users and grant privileges to those users
GRANT SELECT, INSERT, DELETE, UPDATE
ON InternetComputing_Grades.*
TO internetcomputing_user@localhost
IDENTIFIED BY 'pa55word';

GRANT SELECT
ON InternetComputing_Grades.*
TO internetcomputing_tester@localhost
IDENTIFIED BY 'pa55word';

