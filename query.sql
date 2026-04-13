CREATE DATABASE IF NOT EXISTS `pweb-modul-6`;

USE `pweb-modul-6`;

CREATE TABLE `users` (
  `id`       INT(20)      NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(20)  NOT NULL,
  `password` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
);

INSERT INTO users (username, password) VALUES ('admin', MD5('admin123'));