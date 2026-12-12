using System.Configuration;
using System.Data;
using Microsoft.Data.SqlClient;
using StudentRegistrationApp.Models;

namespace StudentRegistrationApp.Data;

/// <summary>
/// Akses data ADO.NET murni (SqlConnection, SqlCommand, SqlDataReader).
/// Semua query menggunakan parameter (@nama) untuk mencegah SQL injection,
/// dan seluruh objek koneksi/command/reader dibungkus blok using.
/// </summary>
public class StudentRepository
{
    private readonly string _connectionString;

    public StudentRepository()
    {
        _connectionString = ConfigurationManager.ConnectionStrings["StudentRegistrationDB"]?.ConnectionString
            ?? throw new ConfigurationErrorsException("Connection string 'StudentRegistrationDB' tidak ditemukan di App.config.");
    }

    private SqlConnection OpenConnection()
    {
        var connection = new SqlConnection(_connectionString);
        connection.Open();
        return connection;
    }

    public void TestConnection()
    {
        using SqlConnection _ = OpenConnection();
    }

    public List<StudyProgram> GetPrograms()
    {
        const string sql = "SELECT ProgramId, Code, Name FROM dbo.StudyPrograms ORDER BY Name";
        var programs = new List<StudyProgram>();

        using SqlConnection conn = OpenConnection();
        using var cmd = new SqlCommand(sql, conn);
        using SqlDataReader reader = cmd.ExecuteReader();

        while (reader.Read())
        {
            programs.Add(new StudyProgram(
                reader.GetInt32(0),
                reader.GetString(1),
                reader.GetString(2)));
        }

        return programs;
    }

    public List<Student> GetStudents(string? keyword = null)
    {
        const string sql = @"
            SELECT s.StudentId, s.Nim, s.FullName, s.Email, s.Gender, s.BirthDate, s.ProgramId, p.Name,
                   (SELECT COUNT(*) FROM dbo.Registrations r WHERE r.StudentId = s.StudentId) AS CourseCount
            FROM dbo.Students s
            JOIN dbo.StudyPrograms p ON p.ProgramId = s.ProgramId
            WHERE @keyword IS NULL OR s.Nim LIKE @pattern OR s.FullName LIKE @pattern
            ORDER BY s.Nim";

        string? normalized = string.IsNullOrWhiteSpace(keyword) ? null : keyword.Trim();
        var students = new List<Student>();

        using SqlConnection conn = OpenConnection();
        using var cmd = new SqlCommand(sql, conn);
        cmd.Parameters.Add("@keyword", SqlDbType.NVarChar, 100).Value = (object?)normalized ?? DBNull.Value;
        cmd.Parameters.Add("@pattern", SqlDbType.NVarChar, 120).Value =
            normalized is null ? DBNull.Value : $"%{EscapeLike(normalized)}%";

        using SqlDataReader reader = cmd.ExecuteReader();
        while (reader.Read())
        {
            students.Add(new Student
            {
                StudentId = reader.GetInt32(0),
                Nim = reader.GetString(1).Trim(),
                FullName = reader.GetString(2),
                Email = reader.GetString(3),
                Gender = reader.GetString(4).Trim(),
                BirthDate = reader.GetDateTime(5),
                ProgramId = reader.GetInt32(6),
                ProgramName = reader.GetString(7),
                CourseCount = reader.GetInt32(8)
            });
        }

        return students;
    }

    public void Insert(Student student)
    {
        const string sql = @"
            INSERT INTO dbo.Students (Nim, FullName, Email, Gender, BirthDate, ProgramId)
            VALUES (@nim, @name, @email, @gender, @birth, @program)";

        using SqlConnection conn = OpenConnection();
        using var cmd = new SqlCommand(sql, conn);
        BindStudentParameters(cmd, student);
        cmd.ExecuteNonQuery();
    }

    public bool Update(Student student)
    {
        const string sql = @"
            UPDATE dbo.Students
            SET Nim = @nim, FullName = @name, Email = @email, Gender = @gender,
                BirthDate = @birth, ProgramId = @program
            WHERE StudentId = @id";

        using SqlConnection conn = OpenConnection();
        using var cmd = new SqlCommand(sql, conn);
        BindStudentParameters(cmd, student);
        cmd.Parameters.Add("@id", SqlDbType.Int).Value = student.StudentId;
        return cmd.ExecuteNonQuery() == 1;
    }

    public bool Delete(int studentId)
    {
        using SqlConnection conn = OpenConnection();
        using var cmd = new SqlCommand("DELETE FROM dbo.Students WHERE StudentId = @id", conn);
        cmd.Parameters.Add("@id", SqlDbType.Int).Value = studentId;
        return cmd.ExecuteNonQuery() == 1;
    }

    private static void BindStudentParameters(SqlCommand cmd, Student student)
    {
        cmd.Parameters.Add("@nim", SqlDbType.Char, 10).Value = student.Nim.Trim();
        cmd.Parameters.Add("@name", SqlDbType.NVarChar, 100).Value = student.FullName.Trim();
        cmd.Parameters.Add("@email", SqlDbType.VarChar, 100).Value = student.Email.Trim();
        cmd.Parameters.Add("@gender", SqlDbType.Char, 1).Value = student.Gender;
        cmd.Parameters.Add("@birth", SqlDbType.Date).Value = student.BirthDate.Date;
        cmd.Parameters.Add("@program", SqlDbType.Int).Value = student.ProgramId;
    }

    private static string EscapeLike(string value) =>
        value.Replace("[", "[[]").Replace("%", "[%]").Replace("_", "[_]");

    /// <summary>
    /// Menerjemahkan kode error SQL Server menjadi pesan yang jelas untuk pengguna.
    /// </summary>
    public static string Describe(SqlException ex) => ex.Number switch
    {
        2627 or 2601 when ex.Message.Contains("Email", StringComparison.OrdinalIgnoreCase) =>
            "Email sudah terdaftar oleh mahasiswa lain.",
        2627 or 2601 =>
            "NIM sudah terdaftar di database.",
        547 =>
            "Data melanggar relasi atau constraint database (periksa Program Studi / format NIM / gender).",
        4060 =>
            "Database StudentRegistrationDB belum dibuat. Jalankan Database/01_CreateDatabase.sql terlebih dahulu.",
        -2 or -1 or 2 or 26 or 53 =>
            "Tidak dapat terhubung ke SQL Server. Pastikan service SQL Server Express berjalan dan periksa App.config.",
        _ =>
            $"Kesalahan SQL Server ({ex.Number}): {ex.Message}"
    };
}
