<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$current_page = basename($uri);
$base_url = "/PTGAYUWicaksono/"; // Ganti sesuai nama folder root
?>

<aside id="sidebar"
  class="fixed md:static z-30 flex flex-col justify-between h-screen w-64 bg-white border-r border-gray-200 shadow-lg transform md:translate-x-0 -translate-x-full transition-transform duration-300">
  
  <!-- Bagian atas: Logo + Menu -->
  <div>
    <!-- Logo dan Judul -->
    <div class="flex flex-col items-center justify-center h-28 border-b border-gray-200 p-3 space-y-1">
      <img src="<?= $base_url ?>img/gayu.png" alt="Logo"
           class="w-16 h-16 object-contain rounded-full shadow-md transition duration-300 hover:scale-105" />
      <h1 class="text-lg font-extrabold text-indigo-600">PT Gayu Wicaksono</h1>
    </div>

    <!-- Navigasi Menu -->
    <nav class="p-4">
      <ul class="space-y-2">

        <!-- Menu Home -->
        <li>
          <a href="<?= $base_url ?>home.php"
             class="flex items-center px-6 py-3 border-b
             <?= $current_page === 'home.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-300 text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 hover:border-indigo-600 hover:scale-105 hover:shadow-lg' ?> group transition-all duration-300 ease-in-out rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3 <?= $current_page === 'home.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l7-7m0 0l7 7m-7-7v18" />
            </svg>
            <span class="font-medium">Home</span>
          </a>
        </li>

        <!-- Menu Customer -->
        <li>
          <a href="<?= $base_url ?>customer/customer-lihat.php"
             class="flex items-center px-6 py-3 border-b
             <?= $current_page === 'customer-lihat.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-300 text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 hover:border-indigo-600 hover:scale-105 hover:shadow-lg' ?> group transition-all duration-300 ease-in-out rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3 <?= $current_page === 'customer-lihat.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.7 6.879 1.904M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="font-medium">Customer</span>
          </a>
        </li>

        <!-- Menu Pegawai -->
        <li>
          <a href="<?= $base_url ?>pegawai/pegawai-lihat.php"
             class="flex items-center px-6 py-3 border-b
             <?= $current_page === 'pegawai-lihat.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-300 text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 hover:border-indigo-600 hover:scale-105 hover:shadow-lg' ?> group transition-all duration-300 ease-in-out rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3 <?= $current_page === 'pegawai-lihat.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.5 0 4.847.7 6.879 1.904M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="font-medium">Pegawai</span>
          </a>
        </li>

        <!-- Menu Produk -->
        <li>
          <a href="<?= $base_url ?>produk/produk-lihat.php"
             class="flex items-center px-6 py-3 border-b
             <?= $current_page === 'produk-lihat.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-300 text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 hover:border-indigo-600 hover:scale-105 hover:shadow-lg' ?> group transition-all duration-300 ease-in-out rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3 <?= $current_page === 'produk-lihat.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V5a2 2 0 00-2-2H6a2 2 0 00-2 2v8m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6" />
            </svg>
            <span class="font-medium">Produk</span>
          </a>
        </li>

        <!-- Menu Invoice -->
        <li>
          <a href="<?= $base_url ?>invoice/invoice-lihat.php"
             class="flex items-center px-6 py-3 border-b
             <?= $current_page === 'invoice-lihat.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-300 text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 hover:border-indigo-600 hover:scale-105 hover:shadow-lg' ?> group transition-all duration-300 ease-in-out rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3 <?= $current_page === 'invoice-lihat.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6h6v6m-6 4h6a2 2 0 002-2v-8a2 2 0 00-2-2h-6a2 2 0 00-2 2v8a2 2 0 002 2z" />
            </svg>
            <span class="font-medium">Invoice</span>
          </a>
        </li>

        <!-- Menu Surat Jalan -->
        <li>
          <a href="<?= $base_url ?>surat_jalan/suratjalan-lihat.php"
             class="flex items-center px-6 py-3 border-b
             <?= $current_page === 'suratjalan-lihat.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-300 text-gray-700 hover:bg-indigo-100 hover:text-indigo-700 hover:border-indigo-600 hover:scale-105 hover:shadow-lg' ?> group transition-all duration-300 ease-in-out rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3 <?= $current_page === 'suratjalan-lihat.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m1-4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2z" />
            </svg>
            <span class="font-medium">Surat Jalan</span>
          </a>
        </li>

        <!-- Menu Logout -->
        <li>
  <a href="<?= $base_url ?>index.php"
     onclick="return confirmLogout(event)"
     class="flex items-center px-6 py-3 border-b
     <?= $current_page === 'index.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-300 text-gray-700 hover:bg-red-100 hover:text-red-600 hover:border-red-400 hover:scale-105 hover:shadow-lg' ?> group transition-all duration-300 ease-in-out rounded-md">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3 <?= $current_page === 'index.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-red-600' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
    </svg>
    <span class="font-medium">Logout</span>
  </a>
</li>

      </ul>
    </nav>
  </div>
</aside>
<script>
  function confirmLogout(event) {
    const confirmation = confirm("Apakah kamu yakin ingin logout?");
    if (!confirmation) {
      event.preventDefault(); // Batalkan redirect jika tidak setuju
      return false;
    }
    return true;
  }
</script>
