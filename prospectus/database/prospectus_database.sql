CREATE DATABASE IF NOT EXISTS ascot_prospectus
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ascot_prospectus;


CREATE TABLE students (
  student_id      VARCHAR(20)  NOT NULL PRIMARY KEY,     
  full_name       VARCHAR(150) NOT NULL,
  block           VARCHAR(20)  NOT NULL DEFAULT 'ACT 2C',
  email           VARCHAR(150) UNIQUE,
  password_hash   VARCHAR(255) NOT NULL,                  
  specialization  ENUM('DD','AP') NULL,                   
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE courses (
  course_code     VARCHAR(20)  NOT NULL PRIMARY KEY,
  title           VARCHAR(150) NOT NULL,
  units           DECIMAL(3,1) NOT NULL,
  year_level      TINYINT      NOT NULL,                  -- 1–4
  term            ENUM('1st Semester','2nd Semester','Summer') NOT NULL,
  track           ENUM('COMMON','DD','AP') NOT NULL DEFAULT 'COMMON',
  prerequisite    VARCHAR(20)  NULL,                       -- course_code or NULL
  FOREIGN KEY (prerequisite) REFERENCES courses(course_code)
) ENGINE=InnoDB;

CREATE TABLE grades (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  student_id      VARCHAR(20) NOT NULL,
  course_code     VARCHAR(20) NOT NULL,
  grade           VARCHAR(5)  NOT NULL,   -- e.g. '1.00', '2.25', 'INC', 'DRP', '5.00'
  recorded_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_student_course (student_id, course_code),
  FOREIGN KEY (student_id)  REFERENCES students(student_id) ON DELETE CASCADE,
  FOREIGN KEY (course_code) REFERENCES courses(course_code) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE milestones (
  student_id        VARCHAR(20) NOT NULL PRIMARY KEY,
  certificate_path  VARCHAR(255) NOT NULL,   
  award_path        VARCHAR(255) NOT NULL,   
  specialization    ENUM('DD','AP') NOT NULL,
  completed_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('CC100','Introduction to Computing',3,1,'1st Semester','COMMON',NULL),
('CC101','Programming 1',3,1,'1st Semester','COMMON',NULL),
('IM101','Fundamentals of Database Systems',3,1,'1st Semester','COMMON',NULL),
('GE5','Purposive Communication',3,1,'1st Semester','COMMON',NULL),
('GE1','Understanding the Self',3,1,'1st Semester','COMMON',NULL),
('GE4','Mathematics in the Modern World',3,1,'1st Semester','COMMON',NULL),
('PE1','Self-Testing Activities',2,1,'1st Semester','COMMON',NULL),
('NSTP100','National Service Training Program 1',3,1,'1st Semester','COMMON',NULL);

-- Year 1, 2nd Semester
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('CC102','Programming 2',3,1,'2nd Semester','COMMON','CC101'),
('ITSYS101','Introduction to IT Systems',3,1,'2nd Semester','COMMON','CC100'),
('CC103','Data Structures and Algorithms',3,1,'2nd Semester','COMMON','CC101'),
('GE2','Readings in Philippine History',3,1,'2nd Semester','COMMON',NULL),
('GE6','Art Appreciation',3,1,'2nd Semester','COMMON',NULL),
('GE3','The Contemporary World',3,1,'2nd Semester','COMMON',NULL),
('GE10','Kontekswalisadong Komunikasyon sa Filipino',3,1,'2nd Semester','COMMON',NULL),
('PE2','Rhythmic Activities',2,1,'2nd Semester','COMMON',NULL),
('NSTP101','National Service Training Program 2',3,1,'2nd Semester','COMMON',NULL);

-- Year 2, 1st Semester
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('NET101','Networking 1',3,2,'1st Semester','COMMON','CC100'),
('DP101','Desktop Publishing',3,2,'1st Semester','COMMON','CC102'),
('ITSYS102','Web and Multimedia Systems',3,2,'1st Semester','COMMON','ITSYS101'),
('CC104','Information Management',3,2,'1st Semester','COMMON','CC103'),
('GE8','Ethics',3,2,'1st Semester','COMMON',NULL),
('GE7','Science, Technology & Society',3,2,'1st Semester','COMMON',NULL),
('GE9','Life and Works of Rizal',3,2,'1st Semester','COMMON',NULL),
('PE3','Individual and Dual Sports',2,2,'1st Semester','COMMON',NULL);

-- Year 2, 2nd Semester
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('CC105','Application Developments and Emerging Technologies',3,2,'2nd Semester','COMMON','CC102'),
('MS101','Discrete Mathematics',3,2,'2nd Semester','COMMON','GE4'),
('NET102','Networking 2',3,2,'2nd Semester','COMMON','NET101'),
('VD100','Introduction to Visual Design',3,2,'2nd Semester','COMMON','DP101'),
('HCI101','Introduction to Human Computer Interaction',3,2,'2nd Semester','COMMON','CC102'),
('GE11','Filipino sa Iba\'t-Ibang Disiplina',3,2,'2nd Semester','COMMON',NULL),
('GE14','Philippine Popular Culture',3,2,'2nd Semester','COMMON',NULL),
('PE4','Team Sports',2,2,'2nd Semester','COMMON',NULL);

-- Year 3, 1st Semester (shared courses)
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('IAS101','Information Assurance and Security',3,3,'1st Semester','COMMON','CC100'),
('MS102','Quantitative Methods',3,3,'1st Semester','COMMON','CC100'),
('ITTrends100','Current Trends in IT',3,3,'1st Semester','COMMON',NULL),
('SA101','System Administration and Maintenance',3,3,'1st Semester','COMMON','ITSYS102'),
('MST100','Mathematics and Statistics for IT',3,3,'1st Semester','COMMON','MS101'),
('VD101','Reading Visual Arts',3,3,'1st Semester','COMMON',NULL);

-- Year 3, 1st Semester electives (track-specific)
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('ITElec1A','Fundamentals of Video Production',3,3,'1st Semester','DD',NULL),
('ITElec1','Agile Programming',3,3,'1st Semester','AP',NULL);

-- Year 3, 2nd Semester (shared courses)
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('IPT101','Integrative Programming Technologies',3,3,'2nd Semester','COMMON','CC100'),
('PT101','Platform Technologies',3,3,'2nd Semester','COMMON','CC103'),
('PROG3','Object Oriented Programming',3,3,'2nd Semester','COMMON','CC102'),
('TECH101','Technical and Professional Communications',3,3,'2nd Semester','COMMON','GE5'),
('ITBusi101','IT Business Ventures',3,3,'2nd Semester','COMMON','CC105'),
('GE17','People and the Earth\'s Ecosystem',3,3,'2nd Semester','COMMON',NULL);

-- Year 3, 2nd Semester electives (track-specific)
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('ITElec2A','Fundamentals of Digital Sound Production',3,3,'2nd Semester','DD',NULL),
('ITElec3A','Video Processing',3,3,'2nd Semester','DD',NULL),
('ITElec2','Open-Source Computing',3,3,'2nd Semester','AP',NULL),
('ITElec3','Web Systems and Technologies',3,3,'2nd Semester','AP',NULL);

-- Year 3, Summer (shared)
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('MS103','Big Data',3,3,'Summer','COMMON','MS102'),
('CAP101','Capstone Project and Research 1',3,3,'Summer','COMMON',NULL);

-- Year 4, 1st Semester (shared courses)
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('CAP102','Capstone Project and Research 2',3,4,'1st Semester','COMMON','CAP101'),
('SP101','Social and Professional Issues in IT',3,4,'1st Semester','COMMON','GE8'),
('IAS102','Cybersecurity',3,4,'1st Semester','COMMON','IAS101'),
('ITEngl100','English for IT',3,4,'1st Semester','COMMON','TECH101');

-- Year 4, 1st Semester electives (track-specific)
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('ITElec4A','Image Processing',3,4,'1st Semester','DD',NULL),
('ITElec5A','Organic Modeling',3,4,'1st Semester','DD',NULL),
('ITElec4','Mobile and Wireless Computing',3,4,'1st Semester','AP',NULL),
('ITElec5','Game Development',3,4,'1st Semester','AP',NULL);

-- Year 4, 2nd Semester (shared)
INSERT INTO courses (course_code,title,units,year_level,term,track,prerequisite) VALUES
('Prac101','Practicum',6,4,'2nd Semester','COMMON',NULL);

CREATE VIEW student_gwa AS
SELECT
  g.student_id,
  ROUND(SUM(c.units * g.grade) / SUM(c.units), 2) AS gwa
FROM grades g
JOIN courses c ON c.course_code = g.course_code
WHERE g.grade REGEXP '^[0-9]+\\.[0-9]+$'
GROUP BY g.student_id;

CREATE VIEW year2_completion AS
SELECT
  s.student_id,
  COUNT(c.course_code) AS required_courses,
  COUNT(g.id) AS recorded_grades,
  (COUNT(c.course_code) = COUNT(g.id)) AS year2_complete
FROM students s
JOIN courses c ON c.year_level IN (1,2) AND c.track='COMMON'
LEFT JOIN grades g ON g.student_id = s.student_id AND g.course_code = c.course_code
GROUP BY s.student_id;
