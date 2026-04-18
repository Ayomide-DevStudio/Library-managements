CREATE TABLE admin (
    id int NOT NULL AUTO_INCREMENT,
    staff_id varchar(25),
    name varchar(255),
    email varchar(255),
    password varchar(255),
    status varchar(255), active 
    logged_in varchar(255),
    createdON timestamp DEFAULT NULL,
    PRIMARY KEY (id)
);
CREATE TABLE pdf_DATA(
    id int(50) NOT NULL AUTO_INCREMENT,
    bookname varchar(225) NOT NULL,
    authorname varchar(225) NOT NULL,
    course LONGBLOB NOT NULL,
    createdON timestamp DEFAULT NULL,
    PRIMARY KEY (id)
);
CREATE TABLE book_library(
    id int(50) NOT NULL AUTO_INCREMENT,
    Bookcode int(50) NOT NULL,
    Bookname varchar(225) NOT NULL,
    Authorname varchar(225) NOT NULL,
    Authorname2 varchar(225) NOT NULL,
    Course varchar(225) NOT NULL,
    Tags varchar(225) NOT NULL,
    createdON timestamp DEFAULT NULL,
    PRIMARY KEY (id)
);
--general
CREATE TABLE secret(
    id int NOT NULL AUTO_INCREMENT,
    name varchar(255),
    email varchar(255),
    secret_question varchar(255),
    user_Type varchar(255),
    createdON timestamp DEFAULT NULL,
    PRIMARY KEY (id)
);
-- student
CREATE TABLE user_table (
    id int NOT NULL AUTO_INCREMENT,
    student_id varchar(25),
    name varchar(255),
    email varchar(255),
    password varchar(255),
    status varchar(255), active 
    logged_in varchar(255),
    createdON timestamp DEFAULT NULL,
    PRIMARY KEY (id)
);
CREATE TABLE booklist(
    id int NOT NULL AUTO_INCREMENT,
    name varchar(255),
    email varchar(255),
    book_name varchar(255),
    createdON timestamp,
    PRIMARY KEY (id)
);
--to delete
DELETE FROM carted_books WHERE added_on < '2024-10-04 12:00:00';
DELETE FROM carted_books WHERE added_on > '2024-10-04 12:00:00';