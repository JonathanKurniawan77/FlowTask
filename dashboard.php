<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TaskFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-left">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Logo" class="img-logo" style="border-radius: 8px;"> 
                TaskFlow
            </div>
            <div class="nav-links">
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="#">Tugas</a>
                <a href="#">Kalender</a>
                <a href="#">Pengingat</a>
            </div>
        </div>
        <div class="nav-right">
            <img src="assets/icon-bell.png" alt="Notifikasi" class="img-icon">
            
            <div class="user-profile">
                <img src="assets/profile.png" alt="Foto Profil" class="img-profile">
                <div class="user-info">
                    <span class="user-name">Jefry</span>
                    <span class="user-role">Mahasiswa</span>
                </div>
                
                <img src="assets/arrow-down.png" alt="Menu Panah" class="img-arrow">
            </div>
        </div>
        </div>
    </nav>

    <div class="top-action">
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <div class="container">
        <div class="col-main">
            <button class="btn btn-primary" style="margin-bottom: 40px;">+ Tambah Tugas</button>
            <h2 class="page-title">Daftar Tugas</h2>

            <div class="task-card">
                <img src="assets/task-green.png" alt="Tugas Hijau" class="img-task">
                <div class="task-content">
                    <div class="task-title">Project Desain Antar Muka Pengguna</div>
                    <div class="task-meta">
                        Deadline: 20 Juni 2026 <br>
                        Status: <span class="status-badge">Belum Selesai</span>
                    </div>
                    <div class="task-actions">
                        <a href="detail-tugas.php" class="btn btn-outline-primary">Edit</a>
                        <button class="btn btn-outline-success">Selesai</button>
                        <button class="btn btn-outline-danger">Hapus</button>
                    </div>
                </div>
            </div>

            <div class="task-card">
                <img src="assets/task-purple.png" alt="Tugas Ungu" class="img-task">
                <div class="task-content">
                    <div class="task-title">Project Uas Pemrograman Website</div>
                    <div class="task-meta">
                        Deadline: 1 Juli 2026 <br>
                        Status: <span class="status-badge">Belum Selesai</span>
                    </div>
                    <div class="task-actions">
                        <button class="btn btn-outline-primary">Edit</button>
                        <button class="btn btn-outline-success">Selesai</button>
                        <button class="btn btn-outline-danger">Hapus</button>
                    </div>
                </div>
            </div>

            <div class="task-card">
                <img src="assets/task-blue.png" alt="Tugas Biru" class="img-task">
                <div class="task-content">
                    <div class="task-title">Project Pemrograman SQL</div>
                    <div class="task-meta">
                        Deadline: 15 Juli 2026 <br>
                        Status: <span class="status-badge">Belum Selesai</span>
                    </div>
                    <div class="task-actions">
                        <button class="btn btn-outline-primary">Edit</button>
                        <button class="btn btn-outline-success">Selesai</button>
                        <button class="btn btn-outline-danger">Hapus</button>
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

            <div class="side-card reminder-card">
                <div class="side-card-title" style="margin-bottom:0;">Pengingat Tugas Terdekat</div>
                
                <div class="reminder-list">
                    <div class="reminder-item">
                        <div class="dot dot-green"></div>
                        <div class="reminder-content">
                            <div class="reminder-title">Project Desain Antar Muka Pengguna</div>
                            <div class="reminder-date">20 Juni 2026</div>
                        </div>
                    </div>
                    <div class="reminder-item">
                        <div class="dot dot-purple"></div>
                        <div class="reminder-content">
                            <div class="reminder-title">Project UAS Pemrograman Website</div>
                            <div class="reminder-date">1 Juli 2026</div>
                        </div>
                    </div>
                </div>

                <a href="#" class="reminder-link">Lihat semua pengingat →</a>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>