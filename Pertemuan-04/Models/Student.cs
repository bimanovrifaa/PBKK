using System.ComponentModel;
using System.Runtime.CompilerServices;

namespace StudentManager.Models;

public class Student : INotifyPropertyChanged
{
    private int _id;
    private string _nim = string.Empty;
    private string _nama = string.Empty;
    private string _jurusan = string.Empty;
    private string _gender = string.Empty;
    private string _email = string.Empty;

    public int Id
    {
        get => _id;
        set
        {
            if (_id == value) return;
            _id = value;
            OnPropertyChanged();
            OnPropertyChanged(nameof(IsExisting));
        }
    }

    public string NIM
    {
        get => _nim;
        set
        {
            if (_nim == value) return;
            _nim = value;
            OnPropertyChanged();
        }
    }

    public string Nama
    {
        get => _nama;
        set
        {
            if (_nama == value) return;
            _nama = value;
            OnPropertyChanged();
        }
    }

    public string Jurusan
    {
        get => _jurusan;
        set
        {
            if (_jurusan == value) return;
            _jurusan = value;
            OnPropertyChanged();
        }
    }

    public string Gender
    {
        get => _gender;
        set
        {
            if (_gender == value) return;
            _gender = value;
            OnPropertyChanged();
        }
    }

    public string Email
    {
        get => _email;
        set
        {
            if (_email == value) return;
            _email = value;
            OnPropertyChanged();
        }
    }

    public bool IsExisting => Id > 0;

    public Student Clone() => new()
    {
        Id = Id,
        NIM = NIM,
        Nama = Nama,
        Jurusan = Jurusan,
        Gender = Gender,
        Email = Email
    };

    public event PropertyChangedEventHandler? PropertyChanged;

    protected void OnPropertyChanged([CallerMemberName] string? propertyName = null)
    {
        PropertyChanged?.Invoke(this, new PropertyChangedEventArgs(propertyName));
    }
}
