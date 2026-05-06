CREATE DATABASE IF NOT EXISTS complaint_system;
USE complaint_system;

DROP TABLE IF EXISTS complaint_attachments, complaint_history, assignments, feedback, complaints, area_spots, areas, wards, complaint_categories, users, roles, status_master;

CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE complaint_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  is_active TINYINT DEFAULT 1
);

CREATE TABLE wards (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);
CREATE TABLE areas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ward_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  FOREIGN KEY (ward_id) REFERENCES wards(id)
);
CREATE TABLE area_spots (
  id INT AUTO_INCREMENT PRIMARY KEY,
  area_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  FOREIGN KEY (area_id) REFERENCES areas(id)
);

CREATE TABLE status_master (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE complaints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  complaint_code VARCHAR(30) NOT NULL UNIQUE,
  user_id INT NOT NULL,
  category_id INT NOT NULL,
  ward_id INT NOT NULL,
  area_id INT NOT NULL,
  spot_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  exact_location VARCHAR(255),
  priority ENUM('Low','Medium','High') DEFAULT 'Medium',
  status_id INT NOT NULL,
  is_repeated TINYINT DEFAULT 0,
  initial_response_due DATETIME NOT NULL,
  resolution_due DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES complaint_categories(id),
  FOREIGN KEY (ward_id) REFERENCES wards(id),
  FOREIGN KEY (area_id) REFERENCES areas(id),
  FOREIGN KEY (spot_id) REFERENCES area_spots(id),
  FOREIGN KEY (status_id) REFERENCES status_master(id)
);

CREATE TABLE complaint_attachments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  complaint_id INT NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  attachment_type ENUM('complaint_proof','action_proof') NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (complaint_id) REFERENCES complaints(id)
);

CREATE TABLE assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  complaint_id INT NOT NULL,
  staff_id INT NOT NULL,
  assigned_by INT NOT NULL,
  assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (complaint_id) REFERENCES complaints(id),
  FOREIGN KEY (staff_id) REFERENCES users(id),
  FOREIGN KEY (assigned_by) REFERENCES users(id)
);

CREATE TABLE complaint_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  complaint_id INT NOT NULL,
  status_id INT NOT NULL,
  updated_by INT NOT NULL,
  remark TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (complaint_id) REFERENCES complaints(id),
  FOREIGN KEY (status_id) REFERENCES status_master(id),
  FOREIGN KEY (updated_by) REFERENCES users(id)
);

CREATE TABLE feedback (
  id INT AUTO_INCREMENT PRIMARY KEY,
  complaint_id INT NOT NULL,
  rating INT CHECK (rating BETWEEN 1 AND 5),
  comment TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (complaint_id) REFERENCES complaints(id)
);

INSERT INTO roles(name) VALUES ('user'),('staff'),('admin');
INSERT INTO status_master(name) VALUES ('Submitted'),('Verified'),('Assigned'),('In Progress'),('Resolved'),('Closed'),('Reopened'),('Escalated');

-- Password for all demo users: 123456
INSERT INTO users(name,email,password,role_id) VALUES
('Chirag User','user@gmail.com','$2y$10$xF2GIHDIXYcArPrLTQv72uu.7xzSdQmR9VGUYsdGUdBYj7Xn29sOG',1),
('Road Staff','staff@gmail.com','$2y$10$xF2GIHDIXYcArPrLTQv72uu.7xzSdQmR9VGUYsdGUdBYj7Xn29sOG',2),
('Supervisor Admin','admin@gmail.com','$2y$10$xF2GIHDIXYcArPrLTQv72uu.7xzSdQmR9VGUYsdGUdBYj7Xn29sOG',3);

INSERT INTO complaint_categories(name) VALUES
('Pothole on road'),('Broken pathway tiles'),('Water logging on road'),('Damaged speed breaker'),('Uneven surface');

INSERT INTO wards(name) VALUES ('Ward A'),('Ward B'),('Ward C');
INSERT INTO areas(ward_id,name) VALUES (1,'Main Gate Area'),(1,'Academic Block Road'),(2,'Hostel Road'),(2,'Parking Area'),(3,'Library Pathway');
INSERT INTO area_spots(area_id,name) VALUES
(1,'Entry Road'),(1,'Security Cabin Side'),(2,'Block A Front'),(2,'Workshop Side'),(3,'Boys Hostel Gate'),(4,'Two Wheeler Parking'),(5,'Library Entrance');
