<template>
  <div class="min-h-screen bg-gray-50">
    <div class="container-custom py-12">
      <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12" data-aos="fade-up">
          <h1 class="text-4xl md:text-5xl font-display font-bold text-primary-900 mb-4">
            Pertanyaan yang Sering Diajukan
          </h1>
          <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Temukan jawaban untuk pertanyaan umum tentang Danantara Indonesia, investasi nasional, dan transparansi keuangan.
          </p>
        </div>

        <!-- Search Box -->
        <div class="mb-8" data-aos="fade-up" data-aos-delay="100">
          <div class="relative">
            <input
              type="text"
              v-model="searchQuery"
              placeholder="Cari pertanyaan..."
              class="w-full px-6 py-4 pl-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            />
            <svg class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
        </div>

        <!-- Categories -->
        <div class="flex flex-wrap gap-2 mb-8" data-aos="fade-up" data-aos-delay="200">
          <button
            v-for="cat in categories"
            :key="cat.id"
            @click="selectedCategory = cat.id"
            :class="[
              'px-4 py-2 rounded-full text-sm font-medium transition-colors',
              selectedCategory === cat.id
                ? 'bg-primary-600 text-white'
                : 'bg-white text-gray-700 hover:bg-gray-100'
            ]"
          >
            {{ cat.label }}
          </button>
        </div>

        <!-- FAQ List -->
        <div class="space-y-4" data-aos="fade-up" data-aos-delay="300">
          <div
            v-for="(item, index) in filteredFaqs"
            :key="index"
            class="bg-white rounded-lg shadow-md overflow-hidden"
          >
            <button
              @click="toggleFaq(index)"
              class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors"
            >
              <span class="font-semibold text-gray-900 pr-4">{{ item.question }}</span>
              <svg
                :class="[
                  'w-5 h-5 text-primary-600 transform transition-transform flex-shrink-0',
                  openFaq === index ? 'rotate-180' : ''
                ]"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
            <transition
              enter-active-class="transition duration-200 ease-out"
              enter-from-class="opacity-0 -translate-y-2"
              enter-to-class="opacity-100 translate-y-0"
              leave-active-class="transition duration-150 ease-in"
              leave-from-class="opacity-100 translate-y-0"
              leave-to-class="opacity-0 -translate-y-2"
            >
              <div v-show="openFaq === index" class="px-6 pb-4">
                <div class="text-gray-600 leading-relaxed" v-html="item.answer"></div>
              </div>
            </transition>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="filteredFaqs.length === 0" class="text-center py-12">
          <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <p class="text-gray-600 text-lg mb-2">Tidak ada pertanyaan yang cocok</p>
          <p class="text-gray-500 text-sm">Coba kata kunci yang berbeda atau pilih kategori lain</p>
        </div>

        <!-- Contact CTA -->
        <div class="mt-12 bg-gradient-to-r from-primary-600 to-primary-800 rounded-lg p-8 text-center text-white" data-aos="fade-up">
          <h2 class="text-2xl font-bold mb-2">Tidak menemukan jawaban?</h2>
          <p class="mb-6 text-primary-100">Tim kami siap membantu Anda dengan pertanyaan lebih lanjut</p>
          <RouterLink
            to="/kontak"
            class="inline-flex items-center px-6 py-3 bg-white text-primary-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors"
          >
            Hubungi Kami
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
          </RouterLink>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import AOS from 'aos'

const searchQuery = ref('')
const selectedCategory = ref('all')
const openFaq = ref(null)

const categories = [
  { id: 'all', label: 'Semua' },
  { id: 'general', label: 'Umum' },
  { id: 'investment', label: 'Investasi' },
  { id: 'transparency', label: 'Transparansi' },
  { id: 'reports', label: 'Laporan' },
  { id: 'technical', label: 'Teknis' }
]

const faqs = [
  {
    category: 'general',
    question: 'Apa itu Danantara Indonesia?',
    answer: 'Danantara Indonesia adalah platform transparansi investasi nasional yang menyediakan informasi lengkap dan real-time mengenai seluruh proyek investasi strategis di Indonesia. Platform ini bertujuan meningkatkan akuntabilitas dan kepercayaan publik terhadap pengelolaan investasi negara.'
  },
  {
    category: 'general',
    question: 'Siapa yang dapat mengakses informasi di platform ini?',
    answer: 'Platform Danantara Indonesia dapat diakses oleh siapa saja - masyarakat umum, investor, peneliti, media, dan stakeholder lainnya. Kami berkomitmen untuk transparansi penuh dalam menyediakan data investasi nasional.'
  },
  {
    category: 'investment',
    question: 'Jenis investasi apa saja yang ditampilkan?',
    answer: 'Platform kami menampilkan berbagai jenis investasi termasuk:<ul class="list-disc ml-6 mt-2"><li>Infrastruktur (jalan tol, bandara, pelabuhan)</li><li>Energi dan pertambangan</li><li>Telekomunikasi dan digital</li><li>Industri manufaktur</li><li>Pariwisata dan properti</li><li>Proyek strategis nasional lainnya</li></ul>'
  },
  {
    category: 'investment',
    question: 'Bagaimana cara mengetahui status proyek investasi?',
    answer: 'Setiap proyek di platform kami memiliki indikator status yang jelas:<ul class="list-disc ml-6 mt-2"><li><strong>Planning</strong>: Tahap perencanaan</li><li><strong>Ongoing</strong>: Sedang berjalan</li><li><strong>Completed</strong>: Telah selesai</li><li><strong>Suspended</strong>: Ditunda sementara</li></ul>Anda dapat melihat detail lengkap termasuk timeline, progress, dan nilai investasi pada halaman detail proyek.'
  },
  {
    category: 'investment',
    question: 'Apakah saya bisa berinvestasi melalui platform ini?',
    answer: 'Platform Danantara Indonesia adalah portal informasi, bukan platform transaksi investasi. Untuk informasi peluang investasi atau kemitraan, silakan hubungi tim kami melalui halaman kontak atau email ke investor@danantara.id'
  },
  {
    category: 'transparency',
    question: 'Seberapa akurat data yang ditampilkan?',
    answer: 'Semua data di platform ini bersumber langsung dari BUMN, kementerian terkait, dan lembaga resmi pemerintah. Data diperbarui secara berkala dan melalui proses verifikasi ketat untuk memastikan akurasi dan validitas informasi.'
  },
  {
    category: 'transparency',
    question: 'Seberapa sering data diperbarui?',
    answer: 'Data statistik dan dashboard diperbarui setiap hari. Informasi proyek diperbarui minimal setiap bulan atau ketika ada perkembangan signifikan. Laporan keuangan dipublikasikan sesuai jadwal pelaporan resmi (triwulanan dan tahunan).'
  },
  {
    category: 'transparency',
    question: 'Bagaimana Danantara menjamin transparansi data?',
    answer: 'Kami menerapkan prinsip transparansi melalui:<ul class="list-disc ml-6 mt-2"><li>Publikasi data real-time yang dapat diakses publik</li><li>Sistem audit trail untuk semua perubahan data</li><li>Laporan keuangan terverifikasi auditor independen</li><li>Dashboard interaktif untuk visualisasi data</li><li>Mekanisme feedback dan pelaporan dari masyarakat</li></ul>'
  },
  {
    category: 'reports',
    question: 'Jenis laporan apa yang tersedia?',
    answer: 'Platform kami menyediakan berbagai jenis laporan:<ul class="list-disc ml-6 mt-2"><li><strong>Laporan Tahunan</strong>: Ringkasan komprehensif per tahun</li><li><strong>Laporan Triwulanan</strong>: Update berkala setiap 3 bulan</li><li><strong>Laporan Khusus</strong>: Analisis mendalam untuk proyek atau tema tertentu</li><li><strong>Laporan Keuangan</strong>: Audited financial statements</li></ul>Semua laporan dapat diunduh dalam format PDF.'
  },
  {
    category: 'reports',
    question: 'Bagaimana cara mengunduh laporan?',
    answer: 'Kunjungi halaman <a href="/laporan" class="text-primary-600 hover:underline">Laporan</a>, pilih laporan yang Anda butuhkan, kemudian klik tombol "Download PDF". Semua laporan tersedia gratis tanpa perlu registrasi.'
  },
  {
    category: 'reports',
    question: 'Apakah ada API untuk mengakses data?',
    answer: 'Ya, kami menyediakan REST API untuk developer dan institusi yang membutuhkan akses programmatik ke data kami. Untuk dokumentasi API dan API key, silakan hubungi tim teknis kami di tech@danantara.id'
  },
  {
    category: 'technical',
    question: 'Browser apa yang didukung?',
    answer: 'Platform Danantara Indonesia mendukung semua browser modern termasuk:<ul class="list-disc ml-6 mt-2"><li>Google Chrome (versi terbaru)</li><li>Mozilla Firefox (versi terbaru)</li><li>Safari (versi 12+)</li><li>Microsoft Edge (versi terbaru)</li></ul>Untuk pengalaman terbaik, gunakan browser dengan JavaScript diaktifkan.'
  },
  {
    category: 'technical',
    question: 'Apakah platform ini mobile-friendly?',
    answer: 'Ya, platform kami sepenuhnya responsif dan dioptimalkan untuk perangkat mobile (smartphone dan tablet). Anda dapat mengakses semua fitur termasuk peta interaktif, grafik, dan download laporan dari perangkat mobile.'
  },
  {
    category: 'technical',
    question: 'Bagaimana jika menemukan bug atau error?',
    answer: 'Kami sangat menghargai feedback Anda! Jika menemukan masalah teknis, silakan:<ul class="list-disc ml-6 mt-2"><li>Laporkan melalui halaman <a href="/kontak" class="text-primary-600 hover:underline">Kontak</a></li><li>Kirim email ke tech@danantara.id</li><li>Sertakan screenshot dan deskripsi masalah</li></ul>Tim teknis kami akan merespons dalam 1-2 hari kerja.'
  },
  {
    category: 'general',
    question: 'Bagaimana cara berlangganan newsletter?',
    answer: 'Saat ini fitur newsletter sedang dalam pengembangan. Untuk mendapatkan update terbaru, follow media sosial kami atau kunjungi halaman <a href="/berita" class="text-primary-600 hover:underline">Berita</a> secara berkala.'
  },
  {
    category: 'investment',
    question: 'Apakah ada proyek yang melibatkan kemitraan swasta?',
    answer: 'Ya, banyak proyek menggunakan skema Public-Private Partnership (PPP). Informasi detail tentang struktur kemitraan, pembagian investasi, dan kesempatan kolaborasi dapat dilihat pada halaman detail masing-masing proyek.'
  },
  {
    category: 'transparency',
    question: 'Bagaimana cara melaporkan ketidaksesuaian data?',
    answer: 'Jika Anda menemukan data yang tidak akurat atau ketidaksesuaian, silakan laporkan melalui:<ul class="list-disc ml-6 mt-2"><li>Email: report@danantara.id</li><li>Form kontak di website</li><li>Sertakan bukti atau referensi yang mendukung</li></ul>Setiap laporan akan ditinjau dan ditindaklanjuti maksimal 7 hari kerja.'
  }
]

const toggleFaq = (index) => {
  openFaq.value = openFaq.value === index ? null : index
}

const filteredFaqs = computed(() => {
  let result = faqs

  // Filter by category
  if (selectedCategory.value !== 'all') {
    result = result.filter(faq => faq.category === selectedCategory.value)
  }

  // Filter by search query
  if (searchQuery.value.trim()) {
    const query = searchQuery.value.toLowerCase()
    result = result.filter(faq =>
      faq.question.toLowerCase().includes(query) ||
      faq.answer.toLowerCase().includes(query)
    )
  }

  return result
})

onMounted(() => {
  AOS.init({
    duration: 800,
    once: true
  })
})
</script>
