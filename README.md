# TP10DPBO2526C1
## JANJI
Saya Louis Marcel Wendy Adrianto dengan NIM 2509068 mengerjakan Tugas Praktikum 10 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

## STRUKTUR MVVM DAN PENJELASAN
```
gym-app/
├── config/
│   └── Database.php
├── Models/
│   ├── MemberModel.php
│   ├── PackageModel.php
│   ├── TrainerModel.php
│   └── SubscriptionModel.php
├── ViewModels/
│   ├── MemberViewModel.php
│   ├── PackageViewModel.php
│   ├── TrainerViewModel.php
│   └── SubscriptionViewModel.php
├── Views/
│   ├── layout.html
│   ├── member.html
│   ├── package.html
│   ├── trainer.html
│   └── subscription.html
└── index.php
```
### Database.php	
Konfigurasi	Membuat dan mengembalikan koneksi PDO ke database gym_db.
### Models/*.php	
Model	Menyimpan data, query SQL (SELECT, INSERT, UPDATE, DELETE), dan relasi tabel (JOIN).
### ViewModels/*.php	
ViewModel	Menjembatani Model dan View: memproses input CRUD, menyiapkan data/opsi dropdown, melakukan sanitasi htmlspecialchars(), memuat template .html via file_get_contents(), dan mengganti placeholder {{...}} via str_replace().
### Views/*.html	
View	Template HTML murni (tanpa <?php ... ?>) berisi placeholder seperti {{table_rows}}, {{name}}, atau {{content}}.
### index.php	
Entry Point & Router Titik masuk tunggal aplikasi yang menginisialisasi koneksi database, memilih ViewModel berdasarkan parameter ?page=, lalu membungkus hasilnya ke dalam Views/layout.html.


## ALUR
### Masuk ke index.php
* Memuat config/Database.php dan seluruh file ViewModels/*.php.
* Membuka koneksi database lewat $database->getConnection().
* Membaca $_GET['page'] (default: subscriptions) untuk memilih ViewModel yang sesuai (MemberViewModel, PackageViewModel, TrainerViewModel, atau SubscriptionViewModel).
* Memanggil $viewModel->render() untuk mendapatkan HTML halaman yang sudah terisi data.
* Membaca Views/layout.html dengan file_get_contents() dan mengganti {{content}} dengan hasil render halaman menggunakan str_replace().
### Pemrosesan Request di ViewModel::render()
* Memanggil $this->handleRequest() terlebih dahulu:
* Jika $_SERVER['REQUEST_METHOD'] === 'POST': membaca $_POST['action'] (create atau update), memanggil method di Model (create() atau update()), lalu melakukan header("Location: ...") dan exit (pola Post/Redirect/Get agar tidak terjadi duplikasi data saat refresh).
* Jika $_GET['action'] === 'delete' dan ada $_GET['id']: memanggil $model->delete($id) lalu mengarahkan kembali ke halaman daftar.
* Jika mode edit ($_GET['action'] === 'edit'): mengambil data lama lewat getById($id) agar form terisi nilai yang akan diubah ({{name}}, {{price}}, atau opsi <option selected>).
### Data Binding & Sanitasi di ViewModel
* Mengambil data dari Model (getAll()). Pada SubscriptionModel::getAll(), query melakukan JOIN ke members, packages, dan trainers agar nama member, paket, dan trainer tampil di tabel.
* Setiap nilai string dari user/database dilewatkan ke helper esc() yang memanggil htmlspecialchars(..., ENT_QUOTES, 'UTF-8') untuk mencegah celah XSS.
* HTML baris tabel (<tr>...</tr>) dan <option> disusun di ViewModel, dibaca dari Views/<halaman>.html menggunakan file_get_contents(), lalu diikat ke placeholder {{...}} menggunakan str_replace().
### Render Akhir di Browser
* index.php mencetak HTML final hasil str_replace('{{content}}', $pageContent, $layout) ke browser, dan browser hanya menerima HTML/CSS standar tanpa sisa tag PHP maupun placeholder {{...}}.

## DOKUMENTASI
<img width="500" height="700" alt="image" src="https://github.com/VenerableEmperor/TP10DPBO2526C1/blob/main/dokumentasi/SS1.png" />
<img width="500" height="700" alt="image" src="https://github.com/VenerableEmperor/TP10DPBO2526C1/blob/main/dokumentasi/SS2.png" />
<img width="500" height="700" alt="image" src="https://github.com/VenerableEmperor/TP10DPBO2526C1/blob/main/dokumentasi/SS3.png" />
<img width="500" height="700" alt="image" src="https://github.com/VenerableEmperor/TP10DPBO2526C1/blob/main/dokumentasi/SS4.png" />
<img width="500" height="700" alt="image" src="https://github.com/VenerableEmperor/TP10DPBO2526C1/blob/main/dokumentasi/SS5.png" />
<img width="500" height="700" alt="image" src="https://github.com/VenerableEmperor/TP10DPBO2526C1/blob/main/dokumentasi/SS6.png" />
