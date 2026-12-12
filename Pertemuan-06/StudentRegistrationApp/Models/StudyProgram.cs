namespace StudentRegistrationApp.Models;

public sealed record StudyProgram(int ProgramId, string Code, string Name)
{
    public string DisplayName => $"{Code} — {Name}";
    public override string ToString() => DisplayName;
}
