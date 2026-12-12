-- ============================================================================
-- Week 6 — 02_SeedData.sql
-- Data contoh untuk StudentRegistrationDB
-- ============================================================================

USE StudentRegistrationDB;
GO

-- Program Studi
INSERT INTO dbo.StudyPrograms (Code, Name) VALUES
('IF',  N'Teknik Informatika'),
('SI',  N'Sistem Informasi'),
('TI',  N'Teknologi Informasi'),
('RKA', N'Rekayasa Kecerdasan Artifisial'),
('RPL', N'Rekayasa Perangkat Lunak');
GO

-- Mata Kuliah
INSERT INTO dbo.Courses (Code, Name, Credits) VALUES
('EF234401', N'Pemrograman Berbasis Kerangka Kerja', 3),
('EF234402', N'Manajemen Basis Data', 3),
('EF234403', N'Pemrograman Web', 3),
('EF234404', N'Jaringan Komputer', 4),
('EF234405', N'Rekayasa Perangkat Lunak', 3);
GO

-- Mahasiswa (NIM 10 digit)
DECLARE @IF  INT = (SELECT ProgramId FROM dbo.StudyPrograms WHERE Code = 'IF');
DECLARE @SI  INT = (SELECT ProgramId FROM dbo.StudyPrograms WHERE Code = 'SI');
DECLARE @TI  INT = (SELECT ProgramId FROM dbo.StudyPrograms WHERE Code = 'TI');
DECLARE @RKA INT = (SELECT ProgramId FROM dbo.StudyPrograms WHERE Code = 'RKA');
DECLARE @RPL INT = (SELECT ProgramId FROM dbo.StudyPrograms WHERE Code = 'RPL');

INSERT INTO dbo.Students (Nim, FullName, Email, Gender, BirthDate, ProgramId) VALUES
('5025241194', N'Bima Novrifa Ananditya', 'bima.ananditya@student.its.ac.id', 'L', '2006-11-12', @IF),
('5025241102', N'Nadia Putri Rahmawati',  'nadia.rahmawati@student.its.ac.id', 'P', '2006-04-18', @IF),
('5026241045', N'Dimas Pratama Nugroho',  'dimas.nugroho@student.its.ac.id',   'L', '2005-09-23', @SI),
('5027241019', N'Aulia Zahra Khairunnisa','aulia.khairunnisa@student.its.ac.id','P', '2006-07-05', @TI),
('5054241008', N'Fajar Rizky Ramadhan',   'fajar.ramadhan@student.its.ac.id',  'L', '2006-01-30', @RKA),
('5053241014', N'Salsabila Dewi Kartika', 'salsabila.kartika@student.its.ac.id','P', '2006-05-14', @RPL);
GO

-- Pendaftaran Mata Kuliah (KRS)
DECLARE @S1 INT = (SELECT StudentId FROM dbo.Students WHERE Nim = '5025241194');
DECLARE @S2 INT = (SELECT StudentId FROM dbo.Students WHERE Nim = '5025241102');
DECLARE @S3 INT = (SELECT StudentId FROM dbo.Students WHERE Nim = '5026241045');
DECLARE @S4 INT = (SELECT StudentId FROM dbo.Students WHERE Nim = '5027241019');
DECLARE @S5 INT = (SELECT StudentId FROM dbo.Students WHERE Nim = '5054241008');

DECLARE @C1 INT = (SELECT CourseId FROM dbo.Courses WHERE Code = 'EF234401');
DECLARE @C2 INT = (SELECT CourseId FROM dbo.Courses WHERE Code = 'EF234402');
DECLARE @C3 INT = (SELECT CourseId FROM dbo.Courses WHERE Code = 'EF234403');
DECLARE @C4 INT = (SELECT CourseId FROM dbo.Courses WHERE Code = 'EF234404');
DECLARE @C5 INT = (SELECT CourseId FROM dbo.Courses WHERE Code = 'EF234405');

INSERT INTO dbo.Registrations (StudentId, CourseId, Semester) VALUES
(@S1, @C1, '2025/2026 Genap'),
(@S1, @C2, '2025/2026 Genap'),
(@S1, @C5, '2025/2026 Genap'),
(@S2, @C1, '2025/2026 Genap'),
(@S2, @C3, '2025/2026 Genap'),
(@S3, @C2, '2025/2026 Genap'),
(@S3, @C3, '2025/2026 Genap'),
(@S4, @C4, '2025/2026 Genap'),
(@S5, @C1, '2025/2026 Genap'),
(@S5, @C5, '2025/2026 Genap');
GO
