namespace StudentRegistrationApp.Models;

public class Student
{
    public int StudentId { get; set; }
    public string Nim { get; set; } = string.Empty;
    public string FullName { get; set; } = string.Empty;
    public string Email { get; set; } = string.Empty;
    public string Gender { get; set; } = "L";
    public DateTime BirthDate { get; set; } = new(2006, 1, 1);
    public int ProgramId { get; set; }
    public string ProgramName { get; set; } = string.Empty;
    public int CourseCount { get; set; }

    public string GenderDisplay => Gender == "L" ? "Laki-laki" : "Perempuan";
    public string BirthDateDisplay => BirthDate.ToString("yyyy-MM-dd");
    public string CourseCountBadge => $"{CourseCount} MK";
}
