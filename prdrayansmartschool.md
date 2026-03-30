Product Requirements Document (PRD)

Nama Produk: Rayan School Sistem (RSS)
Platform: Web Application & PWA (Progressive Web App)
Tech Stack: Laravel 12, Livewire 4, Alpine.js, Tailwind CSS, Flux Pro, Laravel Reverb, MySQL/PostgreSQL, Redis, Maatwebsite Excel.
Status: Perencanaan Arsitektur

1. Ringkasan Eksekutif

Rayan School Sistem adalah platform manajemen pendidikan All-in-One generasi berikutnya yang menggabungkan Sistem Informasi Akademik/Sekolah (SIAKAD/SIS), Learning Management System (LMS), dan Content Management System (CMS) dalam satu ekosistem yang seamless.

Sistem ini memiliki fitur Multi-Level Education Support, artinya arsitekturnya dirancang sangat generik dan dinamis sehingga dapat digunakan oleh semua tingkatan pendidikan (SD, SMP, SMA/SMK) hingga Perguruan Tinggi (Kampus). Antarmukanya menggunakan pengalaman ultra-modern ala Notion dan Trello (cepat, inline-editing, drag-and-drop, keyboard-first).

2. Dynamic RBAC & Single Account Multi-Role

Sistem hak akses dikelola menggunakan pendekatan dinamis (via spatie/laravel-permission). Salah satu kekuatan utama sistem ini adalah penerapan Satu Akun Pengguna untuk Semua Peran (Single Sign-On Internal).

Multi-Role Integration: 1 User (Satu Email/NIK) dapat di-assign banyak Role sekaligus tanpa perlu membuat akun ganda.

Contoh Kasus: Pak Budi adalah seorang Guru Matematika, sekaligus menjabat sebagai Wali Kelas X-A, dan merupakan tim Keuangan.

Context-Aware Dashboard: Saat Pak Budi login, antarmuka Flux Pro akan secara dinamis memunculkan menu dan widget gabungan. Ia bisa melihat jadwal mengajarnya, daftar siswa perwaliannya, dan grafik pembayaran SPP harian dalam satu layar utama, atau menggunakan Role Switcher (Dropdown) untuk beralih mode layar.

Unified Notifications: Notifikasi tugas telat dari siswa (Role Guru) dan notifikasi konfirmasi pembayaran (Role Keuangan) masuk ke satu pusat notifikasi (lonceng) yang sama.

Role Pasti (Bawaan Sistem):

Admin / Super Admin: Akses penuh ke seluruh pengaturan.

Tata Usaha (TU) / Administrasi: Mengelola master data dan persuratan.

Keuangan: Mengelola tagihan SPP/UKT dan penggajian.

Pimpinan (Kepala Sekolah / Rektor): Akses dashboard analitik (EIS).

Kurikulum / Akademik: Mendesain struktur kurikulum dan penjadwalan.

Wali Kelas / DPA: Memantau kelas binaan, Rapor/KHS.

Perpustakaan: Mengelola sirkulasi peminjaman.

BK / Kemahasiswaan: Mengelola poin pelanggaran dan konseling.

Pendidik (Guru / Dosen): Mengelola LMS dan memberikan nilai.

3. Workflow Integrasi Terpusat (Closed-Loop System)

Sistem ini memastikan bahwa entitas Guru, Mata Pelajaran, Kelas, Jadwal, dan Siswa saling terintegrasi secara otomatis, meminimalisir input manual berulang. Berikut adalah alur integrasinya:

Mapping Kompetensi (Guru ↔ Mapel): Di Master Data, setiap Guru ditandai kompetensinya (misal: Guru A hanya bisa mengajar Mapel Fisika dan Kimia).

Pembentukan Rombel (Siswa ↔ Kelas): Siswa didistribusikan ke dalam Kelas/Rombel tertentu untuk tahun ajaran yang aktif.

Penyatuan di Penjadwalan (Jadwal ↔ Kelas ↔ Guru ↔ Mapel): Modul Jadwal bertindak sebagai "Jantung Integrasi". Saat Bagian Kurikulum menarik (drag-and-drop) Mapel Fisika ke Kelas X-A pada hari Senin, sistem akan membatasi pilihan Guru hanya pada mereka yang berkompetensi Fisika dan sedang tidak mengajar di kelas lain pada jam tersebut.

Otomatisasi LMS (SIS ↔ LMS): Begitu Jadwal Pelajaran di-publikasi (Publish):

Sistem otomatis membuatkan Ruang Kelas Virtual (Course) di LMS.

Guru yang tertulis di jadwal otomatis di-assign sebagai Pengajar/Admin di Course tersebut.

Seluruh siswa di Kelas X-A otomatis di-Enroll ke dalam Course tersebut tanpa harus mendaftar atau input kode.

Otomatisasi Penilaian (LMS ↔ Rapor/SIS): Saat Guru menilai tugas/CBT di LMS, nilainya langsung mengalir (real-time sync) ke Buku Induk Rapor di SIS, yang nantinya diverifikasi oleh Wali Kelas.

4. Fitur Utama (Core Modules)

A. Global Core & Master Data (Sistem Inti Terpusat)

Ultra-Dynamic CRUD (Custom Fields): Admin dapat menambahkan field baru secara mandiri menggunakan struktur EAV/JSON (Contoh: Menambahkan kolom "Ukuran Seragam" pada form siswa tanpa menyentuh code).

Manajemen Entitas Master: CRUD terpusat.

Mass Import & Export (Excel/CSV): Terintegrasi maatwebsite/excel. Template generator menyesuaikan Custom Fields. Menggunakan Background Processing (Queues/Redis) agar tidak timeout.

B. Modul PPDB / PMB

Dynamic Form Builder: Merakit form pendaftaran custom.

Kanban Selection Board: Drag-and-drop seleksi siswa (Berkas -> Wawancara -> Diterima).

Auto-Billing: Tagihan pendaftaran otomatis (QRIS/VA).

C. Modul SIS / SIAKAD (Sistem Informasi Akademik)

Kurikulum Dinamis & Fleksibel: Mendukung Sistem Paket (SD-SMA) maupun Sistem SKS (Kampus/Merdeka).

Jadwal ala Notion (Interactive Schedule): Drag-and-drop terintegrasi (lihat poin 3).

Smart Attendance & IoT: Geolocation (Guru) dan RFID/Barcode Tap-in gerbang (Siswa).

AI Early Warning System: Memprediksi risiko siswa drop-out (analisis nilai & absensi).

Kantin Digital & E-Wallet: Cashless school terintegrasi ID Card.

Rapor & Transkrip Dinamis: Sesuai mode institusi (Diknas/DIKTI).

D. Modul LMS (Learning Management System)

Block-Based Course Builder: Editor materi ala Notion (/ untuk embed video, kuis, dll).

Advanced Assignment & Rubrics: Mendukung Peer-Review, Plagiarism Checker (Turnitin/Copyleaks), dan Rubrik Penilaian custom.

CBT & Bank Soal Nasional: Bank Soal Dinamis, Safe Exam Browser (Anti-Cheat), Randomizer soal/opsi, Auto-save offline, dan Analisis Butir Soal pintar.

Adaptive Learning: Terintegrasi LLM (AI Tutor) untuk menjelaskan teks, dan alur belajar adaptif jika nilai siswa rendah.

E. Portal Orang Tua (Parent App)

Dashboard untuk memantau Absensi, Posisi Bus Sekolah, Limit Jajan E-Wallet, dan Rapor anak secara real-time.

5. Strategi Frontend (Ultra-Dynamic UI/UX)

UI Terminology Toggle: Di UI, Super Admin bisa men-toggle "Mode Sekolah" atau "Mode Kampus" (Siswa berubah jadi Mahasiswa, Guru jadi Dosen secara sistem global).

Customizable Dashboard: Widget beranda yang bisa di-drag-and-drop.

Inline Editing DataTables: Klik langsung pada sel tabel (seperti Excel) untuk mengubah data tanpa harus masuk ke halaman edit.

SPA-feel: Menggunakan wire:navigate (Livewire 4).

Command Palette (Ctrl + K): Pencarian global instan.

6. Strategi Backend & Arsitektur

Laravel 12 Streamlined Structure & Modular Monolith: Terpisah per Domain (Domain/Academic, Domain/LMS).

EAV Pattern / JSON Metas for Dynamics: Atribut custom tersimpan fleksibel di JSON.

Event-Driven Architecture: Terpancar Event otomatisasi (Contoh: Jadwal Dibuat -> Event SchedulePublished -> Listener LMS membuat Course).

Queues & Background Jobs: Import Excel & Generate Rapor berjalan di latar belakang via Redis + Reverb (WebSockets).

7. Peta Relasi Database Utama (Entity Relationship)

Konsep relasi ini memastikan Integrasi Penuh:

Core & RBAC: users, roles, permissions, model_has_roles, user_metas (untuk field dinamis).

Master: buildings, rooms, departments, teacher_competencies (pivot user_id & subject_id).

Akademik & Kelas: academic_periods, curriculums, subjects, study_groups (Kelas), study_group_student (Pivot siswa di kelas).

Jadwal (Pusat Integrasi): schedules (FK: study_group_id, subject_id, teacher_id, room_id). Tabel ini memvalidasi bentrok jadwal dan memicu LMS.

LMS: courses (Otomatis ter-generate dari schedules), course_enrollments (Sinkronisasi dari study_group_student), course_modules, assignments, cbt_exams, question_banks, assignment_grades (Terkoneksi balik ke SIS untuk Rapor).

Keuangan & Lainnya: invoices, payments, attendances, wallets.

8. Fase Implementasi (Roadmap)

Fase 1: Fondasi & Global Core (Minggu 1-3): Setup Laravel 12, Livewire 4, Flux Pro. Multi-Role Dashboard, Dynamic CRUD, Import/Export Excel.

Fase 2: SIAKAD & Integrasi Core (Minggu 4-6): Master Data, Kurikulum, Relasi Siswa-Kelas, dan Pemetaan Kompetensi Guru.

Fase 3: Smart Scheduling & PPDB (Minggu 7-9): Jadwal Drag-and-Drop dengan Conflict Detection, memicu integrasi otomatis pembentukan ruang kelas. Kanban PPDB.

Fase 4: LMS Terintegrasi (Minggu 10-12): Sinkronisasi otomatis dari Jadwal ke Course LMS, Assignment, dan Sinkronisasi Nilai ke Rapor.

Fase 5: CBT berskala Besar (Minggu 13-15): Bank Soal, Anti-Cheat, Analisis Butir Soal.

Fase 6: Ekosistem & PWA (Minggu 16-18): Notifikasi Real-time, AI Early Warning, E-Wallet, Portal Orang Tua.
