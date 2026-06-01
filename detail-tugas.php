<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tugas - TaskFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-left">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Logo" class="img-logo"> TaskFlow
            </div>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="#">Tugas</a>
                <a href="#">Kalender</a>
                <a href="#">Pengingat</a>
            </div>
        </div>
        <div class="nav-right">
            <img src="assets/icon-bell.png" alt="Notifikasi" class="img-icon">
            <div class="user-profile">
                <img src="assets/profile.jpg" alt="Foto Profil" class="img-profile">
                <div class="user-info">
                    <span class="user-name">Jefry</span>
                    <span class="user-role">Mahasiswa</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="top-action">
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <div class="container">
        <div class="col-main">
            <a href="dashboard.php" class="btn btn-outline-dark" style="margin-bottom: 40px; display:inline-block;">← Kembali ke Dashboard</a>
            
            <div class="detail-header">
                <img src="assets/task-green.png" alt="Tugas Hijau Besar" class="img-task-large">
                <h1 class="detail-title">Detail Tugas: Project Desain Antar Muka Pengguna</h1>
            </div>

            <table class="detail-info-table">
                <tr><td>Deskripsi</td><td>: Membuat Desain Antar Muka Pengguna Responsif</td></tr>
                <tr><td>Tanggal Dibuat</td><td>: 8 Juni 2026</td></tr>
                <tr><td>Deadline</td><td>: 20 Juli 2026</td></tr>
                <tr><td>Status</td><td>: <span class="status-badge">Belum Selesai</span></td></tr>
                <tr><td>Mata Pelajaran</td><td>: Desain Antar Muka Pengguna</td></tr>
            </table>

            <div style="display: flex; gap: 20px; margin-bottom: 80px;">
                <button class="btn btn-primary">Edit</button>
                <button class="btn btn-success">Selesai</button>
                <button class="btn btn-danger">Hapus</button>
            </div>

            <hr style="border: 0; border-top: 2px solid #e2e8f0; margin-bottom: 50px;">
            <h2 class="page-title">Tugas Terkait</h2>
            
            <div class="related-tasks-grid">
                <div class="related-task-card">
                    <img src="assets/task-purple.png" alt="Tugas Ungu" class="img-task" style="width: 60px; height: 60px;">
                    <div class="related-task-content">
                        <div class="task-title">Project Uas Pemrograman Website</div>
                        <div class="task-meta">Tenggat: 1 Juli 2026<br>Status: Belum Selesai</div>
                        <a href="#" style="color: #0ea5e9; font-size: 18px;">Lihat Detail →</a>
                    </div>
                </div>
                <div class="related-task-card" style="background:#e0e7ff; border-color:#a5b4fc;">
                    <img src="assets/task-blue.png" alt="Tugas Biru" class="img-task" style="width: 60px; height: 60px;">
                    <div class="related-task-content">
                        <div class="task-title">Project Pemrograman SQL</div>
                        <div class="task-meta">Tenggat: 15 Juli 2026<br>Status: Belum Selesai</div>
                        <a href="#" style="color: #0ea5e9; font-size: 18px;">Lihat Detail →</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-side">
            <div class="side-card">
                <div class="side-card-title">Kalender</div>
                <div class="calendar-mock">
                    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
                        <span>&lt;</span> <span>April 2026</span> <span>&gt;</span>
                    </div>
                    <div class="cal-grid" style="font-weight:bold;">
                        <div>M</div><div>S</div><div>S</div><div>R</div><div>K</div><div>J</div><div>S</div>
                    </div>
                    <div class="cal-grid" style="color:#aaa;">
                        <div></div><div></div><div></div><div>1</div><div>2</div><div>3</div><div>4</div>
                        <div>5</div><div>6</div><div>7</div><div>8</div><div>9</div><div>10</div><div>11</div>
                        <div>13</div><div>14</div><div>15</div><div class="cal-day active">16</div><div>17</div><div>18</div><div>19</div>
                        <div>20</div><div>21</div><div>22</div><div>23</div><div>24</div><div>25</div><div>26</div>
                        <div>27</div><div>28</div><div>29</div><div>30</div><div>31</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>