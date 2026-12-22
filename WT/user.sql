CREATE DATABASE IF NOT EXISTS wtb;
USE wtb;

CREATE TABLE IF NOT EXISTS seller (
  id int NOT NULL AUTO_INCREMENT,
  userid varchar(15) NOT NULL,
  password varchar(255) NOT NULL,
  owner_name varchar(255) NOT NULL,
  shop_name varchar(255) NOT NULL,
  shop_type varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  phone varchar(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY (userid),
  UNIQUE KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE IF NOT EXISTS product (
  id int NOT NULL AUTO_INCREMENT,
  seller_id int NOT NULL,
  name varchar(100) NOT NULL,
  category varchar(50) NOT NULL,
  price decimal(10,2) NOT NULL,
  quantity int NOT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (seller_id) REFERENCES seller(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
