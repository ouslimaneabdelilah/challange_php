CREATE DATABASE User_db;
CREATE TABLE USER_test (
	id int PRIMARY KEY AUTO_INCREMENT ,
    email varchar(255) UNIQUE NOT null,
	name varchar(60) not null,
	password varchar(60)
)
