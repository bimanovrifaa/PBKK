using System.Configuration;
using System.Net.Mail;
using System.Text.RegularExpressions;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Input;
using System.Windows.Media;
using Microsoft.Data.SqlClient;
using StudentRegistrationApp.Data;
using StudentRegistrationApp.Models;

namespace StudentRegistrationApp;

public partial class MainWindow : Window
{
    private static readonly Regex NimRegex = new(@"^\d{10}$", RegexOptions.Compiled);

    private StudentRepository? _repository;
    private int? _editingStudentId;
    private int _programCount;

    public MainWindow()
    {
        InitializeComponent();
        GenderComboBox.SelectedIndex = 0;
        BirthDatePicker.SelectedDate = new DateTime(2006, 1, 1);
    }

    private void Window_Loaded(object sender, RoutedEventArgs e)
    {
        InitializeDatabaseAndLoad();
    }

    private void InitializeDatabaseAndLoad()
    {
        LoadingBar.Visibility = Visibility.Visible;
        HideGlobalError();
        HideFormBanners();

        try
        {
            _repository = new StudentRepository();
            _repository.TestConnection();

            List<StudyProgram> programs = _repository.GetPrograms();
            _programCount = programs.Count;
            ProgramComboBox.ItemsSource = programs;
            if (programs.Count > 0 && ProgramComboBox.SelectedIndex < 0)
            {
                ProgramComboBox.SelectedIndex = 0;
            }

            SetConnectedState(true);
            LoadStudents(SearchTextBox.Text);
        }
        catch (SqlException ex)
        {
            SetConnectedState(false);
            ShowGlobalError(StudentRepository.Describe(ex));
        }
        catch (ConfigurationErrorsException ex)
        {
            SetConnectedState(false);
            ShowGlobalError(ex.Message);
        }
        catch (Exception ex)
        {
            SetConnectedState(false);
            ShowGlobalError($"Kesalahan tidak terduga: {ex.Message}");
        }
        finally
        {
            LoadingBar.Visibility = Visibility.Collapsed;
        }
    }

    private void LoadStudents(string? keyword)
    {
        if (_repository is null) return;

        LoadingBar.Visibility = Visibility.Visible;
        HideGlobalError();

        try
        {
            List<Student> students = _repository.GetStudents(keyword);
            StudentsDataGrid.ItemsSource = students;

            UpdateTelemetry(students);
            EmptyStatePanel.Visibility = students.Count == 0 ? Visibility.Visible : Visibility.Collapsed;
            ClearSearchButton.Visibility = string.IsNullOrWhiteSpace(keyword)
                ? Visibility.Collapsed
                : Visibility.Visible;
        }
        catch (SqlException ex)
        {
            ShowGlobalError(StudentRepository.Describe(ex));
        }
        finally
        {
            LoadingBar.Visibility = Visibility.Collapsed;
        }
    }

    private void UpdateTelemetry(List<Student> students)
    {
        int totalStudents = students.Count;
        int totalKrs = students.Sum(s => s.CourseCount);
        double avg = totalStudents == 0 ? 0.0 : (double)totalKrs / totalStudents;

        TotalStudentsText.Text = totalStudents.ToString();
        TotalProgramsText.Text = _programCount.ToString();
        TotalRegistrationsText.Text = totalKrs.ToString();
        AvgCoursesText.Text = avg.ToString("0.0");
    }

    private void SetConnectedState(bool isConnected)
    {
        FormFieldsPanel.IsEnabled = isConnected;
        SearchTextBox.IsEnabled = isConnected;
        SearchButton.IsEnabled = isConnected;

        if (isConnected)
        {
            ConnectionDot.Fill = (Brush)FindResource("EmeraldSemanticBrush");
            ConnectionStatusText.Text = "StudentRegistrationDB · Online";
        }
        else
        {
            ConnectionDot.Fill = (Brush)FindResource("CrimsonSemanticBrush");
            ConnectionStatusText.Text = "SQL Server · Offline";
            StudentsDataGrid.ItemsSource = null;
            EmptyStatePanel.Visibility = Visibility.Collapsed;
            UpdateTelemetry([]);
        }
    }

    private void StudentsDataGrid_SelectionChanged(object sender, SelectionChangedEventArgs e)
    {
        if (StudentsDataGrid.SelectedItem is not Student selected) return;

        _editingStudentId = selected.StudentId;
        NimTextBox.Text = selected.Nim;
        FullNameTextBox.Text = selected.FullName;
        EmailTextBox.Text = selected.Email;
        ProgramComboBox.SelectedValue = selected.ProgramId;
        GenderComboBox.SelectedValue = selected.Gender;
        BirthDatePicker.SelectedDate = selected.BirthDate;

        ApplyEditModeVisuals(isEdit: true, nim: selected.Nim);
        HideFormBanners();
    }

    private void SaveButton_Click(object sender, RoutedEventArgs e)
    {
        if (_repository is null) return;
        HideFormBanners();

        if (!TryBuildValidatedStudent(out Student? student, out string error))
        {
            ShowFormError(error);
            return;
        }

        try
        {
            if (_editingStudentId is null)
            {
                _repository.Insert(student!);
                LoadStudents(SearchTextBox.Text);
                ResetForm();
                ShowFormSuccess($"Mahasiswa {student!.Nim} berhasil ditambahkan.");
            }
            else
            {
                student!.StudentId = _editingStudentId.Value;
                bool updated = _repository.Update(student);
                LoadStudents(SearchTextBox.Text);
                ResetForm();

                if (updated)
                {
                    ShowFormSuccess($"Data mahasiswa {student.Nim} berhasil diperbarui.");
                }
                else
                {
                    ShowFormError("Data tidak ditemukan karena mungkin sudah dihapus oleh pengguna lain.");
                }
            }
        }
        catch (SqlException ex)
        {
            ShowFormError(StudentRepository.Describe(ex));
        }
    }

    private void DeleteButton_Click(object sender, RoutedEventArgs e)
    {
        if (_repository is null || _editingStudentId is null) return;
        HideFormBanners();

        string nim = NimTextBox.Text.Trim();
        string nama = FullNameTextBox.Text.Trim();

        MessageBoxResult confirm = MessageBox.Show(
            $"Hapus mahasiswa {nama} (NIM {nim})?\nSeluruh data pendaftaran mata kuliah (KRS) mahasiswa ini juga akan terhapus (ON DELETE CASCADE).",
            "Konfirmasi Hapus",
            MessageBoxButton.YesNo,
            MessageBoxImage.Warning);

        if (confirm != MessageBoxResult.Yes) return;

        try
        {
            bool deleted = _repository.Delete(_editingStudentId.Value);
            LoadStudents(SearchTextBox.Text);
            ResetForm();

            if (deleted)
            {
                ShowFormSuccess($"Mahasiswa {nim} beserta data KRS-nya berhasil dihapus.");
            }
            else
            {
                ShowFormError("Data mahasiswa sudah tidak ada di database.");
            }
        }
        catch (SqlException ex)
        {
            ShowFormError(StudentRepository.Describe(ex));
        }
    }

    private void ResetButton_Click(object sender, RoutedEventArgs e)
    {
        ResetForm();
        HideFormBanners();
    }

    private void SearchButton_Click(object sender, RoutedEventArgs e)
    {
        LoadStudents(SearchTextBox.Text);
    }

    private void ClearSearchButton_Click(object sender, RoutedEventArgs e)
    {
        SearchTextBox.Clear();
        LoadStudents(null);
    }

    private void SearchTextBox_KeyDown(object sender, KeyEventArgs e)
    {
        if (e.Key == Key.Enter)
        {
            LoadStudents(SearchTextBox.Text);
        }
    }

    private void RefreshButton_Click(object sender, RoutedEventArgs e)
    {
        InitializeDatabaseAndLoad();
    }

    private bool TryBuildValidatedStudent(out Student? student, out string error)
    {
        student = null;
        string nim = NimTextBox.Text.Trim();
        string fullName = FullNameTextBox.Text.Trim();
        string email = EmailTextBox.Text.Trim();

        if (!NimRegex.IsMatch(nim))
        {
            error = "NIM harus terdiri dari tepat 10 digit angka (contoh: 5025241194).";
            return false;
        }

        if (fullName.Length < 2)
        {
            error = "Nama lengkap wajib diisi minimal 2 karakter.";
            return false;
        }

        if (!IsValidEmail(email))
        {
            error = "Format email tidak valid (contoh: nama@student.its.ac.id).";
            return false;
        }

        if (ProgramComboBox.SelectedValue is not int programId)
        {
            error = "Pilih Program Studi terlebih dahulu.";
            return false;
        }

        if (GenderComboBox.SelectedValue is not string gender || (gender != "L" && gender != "P"))
        {
            error = "Pilih Jenis Kelamin (Laki-laki / Perempuan).";
            return false;
        }

        if (BirthDatePicker.SelectedDate is not DateTime birthDate)
        {
            error = "Pilih Tanggal Lahir terlebih dahulu.";
            return false;
        }

        if (birthDate.Date >= DateTime.Today || birthDate.Year < 1950)
        {
            error = "Tanggal Lahir tidak valid.";
            return false;
        }

        student = new Student
        {
            Nim = nim,
            FullName = fullName,
            Email = email,
            ProgramId = programId,
            Gender = gender,
            BirthDate = birthDate.Date
        };
        error = string.Empty;
        return true;
    }

    private static bool IsValidEmail(string email)
    {
        if (string.IsNullOrWhiteSpace(email)) return false;
        try
        {
            var addr = new MailAddress(email);
            return addr.Address == email && email.Contains('.');
        }
        catch
        {
            return false;
        }
    }

    private void ResetForm()
    {
        _editingStudentId = null;
        StudentsDataGrid.SelectedItem = null;
        NimTextBox.Clear();
        FullNameTextBox.Clear();
        EmailTextBox.Clear();
        if (ProgramComboBox.Items.Count > 0) ProgramComboBox.SelectedIndex = 0;
        GenderComboBox.SelectedIndex = 0;
        BirthDatePicker.SelectedDate = new DateTime(2006, 1, 1);

        ApplyEditModeVisuals(isEdit: false, nim: string.Empty);
    }

    private void ApplyEditModeVisuals(bool isEdit, string nim)
    {
        if (isEdit)
        {
            FormAccentStripe.Background = (Brush)FindResource("TealAccentBrush");
            ModeBadge.Background = (Brush)FindResource("TealTintBrush");
            ModeBadge.BorderBrush = (Brush)FindResource("TealBorderBrush");
            ModeBadgeText.Foreground = (Brush)FindResource("TealAccentBrush");
            ModeBadgeText.Text = $"EDIT · {nim}";
            SaveButton.Content = "Perbarui Data";
            DeleteButton.Visibility = Visibility.Visible;
        }
        else
        {
            FormAccentStripe.Background = (Brush)FindResource("ControlBorderBrush");
            ModeBadge.Background = (Brush)FindResource("SubtleSlateBrush");
            ModeBadge.BorderBrush = (Brush)FindResource("HairlineBorderBrush");
            ModeBadgeText.Foreground = (Brush)FindResource("SlateSecondaryBrush");
            ModeBadgeText.Text = "INPUT BARU";
            SaveButton.Content = "Simpan Mahasiswa";
            DeleteButton.Visibility = Visibility.Collapsed;
        }
    }

    private void ShowFormError(string message)
    {
        FormSuccessBanner.Visibility = Visibility.Collapsed;
        FormErrorText.Text = message;
        FormErrorBanner.Visibility = Visibility.Visible;
    }

    private void ShowFormSuccess(string message)
    {
        FormErrorBanner.Visibility = Visibility.Collapsed;
        FormSuccessText.Text = message;
        FormSuccessBanner.Visibility = Visibility.Visible;
    }

    private void HideFormBanners()
    {
        FormErrorBanner.Visibility = Visibility.Collapsed;
        FormSuccessBanner.Visibility = Visibility.Collapsed;
    }

    private void ShowGlobalError(string message)
    {
        GlobalErrorText.Text = message;
        GlobalErrorBanner.Visibility = Visibility.Visible;
    }

    private void HideGlobalError()
    {
        GlobalErrorBanner.Visibility = Visibility.Collapsed;
    }
}
