-- ============================================================================
-- Week 6 — 03_Queries.sql
-- Contoh query T-SQL: JOIN, agregasi, dan transaksi (INSERT/UPDATE/DELETE)
-- ============================================================================

USE StudentRegistrationDB;
GO

-- 1. JOIN Mahasiswa dengan Program Studi dan jumlah mata kuliah yang diambil
SELECT
    s.Nim,
    s.FullName,
    p.Code AS ProgramCode,
    p.Name AS ProgramName,
    COUNT(r.RegistrationId) AS TotalCourses,
    ISNULL(SUM(c.Credits), 0) AS TotalCredits
FROM dbo.Students s
JOIN dbo.StudyPrograms p ON p.ProgramId = s.ProgramId
LEFT JOIN dbo.Registrations r ON r.StudentId = s.StudentId
LEFT JOIN dbo.Courses c ON c.CourseId = r.CourseId
GROUP BY s.Nim, s.FullName, p.Code, p.Name
ORDER BY s.Nim;
GO

-- 2. Agregasi jumlah mahasiswa per Program Studi
SELECT
    p.Code,
    p.Name AS ProgramName,
    COUNT(s.StudentId) AS StudentCount
FROM dbo.StudyPrograms p
LEFT JOIN dbo.Students s ON s.ProgramId = p.ProgramId
GROUP BY p.Code, p.Name
ORDER BY StudentCount DESC, p.Name;
GO

-- 3. Contoh Transaksi (INSERT -> UPDATE -> DELETE dengan ROLLBACK agar data tetap bersih)
BEGIN TRY
    BEGIN TRANSACTION;

    DECLARE @ProdiId INT = (SELECT TOP 1 ProgramId FROM dbo.StudyPrograms WHERE Code = 'IF');

    INSERT INTO dbo.Students (Nim, FullName, Email, Gender, BirthDate, ProgramId)
    VALUES ('5025249999', N'Mahasiswa Uji Transaksi', 'uji.transaksi@student.its.ac.id', 'L', '2006-02-10', @ProdiId);

    UPDATE dbo.Students
    SET FullName = N'Mahasiswa Uji Transaksi (Updated)'
    WHERE Nim = '5025249999';

    DELETE FROM dbo.Students
    WHERE Nim = '5025249999';

    COMMIT TRANSACTION;
    PRINT N'Transaksi CRUD berhasil dijalankan.';
END TRY
BEGIN CATCH
    IF @@TRANCOUNT > 0 ROLLBACK TRANSACTION;
    THROW;
END CATCH;
GO
