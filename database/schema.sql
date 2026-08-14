-- =========================================================================
-- AI-Based Job Portal with Smart Recommendation System
-- Database: job_portal_db
-- Engine: InnoDB | Charset: utf8mb4
-- =========================================================================

DROP DATABASE IF EXISTS job_portal_db;
CREATE DATABASE job_portal_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE job_portal_db;

-- -------------------------------------------------------------------------
-- Admin
-- -------------------------------------------------------------------------
CREATE TABLE Admin (
    Admin_ID    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Username    VARCHAR(50)  NOT NULL UNIQUE,
    Password    VARCHAR(255) NOT NULL,
    Created_At  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------------------------
-- Job_Seeker
-- -------------------------------------------------------------------------
CREATE TABLE Job_Seeker (
    User_ID             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Name                VARCHAR(100)  NOT NULL,
    Email               VARCHAR(150)  NOT NULL UNIQUE,
    Mobile              VARCHAR(15)   NOT NULL,
    Password            VARCHAR(255)  NOT NULL,
    Qualification       VARCHAR(150)  DEFAULT NULL,
    Experience          DECIMAL(4,1)  NOT NULL DEFAULT 0.0 COMMENT 'Years of experience',
    Skills              TEXT          DEFAULT NULL COMMENT 'Comma-separated skill list',
    Preferred_Location  VARCHAR(100)  DEFAULT NULL,
    Resume_Path         VARCHAR(255)  DEFAULT NULL COMMENT 'Relative path under public/uploads/resumes',
    Status              ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    Created_At          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Updated_At          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_job_seeker_location (Preferred_Location),
    INDEX idx_job_seeker_qualification (Qualification)
) ENGINE=InnoDB;

-- -------------------------------------------------------------------------
-- Recruiter
-- -------------------------------------------------------------------------
CREATE TABLE Recruiter (
    Recruiter_ID   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Company_Name   VARCHAR(150)  NOT NULL,
    HR_Name        VARCHAR(100)  NOT NULL,
    Email          VARCHAR(150)  NOT NULL UNIQUE,
    Password       VARCHAR(255)  NOT NULL,
    Mobile         VARCHAR(15)   NOT NULL,
    Address        VARCHAR(255)  DEFAULT NULL,
    Status         ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    Created_At     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Updated_At     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_recruiter_status (Status)
) ENGINE=InnoDB;

-- -------------------------------------------------------------------------
-- Job_Details
-- -------------------------------------------------------------------------
CREATE TABLE Job_Details (
    Job_ID            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Recruiter_ID      INT UNSIGNED  NOT NULL,
    Job_Title         VARCHAR(150)  NOT NULL,
    Required_Skills   TEXT          NOT NULL COMMENT 'Comma-separated skill list',
    Qualification     VARCHAR(150)  DEFAULT NULL,
    Experience        DECIMAL(4,1)  NOT NULL DEFAULT 0.0 COMMENT 'Minimum years required',
    Salary            DECIMAL(12,2) DEFAULT NULL,
    Location          VARCHAR(100)  NOT NULL,
    Description       TEXT          DEFAULT NULL,
    Status             ENUM('Open','Closed') NOT NULL DEFAULT 'Open',
    Created_At        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Updated_At        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_job_recruiter FOREIGN KEY (Recruiter_ID)
        REFERENCES Recruiter(Recruiter_ID) ON DELETE CASCADE,
    INDEX idx_job_location (Location),
    INDEX idx_job_status (Status),
    INDEX idx_job_recruiter (Recruiter_ID),
    FULLTEXT INDEX ft_job_title_skills (Job_Title, Required_Skills)
) ENGINE=InnoDB;

-- -------------------------------------------------------------------------
-- Job_Applications
-- -------------------------------------------------------------------------
CREATE TABLE Job_Applications (
    Application_ID  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    User_ID         INT UNSIGNED NOT NULL,
    Job_ID          INT UNSIGNED NOT NULL,
    Apply_Date      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Status          ENUM('Applied','Shortlisted','Rejected','Selected') NOT NULL DEFAULT 'Applied',
    CONSTRAINT fk_application_user FOREIGN KEY (User_ID)
        REFERENCES Job_Seeker(User_ID) ON DELETE CASCADE,
    CONSTRAINT fk_application_job FOREIGN KEY (Job_ID)
        REFERENCES Job_Details(Job_ID) ON DELETE CASCADE,
    UNIQUE KEY uq_user_job_application (User_ID, Job_ID),
    INDEX idx_application_status (Status)
) ENGINE=InnoDB;

-- -------------------------------------------------------------------------
-- Recommendations (cached AI match scores for fast dashboard rendering)
-- -------------------------------------------------------------------------
CREATE TABLE Recommendations (
    Recommendation_ID  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    User_ID            INT UNSIGNED NOT NULL,
    Job_ID             INT UNSIGNED NOT NULL,
    Match_Score        DECIMAL(5,2) NOT NULL COMMENT 'Weighted fit percentage 0-100',
    Generated_At       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_recommendation_user FOREIGN KEY (User_ID)
        REFERENCES Job_Seeker(User_ID) ON DELETE CASCADE,
    CONSTRAINT fk_recommendation_job FOREIGN KEY (Job_ID)
        REFERENCES Job_Details(Job_ID) ON DELETE CASCADE,
    UNIQUE KEY uq_user_job_recommendation (User_ID, Job_ID),
    INDEX idx_recommendation_score (Match_Score)
) ENGINE=InnoDB;

-- -------------------------------------------------------------------------
-- Login_Attempts (DB-backed login throttling, keyed by client IP)
-- -------------------------------------------------------------------------
CREATE TABLE Login_Attempts (
    Attempt_ID    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Ip_Address    VARCHAR(45) NOT NULL COMMENT 'IPv4 or IPv6',
    Attempted_At  TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_attempts_ip_time (Ip_Address, Attempted_At)
) ENGINE=InnoDB;

-- =========================================================================
-- Seed Data
-- All seeded accounts share the plaintext password: password
-- Hash below is the official PHP documentation example for
-- password_hash('password', PASSWORD_DEFAULT) — verified with password_verify().
-- Change these credentials before any non-local use.
-- =========================================================================
SET @seed_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

INSERT INTO Admin (Username, Password) VALUES
    ('admin', @seed_hash);

INSERT INTO Job_Seeker (Name, Email, Mobile, Password, Qualification, Experience, Skills, Preferred_Location, Resume_Path) VALUES
    ('Riya Sharma',  'riya.sharma@example.com',  '9876543210', @seed_hash, 'B.Tech Computer Science', 2.5, 'PHP,MySQL,JavaScript,Bootstrap', 'Ahmedabad', NULL),
    ('Aman Verma',   'aman.verma@example.com',   '9876543211', @seed_hash, 'MCA',                      4.0, 'Java,Spring Boot,SQL',           'Pune',      NULL),
    ('Priya Patel',  'priya.patel@example.com',  '9876543212', @seed_hash, 'B.Sc IT',                  0.6, 'HTML,CSS,JavaScript,React',      'Surat',     NULL);

INSERT INTO Recruiter (Company_Name, HR_Name, Email, Password, Mobile, Address, Status) VALUES
    ('TechNova Solutions', 'Karan Mehta',   'hr@technova.example.com',  @seed_hash, '9998887770', 'SG Highway, Ahmedabad', 'Approved'),
    ('BrightWorks IT',     'Sneha Rao',     'hr@brightworks.example.com', @seed_hash, '9998887771', 'Baner, Pune',           'Approved'),
    ('NextGen Systems',    'Farhan Sheikh', 'hr@nextgen.example.com',   @seed_hash, '9998887772', 'Adajan, Surat',         'Pending');

INSERT INTO Job_Details (Recruiter_ID, Job_Title, Required_Skills, Qualification, Experience, Salary, Location, Description, Status) VALUES
    (1, 'PHP Backend Developer', 'PHP,MySQL,JavaScript,Bootstrap', 'B.Tech Computer Science', 2.0, 600000.00, 'Ahmedabad', 'Build and maintain PHP-based backend services.', 'Open'),
    (2, 'Java Developer',        'Java,Spring Boot,SQL',           'MCA',                      3.0, 800000.00, 'Pune',      'Develop enterprise Java applications.',          'Open'),
    (1, 'Frontend Developer',    'HTML,CSS,JavaScript,React',      'B.Sc IT',                  0.0, 450000.00, 'Ahmedabad', 'Build responsive user interfaces.',              'Open');

INSERT INTO Job_Applications (User_ID, Job_ID, Status) VALUES
    (1, 1, 'Applied'),
    (3, 3, 'Applied');

INSERT INTO Recommendations (User_ID, Job_ID, Match_Score) VALUES
    (1, 1, 92.50),
    (2, 2, 88.00),
    (3, 3, 95.00);
