CREATE DATABASE IF NOT EXISTS ascot_prospectus
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ascot_prospectus;

CREATE TABLE IF NOT EXISTS students (
  student_id     VARCHAR(20)  NOT NULL PRIMARY KEY,
  full_name      VARCHAR(100) NOT NULL,
  email          VARCHAR(100) NOT NULL,
  block          VARCHAR(20)  NOT NULL,
  password_hash  VARCHAR(255) NOT NULL,            
  specialization ENUM('DD','AP') NULL,            
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS grades (
  student_id  VARCHAR(20) NOT NULL,
  course_code VARCHAR(20) NOT NULL,
  grade       VARCHAR(4)  NOT NULL,                
  updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (student_id, course_code),
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS milestones (
  student_id       VARCHAR(20)  NOT NULL PRIMARY KEY,
  certificate_path VARCHAR(255) NOT NULL,
  award_path       VARCHAR(255) NOT NULL,
  uploaded_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

