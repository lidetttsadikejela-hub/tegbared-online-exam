CREATE DATABASE IF NOT EXISTS tegbared_online_exam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tegbared_online_exam;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    username VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student','teacher','admin') NOT NULL DEFAULT 'student',
    department VARCHAR(120) NULL,
    year_level VARCHAR(30) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_user_email (email)
);

CREATE TABLE IF NOT EXISTS exams (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NULL,
    duration_minutes INT UNSIGNED NOT NULL DEFAULT 60,
    total_marks INT UNSIGNED NOT NULL DEFAULT 0,
    is_published TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_exams_teacher FOREIGN KEY(teacher_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS questions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    exam_id INT UNSIGNED NOT NULL,
    question_text TEXT NOT NULL,
    question_type ENUM('multiple_choice','true_false','short_answer') NOT NULL DEFAULT 'multiple_choice',
    option_a VARCHAR(500) NOT NULL DEFAULT '',
    option_b VARCHAR(500) NOT NULL DEFAULT '',
    option_c VARCHAR(500) NOT NULL DEFAULT '',
    option_d VARCHAR(500) NOT NULL DEFAULT '',
    correct_option ENUM('A','B','C','D') NULL,
    correct_answer TEXT NULL,
    short_answer TEXT NULL,
    marks INT UNSIGNED NOT NULL DEFAULT 1,
    CONSTRAINT fk_questions_exam FOREIGN KEY(exam_id) REFERENCES exams(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS exam_attempts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    exam_id INT UNSIGNED NOT NULL,
    student_id INT UNSIGNED NOT NULL,
    score INT UNSIGNED NOT NULL DEFAULT 0,
    total_marks INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('in_progress','submitted','graded') NOT NULL DEFAULT 'in_progress',
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    submitted_at TIMESTAMP NULL,
    UNIQUE KEY uq_student_exam(exam_id,student_id),
    CONSTRAINT fk_attempts_exam FOREIGN KEY(exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    CONSTRAINT fk_attempts_student FOREIGN KEY(student_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS student_answers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    attempt_id INT UNSIGNED NOT NULL,
    question_id INT UNSIGNED NOT NULL,
    answer_text TEXT NULL,
    selected_option ENUM('A','B','C','D') NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0,
    marks_awarded INT UNSIGNED NOT NULL DEFAULT 0,
    is_graded TINYINT(1) NOT NULL DEFAULT 0,
    UNIQUE KEY uq_attempt_question(attempt_id,question_id),
    CONSTRAINT fk_answers_attempt FOREIGN KEY(attempt_id) REFERENCES exam_attempts(id) ON DELETE CASCADE,
    CONSTRAINT fk_answers_question FOREIGN KEY(question_id) REFERENCES questions(id) ON DELETE CASCADE
);

ALTER TABLE questions MODIFY correct_option ENUM('A','B','C','D') NULL;
ALTER TABLE questions ADD COLUMN IF NOT EXISTS short_answer TEXT NULL;
ALTER TABLE exam_attempts MODIFY status ENUM('in_progress','submitted','graded') NOT NULL DEFAULT 'in_progress';
ALTER TABLE student_answers ADD COLUMN IF NOT EXISTS answer_text TEXT NULL;
ALTER TABLE student_answers ADD COLUMN IF NOT EXISTS marks_awarded INT UNSIGNED NOT NULL DEFAULT 0;
ALTER TABLE student_answers ADD COLUMN IF NOT EXISTS is_graded TINYINT(1) NOT NULL DEFAULT 0;
