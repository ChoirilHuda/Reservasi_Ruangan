<?php
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function jalankan(mysqli $conn, string $sql, string $tipe = '', array $param = []): mysqli_stmt {
    $stmt = $conn->prepare($sql);
    if ($tipe !== '') {
        $stmt->bind_param($tipe, ...$param);
    }
    $stmt->execute();
    return $stmt;
}

function ambilSemua(mysqli $conn, string $sql, string $tipe = '', array $param = []): array {
    return jalankan($conn, $sql, $tipe, $param)->get_result()->fetch_all(MYSQLI_ASSOC);
}

function ambilSatu(mysqli $conn, string $sql, string $tipe = '', array $param = []): ?array {
    return ambilSemua($conn, $sql, $tipe, $param)[0] ?? null;
}

function jam(string $waktu): string {
    return substr($waktu, 0, 5);
}

function tanggalIndo(string $tanggal): string {
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function badge(string $status): string {
    return '<span class="badge ' . e($status) . '">' . e(ucfirst($status)) . '</span>';
}

function ambilRuangan(mysqli $conn): array {
    $sql = "SELECT id_ruangan, nama_ruangan, kapasitas, lokasi, status
            FROM ruangan
            ORDER BY nama_ruangan";
    return ambilSemua($conn, $sql);
}

function ambilRuanganById(mysqli $conn, int $id): ?array {
    $sql = "SELECT id_ruangan, nama_ruangan, kapasitas, lokasi, status
            FROM ruangan
            WHERE id_ruangan = ?";
    return ambilSatu($conn, $sql, 'i', [$id]);
}

function simpanRuangan(mysqli $conn, array $data): int {
    $sql = "INSERT INTO ruangan (nama_ruangan, kapasitas, lokasi, status)
            VALUES (?, ?, ?, ?)";
    $stmt = jalankan($conn, $sql, 'siss', [
        trim($data['nama_ruangan']),
        (int)$data['kapasitas'],
        trim($data['lokasi']),
        $data['status'],
    ]);
    return $stmt->insert_id;
}

function ubahRuangan(mysqli $conn, int $id, array $data): void {
    $sql = "UPDATE ruangan
            SET nama_ruangan = ?, kapasitas = ?, lokasi = ?, status = ?
            WHERE id_ruangan = ?";
    jalankan($conn, $sql, 'sissi', [
        trim($data['nama_ruangan']),
        (int)$data['kapasitas'],
        trim($data['lokasi']),
        $data['status'],
        $id,
    ]);
}

function hapusRuangan(mysqli $conn, int $id): void {
    jalankan($conn, "DELETE FROM ruangan WHERE id_ruangan = ?", 'i', [$id]);
}

function ambilRuanganKosong(mysqli $conn, string $tanggal, string $jam_mulai, string $jam_selesai): array {
    $sql = "SELECT r.id_ruangan, r.nama_ruangan, r.kapasitas, r.lokasi
            FROM ruangan r
            LEFT JOIN reservasi v
                   ON r.id_ruangan = v.id_ruangan
                  AND v.tanggal = ?
                  AND v.status <> 'ditolak'
                  AND (v.jam_mulai < ? AND v.jam_selesai > ?)
            WHERE r.status = 'aktif' AND v.id_reservasi IS NULL
            ORDER BY r.nama_ruangan ASC";
    return ambilSemua($conn, $sql, 'sss', [$tanggal, $jam_selesai, $jam_mulai]);
}

function cekJadwalBentrok(mysqli $conn, int $id_ruangan, string $tanggal, string $jam_mulai, string $jam_selesai, int $exclude_id = 0, bool $hanya_disetujui = false): bool {
    $sql = "SELECT COUNT(*) AS jumlah FROM reservasi
            WHERE id_ruangan = ?
              AND tanggal = ?
              AND (jam_mulai < ? AND jam_selesai > ?)
              AND id_reservasi != ?
              AND status " . ($hanya_disetujui ? "= 'disetujui'" : "<> 'ditolak'");
    $baris = ambilSatu($conn, $sql, 'isssi', [$id_ruangan, $tanggal, $jam_selesai, $jam_mulai, $exclude_id]);
    return (int)$baris['jumlah'] > 0;
}

function ambilReservasi(mysqli $conn, array $filter = [], int $batas = 0): array {
    $sql = "SELECT v.id_reservasi, v.id_ruangan, v.nama_pemohon, v.instansi, v.kegiatan,
                   v.tanggal, v.jam_mulai, v.jam_selesai, v.status, r.nama_ruangan
            FROM reservasi v
            JOIN ruangan r ON r.id_ruangan = v.id_ruangan
            WHERE v.nama_pemohon LIKE ?";
    $tipe = 's';
    $param = ['%' . ($filter['cari'] ?? '') . '%'];
    if (!empty($filter['id_ruangan'])) {
        $sql .= " AND v.id_ruangan = ?";
        $tipe .= 'i';
        $param[] = (int)$filter['id_ruangan'];
    }
    if (!empty($filter['status'])) {
        $sql .= " AND v.status = ?";
        $tipe .= 's';
        $param[] = $filter['status'];
    }
    if (!empty($filter['tanggal'])) {
        $sql .= " AND v.tanggal = ?";
        $tipe .= 's';
        $param[] = $filter['tanggal'];
    }
    $sql .= " ORDER BY v.tanggal DESC, v.jam_mulai DESC";
    if ($batas > 0) {
        $sql .= " LIMIT " . $batas;
    }
    return ambilSemua($conn, $sql, $tipe, $param);
}

function ambilReservasiById(mysqli $conn, int $id): ?array {
    $sql = "SELECT id_reservasi, id_ruangan, nama_pemohon, instansi, kegiatan,
                   tanggal, jam_mulai, jam_selesai, status
            FROM reservasi
            WHERE id_reservasi = ?";
    return ambilSatu($conn, $sql, 'i', [$id]);
}

function simpanReservasi(mysqli $conn, array $data): int {
    $sql = "INSERT INTO reservasi (id_ruangan, nama_pemohon, instansi, kegiatan, tanggal, jam_mulai, jam_selesai)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = jalankan($conn, $sql, 'issssss', [
        (int)$data['id_ruangan'],
        $data['nama_pemohon'],
        $data['instansi'],
        $data['kegiatan'],
        $data['tanggal'],
        $data['jam_mulai'],
        $data['jam_selesai'],
    ]);
    return $stmt->insert_id;
}

function ubahReservasi(mysqli $conn, int $id, array $data): void {
    $sql = "UPDATE reservasi
            SET id_ruangan = ?, nama_pemohon = ?, instansi = ?, kegiatan = ?,
                tanggal = ?, jam_mulai = ?, jam_selesai = ?
            WHERE id_reservasi = ?";
    jalankan($conn, $sql, 'issssssi', [
        (int)$data['id_ruangan'],
        $data['nama_pemohon'],
        $data['instansi'],
        $data['kegiatan'],
        $data['tanggal'],
        $data['jam_mulai'],
        $data['jam_selesai'],
        $id,
    ]);
}

function ubahStatusReservasi(mysqli $conn, int $id, string $status): void {
    jalankan($conn, "UPDATE reservasi SET status = ? WHERE id_reservasi = ?", 'si', [$status, $id]);
}

function hapusReservasi(mysqli $conn, int $id): void {
    jalankan($conn, "DELETE FROM reservasi WHERE id_reservasi = ?", 'i', [$id]);
}

function hitungStatus(mysqli $conn): array {
    $hasil = ['total' => 0, 'disetujui' => 0, 'menunggu' => 0, 'ditolak' => 0];
    $sql = "SELECT status, COUNT(*) AS jumlah FROM reservasi GROUP BY status";
    foreach (ambilSemua($conn, $sql) as $baris) {
        $hasil[$baris['status']] = (int)$baris['jumlah'];
        $hasil['total'] += (int)$baris['jumlah'];
    }
    return $hasil;
}

function rekapPerRuangan(mysqli $conn, string $awal, string $akhir): array {
    $sql = "SELECT r.nama_ruangan,
                   COUNT(v.id_reservasi) AS total,
                   COALESCE(SUM(v.status = 'disetujui'), 0) AS disetujui,
                   COALESCE(SUM(v.status = 'menunggu'), 0) AS menunggu,
                   COALESCE(SUM(v.status = 'ditolak'), 0) AS ditolak,
                   COALESCE(SUM(CASE WHEN v.status = 'disetujui'
                        THEN TIME_TO_SEC(TIMEDIFF(v.jam_selesai, v.jam_mulai)) END), 0) / 3600 AS jam
            FROM ruangan r
            LEFT JOIN reservasi v ON v.id_ruangan = r.id_ruangan AND v.tanggal BETWEEN ? AND ?
            GROUP BY r.id_ruangan, r.nama_ruangan
            ORDER BY r.nama_ruangan";
    return ambilSemua($conn, $sql, 'ss', [$awal, $akhir]);
}

function rekapPerBulan(mysqli $conn, string $awal, string $akhir): array {
    $sql = "SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
                   COUNT(*) AS total,
                   SUM(status = 'disetujui') AS disetujui,
                   SUM(status = 'menunggu') AS menunggu,
                   SUM(status = 'ditolak') AS ditolak
            FROM reservasi
            WHERE tanggal BETWEEN ? AND ?
            GROUP BY bulan
            ORDER BY bulan";
    return ambilSemua($conn, $sql, 'ss', [$awal, $akhir]);
}
