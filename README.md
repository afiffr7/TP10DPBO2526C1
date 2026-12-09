# TP10DPBO2526C1

## Janji
Saya Afif Fadilah Rahman dengan NIM 2508287 mengerjakan TP 10 dalam mata kuliah Desain Pemrograman Berbasis Objek untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

## Desain Program
Project menggunakan arsitektur MVVM (Model-View-ViewModel) dengan database `dbtp10` ([database/schema.sql](database/schema.sql)) yang terdiri dari 4 tabel, yaitu `users`, `problems`, `submissions`, dan `testcases`. Masing-masing tabel memiliki file Model di folder `Models/` (`UserModel.php`, `ProblemModel.php`, `SubmissionModel.php`, `TestcaseModel.php`), ViewModel di folder `ViewModels/` (`UserViewModel.php`, `ProblemViewModel.php`, `SubmissionViewModel.php`, `TestcaseViewModel.php`), serta tampilan list dan form HTML di folder `Views/`. ViewModel menjadi pusat komunikasi antara Model dan View dengan melakukan data binding ke template HTML tanpa mencampurkan logika query ke dalam View. Project juga memisahkan koneksi PDO ke dalam `config/database.php`, layout utama pada `Views/layout.html`, dan styling tampilan pada folder `style/style.css`.

## Penjelasan Alur
Pada file utama `index.php`, request pengguna ditangani menggunakan 2 parameter URL yaitu `entity` dan `action`. Parameter `entity` (`user`, `problem`, `submission`, atau `testcase`, dengan default `user`) berfungsi sebagai penunjuk tabel/entitas yang sedang diakses, sedangkan `action` (`list`, `add`, `edit`, `save`, `update`, atau `delete`, dengan default `list`) menentukan operasi yang dijalankan pada entitas tersebut. Berdasarkan `entity` yang dipilih, `index.php` menginstansiasi Model beserta relasinya (seperti `UserModel` dan `ProblemModel` untuk `SubmissionViewModel`, serta `ProblemModel` untuk `TestcaseViewModel`) lalu memanggil ViewModel yang sesuai. Template HTML yang tersedia di folder `Views/` memiliki beberapa placeholder predefined (seperti `{{page_title}}`, `{{content}}`, `{{form_action}}`, `{{user_rows}}`, dan `{{problem_options}}`) agar ViewModel dapat merender halaman sesuai HTTP request yang dilakukan.
\
\
Saat menjalankan fitur CRUD, aksi tampilan (`list`, `add`, `edit`) akan diproses oleh ViewModel melalui `renderList()` atau `renderForm()`, yang mengambil data dari Model, mengamankan output dengan `escape()`, mengisi placeholder template HTML, lalu membungkus hasilnya ke dalam `Views/layout.html`. Sementara itu, aksi perubahan data (`save`, `update`, `delete`) akan menerima input dari `$_POST` atau `$_GET` di `index.php`, meneruskannya ke metode ViewModel untuk dijalankan oleh Model ke database melalui prepared statement, lalu mengarahkan kembali pengguna ke halaman daftar (`action=list`).

## Dokumentasi

### CRUD tabel users
[CRUD tabel users](dokumentasi/CRUDUsers.gif)

### CRUD tabel problems
[CRUD tabel problems](dokumentasi/CRUDProblems.gif)

### CRUD tabel submissions
[CRUD tabel submissions](dokumentasi/CRUDSubmissions.gif)

### CRUD tabel testcases
[CRUD tabel testcases](dokumentasi/CRUDTestcases.gif)