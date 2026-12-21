const products = [
  {id:1,name:"Laptop Pro 14",description:"Laptop ringan untuk produktivitas, pekerjaan, dan aktivitas kreatif.",category:"Elektronik",image:"https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80",price:14500000},
  {id:2,name:"Smartphone Nova",description:"Ponsel dengan layar jernih dan performa responsif untuk sehari-hari.",category:"Elektronik",image:"https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=80",price:5200000},
  {id:3,name:"Headphone Studio",description:"Headphone nyaman dengan suara detail untuk musik dan bekerja.",category:"Elektronik",image:"https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80",price:850000},
  {id:4,name:"Smartwatch Active",description:"Jam pintar untuk memantau aktivitas dan notifikasi harian.",category:"Elektronik",image:"https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80",price:1250000},
  {id:5,name:"Keyboard Mechanical",description:"Keyboard mekanis dengan sensasi mengetik nyaman dan presisi.",category:"Elektronik",image:"https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=80",price:675000},
  {id:6,name:"Mouse Wireless",description:"Mouse nirkabel ergonomis untuk meja kerja yang lebih rapi.",category:"Elektronik",image:"https://images.unsplash.com/photo-1527814050087-3793815479db?auto=format&fit=crop&w=800&q=80",price:185000},
  {id:7,name:"Speaker Bluetooth",description:"Speaker portabel dengan suara bertenaga untuk menemani perjalanan.",category:"Elektronik",image:"https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=800&q=80",price:430000},
  {id:8,name:"Kamera Mirrorless",description:"Kamera ringkas untuk mengabadikan foto dan video berkualitas.",category:"Elektronik",image:"https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80",price:9800000},
  {id:9,name:"Tablet 10 inci",description:"Tablet serbaguna untuk membaca, belajar, dan hiburan.",category:"Elektronik",image:"https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=800&q=80",price:3600000},
  {id:10,name:"Power Bank 20000mAh",description:"Daya cadangan praktis untuk mengisi perangkat saat bepergian.",category:"Elektronik",image:"https://images.unsplash.com/photo-1609592806596-b43bada2f2?auto=format&fit=crop&w=800&q=80",price:295000},
  {id:11,name:"Kaos Basic",description:"Kaos kasual berbahan lembut untuk digunakan setiap hari.",category:"Fashion",image:"https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=80",price:99000},
  {id:12,name:"Kemeja Oxford",description:"Kemeja versatile untuk tampilan rapi saat kerja atau santai.",category:"Fashion",image:"https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80",price:229000},
  {id:13,name:"Jaket Denim",description:"Jaket denim klasik yang mudah dipadukan dengan berbagai gaya.",category:"Fashion",image:"https://images.unsplash.com/photo-1543076447-215ad9ba6923?auto=format&fit=crop&w=800&q=80",price:399000},
  {id:14,name:"Celana Chino",description:"Celana potongan modern yang nyaman untuk aktivitas harian.",category:"Fashion",image:"https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=800&q=80",price:279000},
  {id:15,name:"Hoodie Fleece",description:"Hoodie hangat dengan bahan fleece lembut dan nyaman.",category:"Fashion",image:"https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=800&q=80",price:315000},
  {id:16,name:"Sneakers Urban",description:"Sepatu kasual dengan desain minimalis untuk keseharian.",category:"Fashion",image:"https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80",price:599000},
  {id:17,name:"Tas Ransel",description:"Tas ransel multifungsi dengan ruang penyimpanan yang luas.",category:"Fashion",image:"https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80",price:349000},
  {id:18,name:"Topi Baseball",description:"Topi simpel untuk melengkapi gaya kasual dan aktivitas luar.",category:"Fashion",image:"https://images.unsplash.com/photo-1588850561407-ed78c282e89b?auto=format&fit=crop&w=800&q=80",price:89000},
  {id:19,name:"Jam Tangan Classic",description:"Jam tangan bergaya klasik dengan tampilan elegan.",category:"Fashion",image:"https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=800&q=80",price:725000},
  {id:20,name:"Dompet Kulit",description:"Dompet ringkas dengan kompartemen kartu dan uang.",category:"Fashion",image:"https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=800&q=80",price:189000},
  {id:21,name:"Kopi Arabika",description:"Biji kopi arabika dengan aroma khas dan rasa seimbang.",category:"Makanan",image:"https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=800&q=80",price:95000},
  {id:22,name:"Teh Hijau Premium",description:"Teh hijau pilihan dengan karakter rasa ringan dan segar.",category:"Makanan",image:"https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=800&q=80",price:65000},
  {id:23,name:"Madu Hutan",description:"Madu dengan cita rasa alami untuk pelengkap makanan dan minuman.",category:"Makanan",image:"https://images.unsplash.com/photo-1587049352851-8d4e89133924?auto=format&fit=crop&w=800&q=80",price:78000},
  {id:24,name:"Cokelat Dark",description:"Cokelat hitam dengan rasa kakao intens untuk pencinta cokelat.",category:"Makanan",image:"https://images.unsplash.com/photo-1548907040-4d42a0d8b8a?auto=format&fit=crop&w=800&q=80",price:45000},
  {id:25,name:"Granola Mix",description:"Campuran oat dan kacang untuk pilihan sarapan praktis.",category:"Makanan",image:"https://images.unsplash.com/photo-1517673132405-a56a62b18caf?auto=format&fit=crop&w=800&q=80",price:58000},
  {id:26,name:"Keripik Pisang",description:"Camilan renyah dengan rasa pisang yang gurih dan manis.",category:"Makanan",image:"https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=800&q=80",price:22000},
  {id:27,name:"Selai Stroberi",description:"Selai buah untuk roti, pastry, dan kreasi hidangan.",category:"Makanan",image:"https://images.unsplash.com/photo-1484723091739-30a097e8f929?auto=format&fit=crop&w=800&q=80",price:39000},
  {id:28,name:"Pasta Spaghetti",description:"Pasta pilihan yang cocok untuk berbagai resep masakan.",category:"Makanan",image:"https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&w=800&q=80",price:28000},
  {id:29,name:"Sereal Sarapan",description:"Sereal praktis untuk menu sarapan keluarga.",category:"Makanan",image:"https://images.unsplash.com/photo-1517673132405-a56a62b18caf?auto=format&fit=crop&w=800&q=80",price:42000},
  {id:30,name:"Kacang Almond",description:"Almond renyah untuk camilan atau tambahan menu sehat.",category:"Makanan",image:"https://images.unsplash.com/photo-1508061253366-f7da158b6d46?auto=format&fit=crop&w=800&q=80",price:87000},
  {id:31,name:"Lampu Meja",description:"Lampu meja minimalis untuk area belajar atau bekerja.",category:"Rumah",image:"https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=800&q=80",price:175000},
  {id:32,name:"Bantal Sofa",description:"Bantal dekoratif untuk menambah kenyamanan ruang keluarga.",category:"Rumah",image:"https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=800&q=80",price:89000},
  {id:33,name:"Botol Minum",description:"Botol minum reusable untuk menemani aktivitas harian.",category:"Rumah",image:"https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=80",price:65000},
  {id:34,name:"Tanaman Monstera",description:"Tanaman hias indoor untuk memberi nuansa segar di ruangan.",category:"Rumah",image:"https://images.unsplash.com/photo-1614594975525-e45190c55d0b?auto=format&fit=crop&w=800&q=80",price:135000},
  {id:35,name:"Rak Serbaguna",description:"Rak penyimpanan praktis untuk menjaga ruangan tetap rapi.",category:"Rumah",image:"https://images.unsplash.com/photo-1594620302200-9a762244a156?auto=format&fit=crop&w=800&q=80",price:249000},
  {id:36,name:"Karpet Minimalis",description:"Karpet lembut dengan desain sederhana untuk interior modern.",category:"Rumah",image:"https://images.unsplash.com/photo-1600166898405-da9535204843?auto=format&fit=crop&w=800&q=80",price:325000},
  {id:37,name:"Cangkir Keramik",description:"Cangkir keramik untuk menikmati kopi atau teh favorit.",category:"Rumah",image:"https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=800&q=80",price:55000},
  {id:38,name:"Jam Dinding",description:"Jam dinding modern sebagai penunjuk waktu sekaligus dekorasi.",category:"Rumah",image:"https://images.unsplash.com/photo-1563861826100-9cb868fdbe1c?auto=format&fit=crop&w=800&q=80",price:119000},
  {id:39,name:"Sprei Katun",description:"Sprei berbahan katun untuk kenyamanan waktu beristirahat.",category:"Rumah",image:"https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=800&q=80",price:285000},
  {id:40,name:"Organizer Meja",description:"Organizer untuk menyimpan alat tulis dan perlengkapan kerja.",category:"Rumah",image:"https://images.unsplash.com/photo-1497215842964-222b430dc094?auto=format&fit=crop&w=800&q=80",price:74000},
  {id:41,name:"Matras Yoga",description:"Matras anti-slip untuk yoga, peregangan, dan latihan ringan.",category:"Olahraga",image:"https://images.unsplash.com/photo-1592432678016-e910b452f9a2?auto=format&fit=crop&w=800&q=80",price:210000},
  {id:42,name:"Dumbbell 2kg",description:"Dumbbell praktis untuk latihan kekuatan di rumah.",category:"Olahraga",image:"https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=800&q=80",price:95000},
  {id:43,name:"Bola Sepak",description:"Bola sepak untuk latihan dan permainan bersama teman.",category:"Olahraga",image:"https://images.unsplash.com/photo-1614632537423-1e6c2e7e0b5?auto=format&fit=crop&w=800&q=80",price:165000},
  {id:44,name:"Raket Badminton",description:"Raket ringan untuk permainan rekreasi maupun latihan.",category:"Olahraga",image:"https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=800&q=80",price:275000},
  {id:45,name:"Sepatu Lari",description:"Sepatu lari dengan bantalan nyaman untuk latihan rutin.",category:"Olahraga",image:"https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80",price:685000},
  {id:46,name:"Tumbler Sport",description:"Tumbler ringan untuk menjaga kebutuhan minum saat olahraga.",category:"Olahraga",image:"https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=80",price:79000},
  {id:47,name:"Resistance Band",description:"Resistance band untuk variasi latihan kekuatan dan mobilitas.",category:"Olahraga",image:"https://images.unsplash.com/photo-1598289431512-b97b0917affc?auto=format&fit=crop&w=800&q=80",price:49000},
  {id:48,name:"Skipping Rope",description:"Tali skipping untuk latihan kardio yang mudah dilakukan.",category:"Olahraga",image:"https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=800&q=80",price:35000},
  {id:49,name:"Sarung Tangan Gym",description:"Sarung tangan olahraga untuk membantu kenyamanan saat latihan.",category:"Olahraga",image:"https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?auto=format&fit=crop&w=800&q=80",price:85000},
  {id:50,name:"Tas Olahraga",description:"Tas lapang untuk membawa pakaian dan perlengkapan olahraga.",category:"Olahraga",image:"https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=800&q=80",price:239000}
];

// 1. Mengambil elemen HTML menggunakan DOM.
const productList = document.getElementById("productList");
const categoryFilter = document.getElementById("categoryFilter");
const searchInput = document.getElementById("searchInput");
const resultInfo = document.getElementById("resultInfo");

// 2. Function untuk format harga Rupiah.
function formatRupiah(harga) {
  return "Rp " + harga.toLocaleString("id-ID");
}

// 3. Mengisi pilihan kategori dari array produk.
function tampilkanKategori() {
  const daftarKategori = [];

  products.forEach(function(product) {
    if (!daftarKategori.includes(product.category)) {
      daftarKategori.push(product.category);
    }
  });

  daftarKategori.forEach(function(kategori) {
    const option = document.createElement("option");
    option.value = kategori;
    option.textContent = kategori;
    categoryFilter.appendChild(option);
  });
}

// 4. Menampilkan produk menggunakan looping forEach.
function tampilkanProduk(dataProduk) {
  productList.innerHTML = "";
  resultInfo.textContent = "Menampilkan " + dataProduk.length + " produk";

  if (dataProduk.length === 0) {
    productList.innerHTML = '<div class="col-12"><p class="alert alert-warning">Produk tidak ditemukan.</p></div>';
    return;
  }

  dataProduk.forEach(function(product) {
    productList.innerHTML += `
      <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <div class="card product-card shadow-sm">
          <img src="${product.image}" class="product-image" alt="${product.name}"
               onerror="this.src='https://placehold.co/600x400?text=Gambar+Produk'">
          <div class="card-body">
            <span class="badge text-bg-light mb-2">${product.category}</span>
            <h2 class="h5">${product.name}</h2>
            <p class="text-secondary small">${product.description}</p>
            <p class="product-price mb-0">${formatRupiah(product.price)}</p>
          </div>
        </div>
      </div>
    `;
  });
}

// 5. Filter berdasarkan kategori dan pencarian nama produk.
function filterProduk() {
  const kategoriDipilih = categoryFilter.value;
  const kataKunci = searchInput.value.toLowerCase();

  const hasilFilter = products.filter(function(product) {
    const cocokKategori =
      kategoriDipilih === "Semua" || product.category === kategoriDipilih;
    const cocokNama = product.name.toLowerCase().includes(kataKunci);
    return cocokKategori && cocokNama;
  });

  tampilkanProduk(hasilFilter);
}

// 6. Event DOM: jalankan filter saat kategori atau input pencarian berubah.
categoryFilter.addEventListener("change", filterProduk);
searchInput.addEventListener("input", filterProduk);

// 7. Jalankan saat halaman pertama kali dibuka.
tampilkanKategori();
tampilkanProduk(products);
