<?php
$username = "Salsa";
$data_file = 'data.json';

// Ambil data lama
$data = [
    "schedules" => [],
    "tasks" => []
];
if (file_exists($data_file)) {
    $data = json_decode(file_get_contents($data_file), true);
}

// Tambah Jadwal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_jadwal'])) {
    $baru = [
        'mata_kuliah' => $_POST['mataKuliah'],
        'hari' => $_POST['hari'],
        'jam_mulai' => $_POST['jamMulai'],
        'jam_selesai' => $_POST['jamSelesai'],
        'ruangan' => $_POST['ruangan'],
        'dosen' => $_POST['dosen'],
        'sks' => (int)$_POST['sks']
    ];
    $data['schedules'][] = $baru;
    file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}

// Hapus Jadwal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_jadwal'])) {
    $idx = (int)$_POST['hapus_jadwal'];
    if (isset($data['schedules'][$idx])) {
        array_splice($data['schedules'], $idx, 1);
        file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
    }
    header("Location: index.php");
    exit;
}

// Tambah Tugas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_tugas'])) {
    $baru = [
        'judul' => $_POST['tugas'],
        'deadline' => $_POST['deadline'],
        'status' => 'Belum Selesai'
    ];
    $data['tasks'][] = $baru;
    file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}

// Update Status Tugas ke Selesai
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selesai'])) {
    $idx = (int)$_POST['selesai'];
    $data['tasks'][$idx]['status'] = 'Selesai';
    file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}

// Batalkan Status Tugas ke Belum Selesai
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batalkan'])) {
    $idx = (int)$_POST['batalkan'];
    $data['tasks'][$idx]['status'] = 'Belum Selesai';
    file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}

// Hitung total SKS
$totalSKS = 0;
foreach ($data['schedules'] as $row) {
    $totalSKS += (int)$row['sks'];
}

// Cek tugas mendekati deadline
$alertTasks = [];
$now = time();
foreach ($data['tasks'] as $task) {
    if ($task['status'] == 'Belum Selesai') {
        $deadlineTs = strtotime($task['deadline']);
        if ($deadlineTs - $now <= 86400 && $deadlineTs - $now > 0) {
            $alertTasks[] = $task;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Agenda Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Halo, <?php echo $username; ?> 👋</h1>
        <p>Selamat datang di Agenda Digital Mahasiswa</p>
    </header>

    <main>
        <!-- Form Tambah Jadwal -->
        <section class="form-section">
            <h2>Tambah Jadwal Kuliah</h2>
            <form method="post">
                <input type="hidden" name="add_jadwal" value="1">
                <label style="font-weight: bold;">Nama Mata Kuliah:</label>
                <input type="text" name="mataKuliah" placeholder="Nama Mata Kuliah" required>
                <label style="font-weight: bold;">Hari:</label>
                <input type="text" name="hari" placeholder="Hari" required>
                <label style="font-weight: bold;">Jam Mulai:</label>
                <input type="time" name="jamMulai" required>
                <label style="font-weight: bold;">Jam Selesai:</label>
                <input type="time" name="jamSelesai" required>
                <label style="font-weight: bold;">Ruangan:</label>
                <input type="text" name="ruangan" placeholder="Ruangan" required>
                <label style="font-weight: bold;">Dosen Pengampu:</label>
                <input type="text" name="dosen" placeholder="Dosen Pengampu" required>
                <label style="font-weight: bold;">Jumlah SKS:</label>
                <input type="number" name="sks" placeholder="Jumlah SKS" min="1" max="6" required>
                <button type="submit" style="font-size: 1rem;">Simpan Jadwal</button>
            </form>
        </section>

        <!-- Tabel Jadwal -->
        <section class="data-section">
            <h2>Jadwal Kuliah</h2>
            <table>
                <thead>
                    <tr>
                        <th>Mata Kuliah</th>
                        <th>Hari</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Ruangan</th>
                        <th>Dosen</th>
                        <th>SKS</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['schedules'])): ?>
                        <?php foreach ($data['schedules'] as $i => $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['mata_kuliah']); ?></td>
                                <td><?= htmlspecialchars($row['hari']); ?></td>
                                <td><?= htmlspecialchars($row['jam_mulai']); ?></td>
                                <td><?= htmlspecialchars($row['jam_selesai']); ?></td>
                                <td><?= htmlspecialchars($row['ruangan']); ?></td>
                                <td><?= htmlspecialchars($row['dosen']); ?></td>
                                <td><?= htmlspecialchars($row['sks']); ?></td>
                                <td>
                                    <form method="post" style="display:inline;">
                                        <button type="submit" 
                                                name="hapus_jadwal" 
                                                value="<?= $i; ?>" 
                                                class="btn-hapus"
                                                onclick="return confirm('Yakin ingin menghapus mata kuliah ini?');">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8">Belum ada jadwal</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <p id="totalSKS"><strong>Jumlah SKS :</strong> <?= $totalSKS; ?></p>
        </section>

        <!-- Form Tambah Tugas -->
        <section class="form-section">
            <h2>Tambah Tugas</h2>
            <form method="post">
                <input type="hidden" name="add_tugas" value="1">
                <input type="text" name="tugas" placeholder="Nama Tugas" required>
                <label>Deadline:</label>
                <input type="datetime-local" name="deadline" required>
                <button type="submit" style="font-size: 1rem;">Simpan Tugas</button>
            </form>
        </section>

        <!-- Daftar Tugas -->
        <section class="data-section">
            <h2>Daftar Tugas</h2>
            <?php if (!empty($alertTasks)): ?>
                <div class="alert-deadline">
                    <span class="icon-alert">⚠️</span>
                    <div>
                        <strong>Tugas mendekati deadline:</strong>
                        <ul>
                            <?php foreach ($alertTasks as $t): ?>
                                <li><?= htmlspecialchars($t['judul']); ?> - Deadline: <?= date('d-m-Y H:i', strtotime($t['deadline'])); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Perbarui Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['tasks'])): ?>
                        <?php foreach ($data['tasks'] as $i => $task): ?>
                            <tr>
                                <td><?= htmlspecialchars($task['judul']); ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($task['deadline'])); ?></td>
                                <td><?= htmlspecialchars($task['status']); ?></td>
                                <td>
                                    <?php if ($task['status'] == 'Belum Selesai'): ?>
                                        <form method="post" style="display:inline;">
                                            <button type="submit" name="selesai" value="<?= $i; ?>" class="btn-status selesai">Selesai</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="post" style="display:inline;">
                                            <button type="submit" name="batalkan" value="<?= $i; ?>" class="btn-status batal">Batalkan</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4">Belum ada tugas</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
