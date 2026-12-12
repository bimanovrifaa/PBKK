-- ============================================================================
-- Week 6 — 01_CreateDatabase.sql
-- Membuat database StudentRegistrationDB dan skema relasional lengkap:
-- StudyPrograms (1) -> (*) Students (1) -> (*) Registrations (*) <- (1) Courses
-- Target Server: .\SQLEXPRESS (atau (localdb)\MSSQLLocalDB)
-- ============================================================================

IF DB_ID(N'StudentRegistrationDB') IS NULL
BEGIN
    CREATE DATABASE StudentRegistrationDB;
END
GO

USE StudentRegistrationDB;
GO

-- Hapus tabel jika sudah ada (urutan anak -> induk agar aman terhadap FK)
IF OBJECT_ID(N'dbo.Registrations', N'U') IS NOT NULL DROP TABLE dbo.Registrations;
IF OBJECT_ID(N'dbo.Students', N'U')      IS NOT NULL DROP TABLE dbo.Students;
IF OBJECT_ID(N'dbo.Courses', N'U')       IS NOT NULL DROP TABLE dbo.Courses;
IF OBJECT_ID(N'dbo.StudyPrograms', N'U') IS NOT NULL DROP TABLE dbo.StudyPrograms;
GO

-- 1. Tabel Program Studi
CREATE TABLE dbo.StudyPrograms
(
    ProgramId INT IDENTITY(1,1) NOT NULL,
    Code      VARCHAR(10)       NOT NULL,
    Name      NVARCHAR(100)     NOT NULL,
    CONSTRAINT PK_StudyPrograms PRIMARY KEY (ProgramId),
    CONSTRAINT UQ_StudyPrograms_Code UNIQUE (Code)
);
GO

-- 2. Tabel Mahasiswa
CREATE TABLE dbo.Students
(
    StudentId INT IDENTITY(1,1) NOT NULL,
    Nim       CHAR(10)          NOT NULL,
    FullName  NVARCHAR(100)     NOT NULL,
    Email     VARCHAR(100)      NOT NULL,
    Gender    CHAR(1)           NOT NULL,
    BirthDate DATE              NOT NULL,
    ProgramId INT               NOT NULL,
    CONSTRAINT PK_Students PRIMARY KEY (StudentId),
    CONSTRAINT UQ_Students_Nim UNIQUE (Nim),
    CONSTRAINT UQ_Students_Email UNIQUE (Email),
    CONSTRAINT CK_Students_Gender CHECK (Gender IN ('L', 'P')),
    CONSTRAINT CK_Students_NimDigits CHECK (Nim NOT LIKE '%[^0-9]%'),
    CONSTRAINT FK_Students_StudyPrograms FOREIGN KEY (ProgramId)
        REFERENCES dbo.StudyPrograms(ProgramId)
);
GO

-- 3. Tabel Mata Kuliah
CREATE TABLE dbo.Courses
(
    CourseId INT IDENTITY(1,1) NOT NULL,
    Code     VARCHAR(12)       NOT NULL,
    Name     NVARCHAR(120)     NOT NULL,
    Credits  TINYINT           NOT NULL,
    CONSTRAINT PK_Courses PRIMARY KEY (CourseId),
    CONSTRAINT UQ_Courses_Code UNIQUE (Code),
    CONSTRAINT CK_Courses_Credits CHECK (Credits BETWEEN 1 AND 6)
);
GO

-- 4. Tabel Pendaftaran Mata Kuliah (KRS)
CREATE TABLE dbo.Registrations
(
    RegistrationId INT IDENTITY(1,1) NOT NULL,
    StudentId      INT               NOT NULL,
    CourseId       INT               NOT NULL,
    Semester       VARCHAR(20)       NOT NULL,
    CONSTRAINT PK_Registrations PRIMARY KEY (RegistrationId),
    CONSTRAINT UQ_Registrations_StudentCourseSemester UNIQUE (StudentId, CourseId, Semester),
    CONSTRAINT FK_Registrations_Students FOREIGN KEY (StudentId)
        REFERENCES dbo.Students(StudentId) ON DELETE CASCADE,
    CONSTRAINT FK_Registrations_Courses FOREIGN KEY (CourseId)
        REFERENCES dbo.Courses(CourseId)
);
GO
