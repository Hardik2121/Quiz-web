-- ==========================================
-- FULL DATABASE FOR FWD QUIZ APPLICATION
-- ==========================================

DROP DATABASE IF EXISTS quiz_db;
CREATE DATABASE quiz_db;
USE quiz_db;

-- ==========================================
-- 1) STUDENTS TABLE
-- ==========================================
CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  student_id VARCHAR(30) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL
);

-- ==========================================
-- 2) QUESTIONS TABLE
-- ==========================================
CREATE TABLE questions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category VARCHAR(20) NOT NULL,
  question_text TEXT NOT NULL,
  option_a VARCHAR(255) NOT NULL,
  option_b VARCHAR(255) NOT NULL,
  option_c VARCHAR(255) NOT NULL,
  option_d VARCHAR(255) NOT NULL,
  correct_option ENUM('A','B','C','D') NOT NULL
);

-- ==========================================
-- 3) RESULTS TABLE (One Row Per Student)
-- ==========================================
CREATE TABLE results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id VARCHAR(30) NOT NULL UNIQUE,
  web_score INT DEFAULT NULL,
  web_total INT DEFAULT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ==========================================
-- 4) INSERT 25 QUESTIONS (5 HTML + 20 PHP)
-- ==========================================

INSERT INTO questions (category, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES

-- ===== 5 HTML QUESTIONS =====
('web','What does HTML stand for?','HyperText Markup Language','HighText Machine Language','Hyper Tool Multi Language','Hyper Transfer Markup Language','A'),
('web','Which HTML tag is used to create a hyperlink?','<a>','<link>','<href>','<url>','A'),
('web','Which HTML tag is used to insert an image?','<image>','<img>','<pic>','<src>','B'),
('web','Which HTML tag is used to create a form?','<form>','<input>','<fieldset>','<label>','A'),
('web','Which tag defines the largest heading?','<h6>','<h1>','<heading>','<head>','B'),

-- ===== 20 PHP QUESTIONS =====
('web','What does PHP stand for?','Personal Home Page','Private Home Page','Preprocessor Home Page','Programming Hypertext Page','A'),
('web','PHP is a ______ language.','Client-side','Server-side','Markup','Database','B'),
('web','Which symbol is used to declare variables in PHP?','#','$','@','&','B'),
('web','Which function is used to output text in PHP?','echo','print_r','write','printf','A'),
('web','Which superglobal is used to collect form data (POST)?','$_GET','$_POST','$_FORM','$_DATA','B'),
('web','Which superglobal is used to collect form data (GET)?','$_POST','$_GET','$_FORM','$_DATA','B'),
('web','Which function is used to start a session?','session_create()','session_begin()','session_start()','start_session()','C'),
('web','Which function connects MySQL in PHP?','mysql_connect()','mysqli_connect()','connect_db()','db_connect()','B'),
('web','Which keyword is used for conditional statement?','loop','if','switch','check','B'),
('web','Which loop is used when number of iterations is known?','while','foreach','for','loop','C'),
('web','Which loop is best for arrays?','for','while','foreach','loop','C'),
('web','Which function counts elements in array?','count()','size()','length()','total()','A'),
('web','Which operator is used for comparison?','=','==','===','Both B and C','D'),
('web','Which operator is used for concatenation?','+','.','&','concat','B'),
('web','Which function includes another PHP file?','include()','import()','require_file()','attach()','A'),
('web','Which function stops script execution?','stop()','end()','exit()','break()','C'),
('web','Which function redirects to another page?','redirect()','header()','location()','go()','B'),
('web','Which function checks if variable is set?','check()','isset()','set()','exists()','B'),
('web','Which function removes whitespace from string?','strip()','trim()','clean()','remove()','B'),
('web','Which function gets length of string?','strlen()','length()','count()','size()','A');
