using System.Collections.ObjectModel;
using System.ComponentModel;
using System.Runtime.CompilerServices;
using System.Windows;
using System.Windows.Input;
using StudentManager.Data;
using StudentManager.Models;

namespace StudentManager.ViewModels;

public class StudentViewModel : INotifyPropertyChanged
{
    private readonly StudentRepository _repository;

    public ObservableCollection<Student> Students { get; } = new();

    public IReadOnlyList<string> JurusanOptions { get; } = ["Informatika", "Sistem Informasi"];
    public IReadOnlyList<string> GenderOptions { get; } = ["Laki-laki", "Perempuan"];

    private Student _selectedStudent = new();
    public Student SelectedStudent
    {
        get => _selectedStudent;
        set
        {
            _selectedStudent = value ?? new Student();
            OnPropertyChanged();
            OnPropertyChanged(nameof(IsEditMode));
            OnPropertyChanged(nameof(FormModeLabel));
            OnPropertyChanged(nameof(SaveButtonText));
            ((RelayCommand)DeleteCommand).RaiseCanExecuteChanged();
        }
    }

    private Student? _gridSelectedStudent;
    public Student? GridSelectedStudent
    {
        get => _gridSelectedStudent;
        set
        {
            if (_gridSelectedStudent == value) return;
            _gridSelectedStudent = value;
            OnPropertyChanged();

            if (value != null)
            {
                SelectedStudent = value.Clone();
                ClearFormMessages();
            }
        }
    }

    private string _searchText = string.Empty;
    public string SearchText
    {
        get => _searchText;
        set
        {
            if (_searchText == value) return;
            _searchText = value;
            OnPropertyChanged();
            OnPropertyChanged(nameof(HasSearchText));
        }
    }

    public bool HasSearchText => !string.IsNullOrWhiteSpace(SearchText);

    private bool _isLoading;
    public bool IsLoading
    {
        get => _isLoading;
        set
        {
            if (_isLoading == value) return;
            _isLoading = value;
            OnPropertyChanged();
            OnPropertyChanged(nameof(IsEmpty));
        }
    }

    private string _errorMessage = string.Empty;
    public string ErrorMessage
    {
        get => _errorMessage;
        set
        {
            if (_errorMessage == value) return;
            _errorMessage = value;
            OnPropertyChanged();
            OnPropertyChanged(nameof(HasError));
            OnPropertyChanged(nameof(IsEmpty));
        }
    }

    public bool HasError => !string.IsNullOrWhiteSpace(ErrorMessage);

    private string _formErrorMessage = string.Empty;
    public string FormErrorMessage
    {
        get => _formErrorMessage;
        set
        {
            if (_formErrorMessage == value) return;
            _formErrorMessage = value;
            OnPropertyChanged();
            OnPropertyChanged(nameof(HasFormError));
        }
    }

    public bool HasFormError => !string.IsNullOrWhiteSpace(FormErrorMessage);

    private string _statusMessage = string.Empty;
    public string StatusMessage
    {
        get => _statusMessage;
        set
        {
            if (_statusMessage == value) return;
            _statusMessage = value;
            OnPropertyChanged();
            OnPropertyChanged(nameof(HasStatusMessage));
        }
    }

    public bool HasStatusMessage => !string.IsNullOrWhiteSpace(StatusMessage);

    public bool IsEmpty => !IsLoading && !HasError && Students.Count == 0;
    public bool IsEditMode => SelectedStudent.Id > 0;
    public string FormModeLabel => IsEditMode ? $"EDIT · NIM {SelectedStudent.NIM}" : "INPUT BARU";
    public string SaveButtonText => IsEditMode ? "Perbarui Data" : "Simpan Data";

    public int TotalStudents => Students.Count;
    public int TotalInformatika => Students.Count(x => x.Jurusan == "Informatika");
    public int TotalSistemInformasi => Students.Count(x => x.Jurusan == "Sistem Informasi");
    public int TotalLakiLaki => Students.Count(x => x.Gender == "Laki-laki");
    public int TotalPerempuan => Students.Count(x => x.Gender == "Perempuan");

    // Signature element: proportional cohort split bar lengths
    public GridLength InformatikaRatio =>
        TotalStudents == 0
            ? new GridLength(1, GridUnitType.Star)
            : new GridLength(Math.Max(TotalInformatika, 0), GridUnitType.Star);

    public GridLength SistemInformasiRatio =>
        TotalStudents == 0
            ? new GridLength(1, GridUnitType.Star)
            : new GridLength(Math.Max(TotalSistemInformasi, 0), GridUnitType.Star);

    public string InformatikaPercentText =>
        TotalStudents == 0 ? "0.0%" : $"{(TotalInformatika * 100.0 / TotalStudents):0.0}%";

    public string SistemInformasiPercentText =>
        TotalStudents == 0 ? "0.0%" : $"{(TotalSistemInformasi * 100.0 / TotalStudents):0.0}%";

    public ICommand SaveCommand { get; }
    public ICommand DeleteCommand { get; }
    public ICommand ResetCommand { get; }
    public ICommand SearchCommand { get; }
    public ICommand ClearSearchCommand { get; }
    public ICommand RetryCommand { get; }
    public ICommand EditRowCommand { get; }
    public ICommand DeleteRowCommand { get; }

    public StudentViewModel()
    {
        _repository = new StudentRepository();

        SaveCommand = new RelayCommand(Save);
        DeleteCommand = new RelayCommand(Delete, () => IsEditMode);
        ResetCommand = new RelayCommand(Reset);
        SearchCommand = new RelayCommand(Search);
        ClearSearchCommand = new RelayCommand(ClearSearch);
        RetryCommand = new RelayCommand(InitializeAndLoad);
        EditRowCommand = new RelayCommand<Student>(EditRow);
        DeleteRowCommand = new RelayCommand<Student>(DeleteRow);

        SelectedStudent = new Student();
        InitializeAndLoad();
    }

    private void InitializeAndLoad()
    {
        IsLoading = true;
        ErrorMessage = string.Empty;

        try
        {
            _repository.EnsureDatabaseInitialized();
            LoadDataCore();
        }
        catch (Exception ex)
        {
            Students.Clear();
            RefreshStatistics();
            ErrorMessage = $"Tidak dapat terhubung ke SQL Server Express (.\\SQLEXPRESS / StudentDB): {ex.Message}";
        }
        finally
        {
            IsLoading = false;
        }
    }

    private void LoadData()
    {
        IsLoading = true;
        ErrorMessage = string.Empty;

        try
        {
            LoadDataCore();
        }
        catch (Exception ex)
        {
            ErrorMessage = $"Gagal memuat data mahasiswa: {ex.Message}";
        }
        finally
        {
            IsLoading = false;
        }
    }

    private void LoadDataCore()
    {
        var items = string.IsNullOrWhiteSpace(SearchText)
            ? _repository.GetAll()
            : _repository.Search(SearchText);

        Students.Clear();
        foreach (var student in items)
        {
            Students.Add(student);
        }

        RefreshStatistics();
    }

    private void Save()
    {
        ClearFormMessages();

        if (string.IsNullOrWhiteSpace(SelectedStudent.NIM))
        {
            FormErrorMessage = "NIM wajib diisi.";
            return;
        }
        if (string.IsNullOrWhiteSpace(SelectedStudent.Nama))
        {
            FormErrorMessage = "Nama lengkap wajib diisi.";
            return;
        }
        if (string.IsNullOrWhiteSpace(SelectedStudent.Jurusan))
        {
            FormErrorMessage = "Pilih jurusan terlebih dahulu.";
            return;
        }
        if (string.IsNullOrWhiteSpace(SelectedStudent.Gender))
        {
            FormErrorMessage = "Pilih gender terlebih dahulu.";
            return;
        }

        try
        {
            bool isUpdate = SelectedStudent.Id > 0;
            string savedNim = SelectedStudent.NIM.Trim();

            if (!isUpdate)
            {
                _repository.Insert(SelectedStudent);
            }
            else
            {
                _repository.Update(SelectedStudent);
            }

            LoadData();
            ResetCore();
            StatusMessage = isUpdate
                ? $"Data mahasiswa {savedNim} diperbarui."
                : $"Mahasiswa {savedNim} ditambahkan ke database.";
        }
        catch (Exception ex)
        {
            FormErrorMessage = $"Gagal menyimpan: {ex.Message}";
        }
    }

    private void Delete()
    {
        if (!IsEditMode) return;
        DeleteStudentWithConfirmation(SelectedStudent);
    }

    private void EditRow(Student? student)
    {
        if (student == null) return;
        GridSelectedStudent = student;
        SelectedStudent = student.Clone();
        ClearFormMessages();
    }

    private void DeleteRow(Student? student)
    {
        if (student == null) return;
        DeleteStudentWithConfirmation(student);
    }

    private void DeleteStudentWithConfirmation(Student student)
    {
        var confirmation = MessageBox.Show(
            $"Hapus data mahasiswa {student.Nama} (NIM {student.NIM})?",
            "Konfirmasi Hapus",
            MessageBoxButton.YesNo,
            MessageBoxImage.Warning);

        if (confirmation != MessageBoxResult.Yes) return;

        try
        {
            _repository.Delete(student.Id);
            LoadData();
            ResetCore();
            StatusMessage = $"Data mahasiswa {student.NIM} dihapus.";
        }
        catch (Exception ex)
        {
            ErrorMessage = $"Gagal menghapus data: {ex.Message}";
        }
    }

    private void Search()
    {
        StatusMessage = string.Empty;
        LoadData();
    }

    private void ClearSearch()
    {
        SearchText = string.Empty;
        StatusMessage = string.Empty;
        LoadData();
    }

    private void Reset()
    {
        ResetCore();
        ClearFormMessages();
    }

    private void ResetCore()
    {
        _gridSelectedStudent = null;
        OnPropertyChanged(nameof(GridSelectedStudent));
        SelectedStudent = new Student();
    }

    private void ClearFormMessages()
    {
        FormErrorMessage = string.Empty;
        StatusMessage = string.Empty;
    }

    private void RefreshStatistics()
    {
        OnPropertyChanged(nameof(TotalStudents));
        OnPropertyChanged(nameof(TotalInformatika));
        OnPropertyChanged(nameof(TotalSistemInformasi));
        OnPropertyChanged(nameof(TotalLakiLaki));
        OnPropertyChanged(nameof(TotalPerempuan));
        OnPropertyChanged(nameof(InformatikaRatio));
        OnPropertyChanged(nameof(SistemInformasiRatio));
        OnPropertyChanged(nameof(InformatikaPercentText));
        OnPropertyChanged(nameof(SistemInformasiPercentText));
        OnPropertyChanged(nameof(IsEmpty));
    }

    public event PropertyChangedEventHandler? PropertyChanged;

    protected void OnPropertyChanged([CallerMemberName] string? propertyName = null)
    {
        PropertyChanged?.Invoke(this, new PropertyChangedEventArgs(propertyName));
    }
}
