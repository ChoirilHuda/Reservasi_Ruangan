<?php
function e($value) {
    return htmlspecialchars((string)$value);
}

function ambilData($conn, $sql) {
    $hasil = mysqli_query($conn, $sql);
    $data = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $data[] = $baris;
    }
    return $data;
}

function jam($waktu) {
    return substr($waktu, 0, 5);
}

function tanggalIndo($tanggal) {
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($tanggal);
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function badge($status) {
    $label = [
        'aktif'     => 'Aktif',
        'nonaktif'  => 'Nonaktif',
        'menunggu'  => 'Menunggu',
        'disetujui' => 'Disetujui',
        'ditolak'   => 'Ditolak',
    ];
    $teks = $status;
    if (isset($label[$status])) {
        $teks = $label[$status];
    }
    return '<span class="badge ' . e($status) . '">' . e($teks) . '</span>';
}

function ambilRuangan($conn, $cari = '') {
    $cari = mysqli_real_escape_string($conn, $cari);
    $sql = "SELECT id_ruangan, nama_ruangan, kapasitas, lokasi, status
            FROM ruangan";
    if ($cari !== '') {
        $sql .= " WHERE nama_ruangan LIKE '%$cari%' OR lokasi LIKE '%$cari%'";
    }
    $sql .= " ORDER BY nama_ruangan";
    return ambilData($conn, $sql);
}

function ambilRuanganById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT id_ruangan, nama_ruangan, kapasitas, lokasi, status
            FROM ruangan
            WHERE id_ruangan = $id";
    $hasil = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($hasil);
}

function simpanRuangan($conn, $data) {
    $nama      = mysqli_real_escape_string($conn, trim($data['nama_ruangan']));
    $kapasitas = (int)$data['kapasitas'];
    $lokasi    = mysqli_real_escape_string($conn, trim($data['lokasi']));
    $status    = mysqli_real_escape_string($conn, $data['status']);

    $sql = "INSERT INTO ruangan (nama_ruangan, kapasitas, lokasi, status)
            VALUES ('$nama', $kapasitas, '$lokasi', '$status')";
    mysqli_query($conn, $sql);
    return mysqli_insert_id($conn);
}

function ubahRuangan($conn, $id, $data) {
    $id        = (int)$id;
    $nama      = mysqli_real_escape_string($conn, trim($data['nama_ruangan']));
    $kapasitas = (int)$data['kapasitas'];
    $lokasi    = mysqli_real_escape_string($conn, trim($data['lokasi']));
    $status    = mysqli_real_escape_string($conn, $data['status']);

    $sql = "UPDATE ruangan
            SET nama_ruangan = '$nama', kapasitas = $kapasitas, lokasi = '$lokasi', status = '$status'
            WHERE id_ruangan = $id";
    return mysqli_query($conn, $sql);
}

function hapusRuangan($conn, $id) {
    $id = (int)$id;
    return mysqli_query($conn, "DELETE FROM ruangan WHERE id_ruangan = $id");
}

function ambilRuanganKosong($conn, $tanggal, $jam_mulai, $jam_selesai) {
    $sql = "SELECT id_ruangan, nama_ruangan, kapasitas, lokasi
            FROM ruangan
            WHERE status = 'aktif'
            ORDER BY nama_ruangan ASC";
    $semua_ruangan = ambilData($conn, $sql);

    $ruangan_kosong = [];
    foreach ($semua_ruangan as $r) {
        if (!cekJadwalBentrok($conn, $r['id_ruangan'], $tanggal, $jam_mulai, $jam_selesai)) {
            $ruangan_kosong[] = $r;
        }
    }
    return $ruangan_kosong;
}

function cekJadwalBentrok($conn, $id_ruangan, $tanggal, $jam_mulai, $jam_selesai, $exclude_id = 0, $hanya_disetujui = false) {
    $id_ruangan  = (int)$id_ruangan;
    $exclude_id  = (int)$exclude_id;
    $tanggal     = mysqli_real_escape_string($conn, $tanggal);
    $jam_mulai   = mysqli_real_escape_string($conn, $jam_mulai);
    $jam_selesai = mysqli_real_escape_string($conn, $jam_selesai);

    $kondisi_status = "status <> 'ditolak'";
    if ($hanya_disetujui) {
        $kondisi_status = "status = 'disetujui'";
    }

    $sql = "SELECT COUNT(*) AS jumlah FROM reservasi
            WHERE id_ruangan = $id_ruangan
              AND tanggal = '$tanggal'
              AND (jam_mulai < '$jam_selesai' AND jam_selesai > '$jam_mulai')
              AND id_reservasi != $exclude_id
              AND $kondisi_status";
    $hasil = mysqli_query($conn, $sql);
    $baris = mysqli_fetch_assoc($hasil);
    return (int)$baris['jumlah'] > 0;
}

function ambilReservasi($conn, $filter = [], $batas = 0) {
    $cari = '';
    if (isset($filter['cari'])) {
        $cari = $filter['cari'];
    }
    $cari = mysqli_real_escape_string($conn, $cari);

    $sql = "SELECT v.id_reservasi, v.id_ruangan, v.nama_pemohon, v.instansi, v.kegiatan,
                   v.tanggal, v.jam_mulai, v.jam_selesai, v.status, r.nama_ruangan
            FROM reservasi v
            JOIN ruangan r ON r.id_ruangan = v.id_ruangan
            WHERE v.nama_pemohon LIKE '%$cari%'";

    if (!empty($filter['id_ruangan'])) {
        $id_ruangan = (int)$filter['id_ruangan'];
        $sql .= " AND v.id_ruangan = $id_ruangan";
    }
    if (!empty($filter['status'])) {
        $status = mysqli_real_escape_string($conn, $filter['status']);
        $sql .= " AND v.status = '$status'";
    }
    if (!empty($filter['tanggal'])) {
        $tanggal = mysqli_real_escape_string($conn, $filter['tanggal']);
        $sql .= " AND v.tanggal = '$tanggal'";
    }

    $sql .= " ORDER BY v.tanggal DESC, v.jam_mulai DESC";

    $data = ambilData($conn, $sql);

    $batas = (int)$batas;
    if ($batas > 0) {
        $terbatas = [];
        foreach ($data as $baris) {
            if (count($terbatas) >= $batas) {
                break;
            }
            $terbatas[] = $baris;
        }
        return $terbatas;
    }

    return $data;
}

function ambilReservasiById($conn, $id) {
    $id = (int)$id;
    $sql = "SELECT id_reservasi, id_ruangan, nama_pemohon, instansi, kegiatan,
                   tanggal, jam_mulai, jam_selesai, status
            FROM reservasi
            WHERE id_reservasi = $id";
    $hasil = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($hasil);
}

function simpanReservasi($conn, $data) {
    $id_ruangan   = (int)$data['id_ruangan'];
    $nama_pemohon = mysqli_real_escape_string($conn, $data['nama_pemohon']);
    $instansi     = mysqli_real_escape_string($conn, $data['instansi']);
    $kegiatan     = mysqli_real_escape_string($conn, $data['kegiatan']);
    $tanggal      = mysqli_real_escape_string($conn, $data['tanggal']);
    $jam_mulai    = mysqli_real_escape_string($conn, $data['jam_mulai']);
    $jam_selesai  = mysqli_real_escape_string($conn, $data['jam_selesai']);

    $sql = "INSERT INTO reservasi (id_ruangan, nama_pemohon, instansi, kegiatan, tanggal, jam_mulai, jam_selesai)
            VALUES ($id_ruangan, '$nama_pemohon', '$instansi', '$kegiatan', '$tanggal', '$jam_mulai', '$jam_selesai')";
    mysqli_query($conn, $sql);
    return mysqli_insert_id($conn);
}

function ubahReservasi($conn, $id, $data) {
    $id           = (int)$id;
    $id_ruangan   = (int)$data['id_ruangan'];
    $nama_pemohon = mysqli_real_escape_string($conn, $data['nama_pemohon']);
    $instansi     = mysqli_real_escape_string($conn, $data['instansi']);
    $kegiatan     = mysqli_real_escape_string($conn, $data['kegiatan']);
    $tanggal      = mysqli_real_escape_string($conn, $data['tanggal']);
    $jam_mulai    = mysqli_real_escape_string($conn, $data['jam_mulai']);
    $jam_selesai  = mysqli_real_escape_string($conn, $data['jam_selesai']);

    $sql = "UPDATE reservasi
            SET id_ruangan = $id_ruangan, nama_pemohon = '$nama_pemohon', instansi = '$instansi',
                kegiatan = '$kegiatan', tanggal = '$tanggal', jam_mulai = '$jam_mulai', jam_selesai = '$jam_selesai'
            WHERE id_reservasi = $id";
    return mysqli_query($conn, $sql);
}

function ubahStatusReservasi($conn, $id, $status) {
    $id     = (int)$id;
    $status = mysqli_real_escape_string($conn, $status);
    return mysqli_query($conn, "UPDATE reservasi SET status = '$status' WHERE id_reservasi = $id");
}

function hapusReservasi($conn, $id) {
    $id = (int)$id;
    return mysqli_query($conn, "DELETE FROM reservasi WHERE id_reservasi = $id");
}

function hitungStatus($conn) {
    $hasil = ['total' => 0, 'disetujui' => 0, 'menunggu' => 0, 'ditolak' => 0];
    $data = ambilData($conn, "SELECT status FROM reservasi");
    foreach ($data as $baris) {
        $status = $baris['status'];
        if (isset($hasil[$status])) {
            $hasil[$status]++;
        }
        $hasil['total']++;
    }
    return $hasil;
}

function rekapPerRuangan($conn, $awal, $akhir) {
    $awal  = mysqli_real_escape_string($conn, $awal);
    $akhir = mysqli_real_escape_string($conn, $akhir);

    $rekap = [];
    foreach (ambilRuangan($conn) as $r) {
        $rekap[$r['id_ruangan']] = [
            'nama_ruangan' => $r['nama_ruangan'],
            'total'        => 0,
            'disetujui'    => 0,
            'menunggu'     => 0,
            'ditolak'      => 0,
            'jam'          => 0,
        ];
    }

    $sql = "SELECT id_ruangan, jam_mulai, jam_selesai, status
            FROM reservasi
            WHERE tanggal BETWEEN '$awal' AND '$akhir'";
    foreach (ambilData($conn, $sql) as $baris) {
        $id_ruangan = $baris['id_ruangan'];
        if (!isset($rekap[$id_ruangan])) {
            continue;
        }

        $rekap[$id_ruangan]['total']++;
        $status = $baris['status'];
        if (isset($rekap[$id_ruangan][$status])) {
            $rekap[$id_ruangan][$status]++;
        }
        if ($status === 'disetujui') {
            $selisih_detik = strtotime($baris['jam_selesai']) - strtotime($baris['jam_mulai']);
            $rekap[$id_ruangan]['jam'] += $selisih_detik / 3600;
        }
    }

    return array_values($rekap);
}

function rekapPerBulan($conn, $awal, $akhir) {
    $awal  = mysqli_real_escape_string($conn, $awal);
    $akhir = mysqli_real_escape_string($conn, $akhir);

    $sql = "SELECT tanggal, status
            FROM reservasi
            WHERE tanggal BETWEEN '$awal' AND '$akhir'
            ORDER BY tanggal ASC";

    $rekap = [];
    foreach (ambilData($conn, $sql) as $baris) {
        $bulan = substr($baris['tanggal'], 0, 7);
        if (!isset($rekap[$bulan])) {
            $rekap[$bulan] = [
                'bulan'     => $bulan,
                'total'     => 0,
                'disetujui' => 0,
                'menunggu'  => 0,
                'ditolak'   => 0,
            ];
        }

        $rekap[$bulan]['total']++;
        $status = $baris['status'];
        if (isset($rekap[$bulan][$status])) {
            $rekap[$bulan][$status]++;
        }
    }

    return array_values($rekap);
}
