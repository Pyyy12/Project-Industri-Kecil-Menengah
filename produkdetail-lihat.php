<?php
include '../koneksi.php';

if (isset($_GET['NomorSJ'])) {
    $NomorSJ = $_GET['NomorSJ'];
    $query = mysqli_query($conn, "SELECT SJ.*, customer.Nama as NamaCustomer, customer.Alamat, pegawai.Nama as NamaPegawai FROM surat_jalan SJ
JOIN customer ON SJ.IDCustomer = customer.IDCustomer 
JOIN pegawai ON SJ.IDPegawai = pegawai.IDPegawai WHERE NomorSJ = '$NomorSJ'");
    $data = mysqli_fetch_array($query);

    if ($data) {
        $Tgl_Surat = date('d/m/Y', strtotime($data['Tgl_Surat']));
        $Tgl_Pengirim = date('d/m/Y', strtotime($data['Tgl_Pengirim']));
        $Tgl_Menerima = date('d/m/Y', strtotime($data['Tgl_Menerima']));
    } else {
        die("Surat Jalan tidak ditemukan.");
    }
} else {
    die("NomorSJ tidak disediakan.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Surat Jalan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Efek hover tombol */
        .btn {
            transition: all 0.3s ease;
        }
        .btn:hover {
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            transform: scale(1.05);
        }
        .btn-tambah {
            background-color: #16a34a; /* hijau */
            color: white;
        }
        .btn-tambah:hover {
            background-color: #15803d;
        }
        .btn-cetak {
            background-color: #f59e0b; /* kuning */
            color: white;
        }
        .btn-cetak:hover {
            background-color: #b45309;
        }
        .btn-ubah {
            background-color: #3b82f6; /* biru */
            color: white;
        }
        .btn-ubah:hover {
            background-color: #2563eb;
        }
        .btn-hapus {
            background-color: #ef4444; /* merah */
            color: white;
        }
        .btn-hapus:hover {
            background-color: #b91c1c;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
<div class="flex">
    <?php include '../sidebar.php'; ?>

    <div class="flex-1 min-h-screen">
        <?php include '../navbar.php'; ?>

        <main class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold text-gray-800">Detail Produk: <?php echo htmlspecialchars($data['NomorSJ']); ?></h2>
                <a href="suratjalan-lihat.php" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">Kembali</a>
            </div>

            <!-- Info Surat Jalan -->
            <div class="bg-white shadow rounded-lg p-6 mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-500">NomorSJ</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['NomorSJ'] ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Customer</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['NamaCustomer'] ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Pegawai</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['NamaPegawai'] ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Tanggal Surat</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $Tgl_Surat ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Tanggal Pengirim</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $Tgl_Pengirim ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Jam Pengirim</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['Jam_Pengirim'] ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Tanggal Menerima</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $Tgl_Menerima ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Jam Menerima</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['Jam_Menerima'] ?>" readonly>
                </div>
                
            </div>

            <!-- Tombol Tambah dan Cetak -->
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-700">Detail Produk</h3>
                <div>
                    <a href="produkdetail-tambah.php?NomorSJ=<?= urlencode($NomorSJ) ?>" class="btn btn-tambah px-4 py-2 rounded text-sm">Tambah</a>
                    <a href="detailcetak.php?NomorSJ=<?= urlencode($NomorSJ) ?>" class="btn btn-cetak px-4 py-2 rounded text-sm ml-2">Cetak</a>
                </div>
            </div>

            <!-- Tabel Produk -->
            <div class="overflow-x-auto bg-white shadow rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm text-center">
                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="px-4 py-2">No</th>                           
                            <th class="px-4 py-2">Nama Produk</th>
                            <th class="px-4 py-2">Jumlah</th>
                            <th class="px-4 py-2">Keterangan</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php
                    include '../koneksi.php';

                    $index = 1;
                    $query = mysqli_query($conn, "SELECT B.IDProduk, B.Nama_Produk, DB.Jumlah, N.NomorSJ, DB.Keterangan
                                              FROM surat_jalan N
                                              JOIN detail_produk DB ON N.NomorSJ = DB.NomorSJ
                                              JOIN produk B ON DB.IDProduk = B.IDProduk
                                              WHERE N.NomorSJ = '$NomorSJ'");

                    $jumlah_rp = 0; // Inisialisasi grand total

                    while ($data_barang = mysqli_fetch_array($query)) {

                        $updateFakturQuery = "UPDATE detail_produk SET Jumlah  WHERE NomorSJ = '$NomorSJ'";
                        mysqli_query($conn, $updateFakturQuery);
                    ?>

                        <tr>
                            <td><?php echo htmlspecialchars($index++); ?></td>
                            <td><?php echo htmlspecialchars($data_barang['Nama_Produk']); ?></td>
                            <td><?php echo htmlspecialchars($data_barang['Jumlah']); ?></td>
                            <td><?php echo htmlspecialchars($data_barang['Keterangan']); ?></td>
                            
                                <td class="px-4 py-2">
                                <a href="produkdetail-ubah.php?NomorSJ=<?= urlencode($data_barang['NomorSJ']) ?>&IDProduk=<?= urlencode($data_barang['IDProduk']) ?>"
                                   class="btn btn-ubah px-3 py-1 rounded text-xs">Ubah</a>
                                <a href="produkdetail-hapus.php?NomorSJ=<?= urlencode($data_barang['NomorSJ']) ?>&IDProduk=<?= urlencode($data_barang['IDProduk']) ?>"
                                   onclick="return confirm('Yakin hapus?')"
                                   class="btn btn-hapus px-3 py-1 rounded text-xs ml-2">Hapus</a>
                            </td>
                        </tr>

                    <?php } ?>

                        
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
</body>
</html>
