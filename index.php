<?php

require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Authorization.php';
require_once __DIR__ . '/classes/AlatCamping.php';
require_once __DIR__ . '/classes/Tenda.php';
require_once __DIR__ . '/classes/SleepingBag.php';
require_once __DIR__ . '/classes/Pelanggan.php';
require_once __DIR__ . '/classes/Penyewaan.php';


session_start();

$auth = new Auth();
$akses = new Authorization();

$auth->cekLogin();

$fileAlat = __DIR__ . '/data_alat.json';

// Membaca data alat
if (!isset($_SESSION['alat'])) {

    if (file_exists($fileAlat)) {
        $dataAlat = json_decode(file_get_contents($fileAlat), true);

        $_SESSION['alat'] = [];

        if (is_array($dataAlat)) {
            foreach ($dataAlat as $data) {
                if ($data['jenis'] == "Tenda") {
                    $_SESSION['alat'][] = new Tenda(
                        $data['nama'],
                        $data['harga'],
                        $data['stok'],
                        $data['detail']
                    );
                } else {
                    $_SESSION['alat'][] = new SleepingBag(
                        $data['nama'],
                        $data['harga'],
                        $data['stok'],
                        $data['detail']
                    );
                }
            }
        }
    } else {
        $_SESSION['alat'] = [
            new Tenda("Tenda Dome", 50000, 5, 4),
            new Tenda("Tenda Family", 85000, 3, 6),
            new SleepingBag("Sleeping Bag Polar", 20000, 10, "Polar")
        ];
    }
}
$pesan = "";
$fileStruk = __DIR__ . '/data_struk.json';

$struk = null;

if ($_SESSION['role'] == "admin") {
    if (file_exists($fileStruk)) {
        $struk = json_decode(file_get_contents($fileStruk), true);
    }
} else {
    $struk = $_SESSION['struk'] ?? null;
}


// Tambah alat (Admin)
if (isset($_POST['tambah']) && $akses->bolehMengelolaAlat()) {
    $nama = trim($_POST['nama']);
    $jenis = $_POST['jenis'];
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];
    $detail = trim($_POST['detail']);

    if ($nama == "" || $harga <= 0 || $stok < 0 || $detail == "") {
        $pesan = "Data tidak boleh kosong!";
    } elseif ($jenis == "Tenda") {
        $_SESSION['alat'][] = new Tenda(
            $nama, $harga, $stok, (int) $detail
        );

        $pesan = "Tenda berhasil ditambahkan!";
    } else {
        $_SESSION['alat'][] = new SleepingBag(
            $nama, $harga, $stok, $detail
        );

        $pesan = "Alat berhasil ditambahkan!";
    }
}

// Hapus alat (Admin)
if (isset($_POST['hapus']) && $akses->bolehMengelolaAlat()) {
    $index = (int) $_POST['index'];

    if (isset($_SESSION['alat'][$index])) {
        unset($_SESSION['alat'][$index]);
        $_SESSION['alat'] = array_values($_SESSION['alat']);

        $pesan = "Alat berhasil dihapus!";
    }
}

// Edit alat (Admin)
if (isset($_POST['edit']) && $akses->bolehMengelolaAlat()) {
    $index = (int) $_POST['index'];

    if (isset($_SESSION['alat'][$index])) {
        $alat = $_SESSION['alat'][$index];

        $nama = trim($_POST['nama']);
        $harga = (int) $_POST['harga'];
        $stok = (int) $_POST['stok'];

        if ($nama == "" || $harga <= 0 || $stok < 0) {
            $pesan = "Data edit tidak valid!";
        } else {
            if ($alat instanceof Tenda) {
                preg_match('/\d+/', $alat->getJenis(), $hasil);
                $kapasitas = (int) ($hasil[0] ?? 1);

                $_SESSION['alat'][$index] = new Tenda(
                    $nama, $harga, $stok, $kapasitas
                );
            } else {
                $bahan = str_replace(
                    "Sleeping bag berbahan ",
                    "",
                    $alat->getJenis()
                );

                $_SESSION['alat'][$index] = new SleepingBag(
                    $nama, $harga, $stok, $bahan
                );
            }

            $pesan = "Data berhasil diubah!";
        }
    }
}

// Penyewaan (Admin dan User)
if (isset($_POST['sewa']) && $akses->bolehMenyewa()) {
    $nama = trim($_POST['nama']);
    $telepon = trim($_POST['telepon']);
    $index = (int) $_POST['alat'];
    $hari = (int) $_POST['hari'];
    $jumlah = (int) $_POST['jumlah'];

    if (
        $nama == "" || $telepon == "" ||
        $hari <= 0 || $jumlah <= 0 ||
        !isset($_SESSION['alat'][$index])
    ) {
        $pesan = "Isi data penyewaan dengan benar!";
    } else {
        $alat = $_SESSION['alat'][$index];

        if ($alat->kurangiStok($jumlah)) {
            $pelanggan = new Pelanggan($nama, $telepon);

            $subtotal = $alat->getHargaPerHari() * $hari * $jumlah;

            $total = Penyewaan::hitungTotal(
                $alat->getHargaPerHari(),
                $hari,
                $jumlah
            );

            $struk = [
                'nama' => $pelanggan->getNama(),
                'telepon' => $pelanggan->getNomorTelepon(),
                'alat' => $alat->getNama(),
                'jumlah' => $jumlah,
                'hari' => $hari,
                'subtotal' => $subtotal,
                'total' => $total
            ]; $_SESSION['struk'] = $struk;
            $alat->catatAktivitas(
    "Disewa oleh " . $pelanggan->getNama() .
    " sebanyak " . $jumlah . " unit selama " . $hari . " hari."
);

file_put_contents(
    $fileStruk,
    json_encode($struk, JSON_PRETTY_PRINT)
);
        } else {
            $pesan = "Stok alat tidak mencukupi!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Camping Rental</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Camping Rental</h1>
    <p>Sistem Penyewaan Alat Camping</p>

    <div class="akun">
        Login sebagai:
        <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>
        (<?php echo htmlspecialchars($_SESSION['role']); ?>)

        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">

    <h2>Daftar Alat Camping</h2>

    <div class="daftar-alat">

        <?php foreach ($_SESSION['alat'] as $i => $alat) { ?>

            <div class="card">

                <h3><?php echo htmlspecialchars($alat->getNama()); ?></h3>

                <p>
                    Jenis:
                    <?php echo htmlspecialchars($alat->getJenis()); ?>
                </p>

                <p>
                    Harga:
                    Rp<?php echo number_format(
                        $alat->getHargaPerHari(), 0, ',', '.'
                    ); ?>
                </p>

                <p>Stok: <?php echo $alat->getStok(); ?></p>
                <div class="riwayat">
    <?php $alat->tampilkanRiwayatAktivitas(); ?>
</div>

                <?php if ($akses->bolehMengelolaAlat()) { ?>

                    <form method="POST">
                        <h3>Edit Alat</h3>

                        <input type="hidden" name="index"
                            value="<?php echo $i; ?>">

                        <label>Nama Alat</label>
                        <input type="text" name="nama"
                            value="<?php echo htmlspecialchars(
                                $alat->getNama()
                            ); ?>" required>

                        <label>Harga</label>
                        <input type="number" name="harga"
                            value="<?php echo $alat->getHargaPerHari(); ?>"
                            min="1" required>

                        <label>Stok</label>
                        <input type="number" name="stok"
                            value="<?php echo $alat->getStok(); ?>"
                            min="0" required>

                        <button type="submit" name="edit">
                            Simpan Perubahan
                        </button>
                    </form>

                    <form method="POST">
                        <input type="hidden" name="index"
                            value="<?php echo $i; ?>">

                        <button type="submit" name="hapus"
                            class="hapus"
                            onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus Alat
                        </button>
                    </form>

                <?php } ?>

            </div>

        <?php } ?>

    </div>

    <?php if ($akses->bolehMengelolaAlat()) { ?>

        <form method="POST" class="form">
            <h2>Tambah Alat Camping</h2>

            <label>Nama Alat</label>
            <input type="text" name="nama" required>

            <label>Jenis Alat</label>
            <select name="jenis">
                <option value="Tenda">Tenda</option>
                <option value="SleepingBag">Sleeping Bag</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            <label>Harga per Hari</label>
            <input type="number" name="harga" min="1" required>

            <label>Stok</label>
            <input type="number" name="stok" min="0" required>

            <label>Kapasitas / Detail</label>
            <input type="text" name="detail" required>

            <button type="submit" name="tambah">
                Tambah Alat
            </button>
        </form>

    <?php } ?>

    <form method="POST" class="form">
   <?php if ($_SESSION['role'] == "user") { ?>

<form method="POST" class="form">

    <h2>Form Penyewaan</h2>

    <label>Nama Pelanggan</label>
    <input type="text" name="nama" required>

    <label>Nomor Telepon</label>
    <input type="text" name="telepon" required>

    <label>Pilih Alat</label>
    <select name="alat" required>
        <option value="">-- Pilih Alat --</option>

        <?php foreach ($_SESSION['alat'] as $i => $alat) { ?>
            <?php if ($alat->getStok() > 0) { ?>
                <option value="<?php echo $i; ?>">
                    <?php echo $alat->getNama(); ?>
                    - Rp<?php echo number_format($alat->getHargaPerHari()); ?>
                    (Stok: <?php echo $alat->getStok(); ?>)
                </option>
            <?php } ?>
        <?php } ?>

    </select>

    <label>Lama Sewa (Hari)</label>
    <input type="number" name="hari" min="1" required>

    <label>Jumlah Alat</label>
    <input type="number" name="jumlah" min="1" required>

    <button type="submit" name="sewa">Sewa Sekarang</button>

</form>

<?php } ?>

    <?php if ($struk != null) { ?>

        <div class="struk">
            <h2>Struk Penyewaan</h2>

            <p>Nama: <?php echo htmlspecialchars($struk['nama']); ?></p>

            <p>Telepon:
                <?php echo htmlspecialchars($struk['telepon']); ?>
            </p>

            <p>Alat: <?php echo htmlspecialchars($struk['alat']); ?></p>

            <p>Jumlah: <?php echo $struk['jumlah']; ?> unit</p>

            <p>Lama Sewa: <?php echo $struk['hari']; ?> hari</p>

            <p>Subtotal: Rp<?php echo number_format(
                $struk['subtotal'], 0, ',', '.'
            ); ?></p>

            <p>Biaya Admin: Rp5.000</p>

            <h3>Total: Rp<?php echo number_format(
                $struk['total'], 0, ',', '.'
            ); ?></h3>
        </div>

    <?php } 
$dataSimpan = [];

foreach ($_SESSION['alat'] as $alat) {
    if ($alat instanceof Tenda) {
        preg_match('/\d+/', $alat->getJenis(), $hasil);
        $detail = (int) ($hasil[0] ?? 1);
        $jenis = "Tenda";
    } else {
        $detail = str_replace(
            "Sleeping bag berbahan ",
            "",
            $alat->getJenis()
        );
        $jenis = "SleepingBag";
    }

    $dataSimpan[] = [
        'nama' => $alat->getNama(),
        'jenis' => $jenis,
        'harga' => $alat->getHargaPerHari(),
        'stok' => $alat->getStok(),
        'detail' => $detail
    ];
}

file_put_contents(
    $fileAlat,
    json_encode($dataSimpan, JSON_PRETTY_PRINT)
);
?>

</div>

</body>
</html>