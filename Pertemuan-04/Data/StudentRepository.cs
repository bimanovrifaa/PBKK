using Microsoft.Data.SqlClient;
using StudentManager.Models;

namespace StudentManager.Data;

public class StudentRepository
{
    private readonly string _connectionString =
        @"Server=.\SQLEXPRESS;Database=StudentDB;Trusted_Connection=True;TrustServerCertificate=True;";

    private readonly string _masterConnectionString =
        @"Server=.\SQLEXPRESS;Database=master;Trusted_Connection=True;TrustServerCertificate=True;";

    /// <summary>
    /// Ensures StudentDB, the Students table, and initial sample records exist when SQL Server Express is available.
    /// </summary>
    public void EnsureDatabaseInitialized()
    {
        using (var masterConn = new SqlConnection(_masterConnectionString))
        {
            masterConn.Open();
            const string createDbSql = """
                IF DB_ID(N'StudentDB') IS NULL
                BEGIN
                    CREATE DATABASE StudentDB;
                END
                """;
            using var createDbCmd = new SqlCommand(createDbSql, masterConn);
            createDbCmd.ExecuteNonQuery();
        }

        using var conn = new SqlConnection(_connectionString);
        conn.Open();
        const string createTableSql = """
            IF OBJECT_ID(N'dbo.Students', N'U') IS NULL
            BEGIN
                CREATE TABLE dbo.Students
                (
                    Id INT IDENTITY(1,1) PRIMARY KEY,
                    NIM VARCHAR(20) NOT NULL,
                    Nama VARCHAR(100) NOT NULL,
                    Jurusan VARCHAR(100) NOT NULL,
                    Gender VARCHAR(20) NOT NULL,
                    Email VARCHAR(100) NULL
                );

                INSERT INTO dbo.Students (NIM, Nama, Jurusan, Gender, Email)
                VALUES
                    ('23001', 'Budi Santoso', 'Informatika', 'Laki-laki', 'budi@gmail.com'),
                    ('23002', 'Siti Aminah', 'Sistem Informasi', 'Perempuan', 'siti@gmail.com'),
                    ('23003', 'Andi Wijaya', 'Informatika', 'Laki-laki', 'andi@gmail.com'),
                    ('23004', 'Rina Sari', 'Sistem Informasi', 'Perempuan', 'rina@gmail.com');
            END
            """;
        using var createTableCmd = new SqlCommand(createTableSql, conn);
        createTableCmd.ExecuteNonQuery();
    }

    public List<Student> GetAll()
    {
        var students = new List<Student>();

        using var connection = new SqlConnection(_connectionString);
        const string sql =
            "SELECT Id, NIM, Nama, Jurusan, Gender, Email " +
            "FROM Students ORDER BY Id DESC";

        using var command = new SqlCommand(sql, connection);
        connection.Open();

        using var reader = command.ExecuteReader();
        while (reader.Read())
        {
            students.Add(MapStudent(reader));
        }

        return students;
    }

    public void Insert(Student student)
    {
        using var connection = new SqlConnection(_connectionString);
        const string sql =
            "INSERT INTO Students (NIM, Nama, Jurusan, Gender, Email) " +
            "VALUES (@NIM, @Nama, @Jurusan, @Gender, @Email)";

        using var command = new SqlCommand(sql, connection);
        command.Parameters.AddWithValue("@NIM", student.NIM.Trim());
        command.Parameters.AddWithValue("@Nama", student.Nama.Trim());
        command.Parameters.AddWithValue("@Jurusan", student.Jurusan.Trim());
        command.Parameters.AddWithValue("@Gender", student.Gender.Trim());
        command.Parameters.AddWithValue("@Email", string.IsNullOrWhiteSpace(student.Email) ? DBNull.Value : student.Email.Trim());

        connection.Open();
        command.ExecuteNonQuery();
    }

    public void Update(Student student)
    {
        using var connection = new SqlConnection(_connectionString);
        const string sql =
            "UPDATE Students SET NIM=@NIM, Nama=@Nama, " +
            "Jurusan=@Jurusan, Gender=@Gender, Email=@Email " +
            "WHERE Id=@Id";

        using var command = new SqlCommand(sql, connection);
        command.Parameters.AddWithValue("@Id", student.Id);
        command.Parameters.AddWithValue("@NIM", student.NIM.Trim());
        command.Parameters.AddWithValue("@Nama", student.Nama.Trim());
        command.Parameters.AddWithValue("@Jurusan", student.Jurusan.Trim());
        command.Parameters.AddWithValue("@Gender", student.Gender.Trim());
        command.Parameters.AddWithValue("@Email", string.IsNullOrWhiteSpace(student.Email) ? DBNull.Value : student.Email.Trim());

        connection.Open();
        command.ExecuteNonQuery();
    }

    public void Delete(int id)
    {
        using var connection = new SqlConnection(_connectionString);
        using var command = new SqlCommand("DELETE FROM Students WHERE Id=@Id", connection);
        command.Parameters.AddWithValue("@Id", id);

        connection.Open();
        command.ExecuteNonQuery();
    }

    public List<Student> Search(string keyword)
    {
        var students = new List<Student>();

        using var connection = new SqlConnection(_connectionString);
        const string sql =
            "SELECT Id, NIM, Nama, Jurusan, Gender, Email " +
            "FROM Students WHERE NIM LIKE @Keyword " +
            "OR Nama LIKE @Keyword OR Jurusan LIKE @Keyword " +
            "ORDER BY Id DESC";

        using var command = new SqlCommand(sql, connection);
        command.Parameters.AddWithValue("@Keyword", "%" + keyword.Trim() + "%");

        connection.Open();
        using var reader = command.ExecuteReader();

        while (reader.Read())
        {
            students.Add(MapStudent(reader));
        }

        return students;
    }

    private static Student MapStudent(SqlDataReader reader) => new()
    {
        Id = Convert.ToInt32(reader["Id"]),
        NIM = reader["NIM"].ToString() ?? string.Empty,
        Nama = reader["Nama"].ToString() ?? string.Empty,
        Jurusan = reader["Jurusan"].ToString() ?? string.Empty,
        Gender = reader["Gender"].ToString() ?? string.Empty,
        Email = reader["Email"] == DBNull.Value ? string.Empty : reader["Email"].ToString() ?? string.Empty
    };
}
