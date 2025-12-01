
# Challenge 1: Data Mahasiswa

Penilaian dan masukan terkait tugas


## Penilaian

1. **Clean Code & Separation of Concerns (Nilai: 2/10)**
- Pelanggaran Struktur DOM: Kamu menempatkan tag `<style>` dan blok logika PHP di "tanah tak bertuan" (di antara penutup `</head>` dan pembuka `<body>`). Ini secara teknis bukan bagian dari standar HTML. Browser hanya "berbaik hati" memperbaikinya saat rendering.
- Logic Dump: letakkan `<style>` di dalam `<head>` bukan di luar.

2. **Best Practice & Standar HTML (Nilai: 3/10)**
Ada beberapa standar industri yang terlewat:

Penilaian : Buruk & Malas (Lazy Coding)
- Hotlinking Image: Menggunakan URL langsung dari Pinterest *(pinimg.com)* adalah praktik yang sangat buruk. Jika pemilik gambar menghapusnya atau Pinterest memblokir akses dari luarnya, websitemu akan rusak. Kamu menggantungkan nasib tampilan webumu pada server orang lain.

- Lazy Attributes:

    - `<title>Document</title>`: Kamu tidak mengubah judul default.

    - `alt="image"`: Atribut alt yang tidak berguna. Ini nilai nol untuk aksesibilitas.

- Sintaks PHP: `<?php endforeach?>` tanpa titik koma ; PHP membolehkan ini di tag penutup, tapi ini kebiasaan jorok (sloppy).

3. **Efektivitas & Performa (Nilai: 5/10)**
Penilaian: Berjalan karena keberuntungan, bukan kualitas

- Rendering: Kode ini berjalan, tetapi browser harus bekerja ekstra untuk menebak maksud struktur HTML-mu yang salah.

- External Requests: Memuat gambar dari server eksternal (Pinterest) biasanya lebih lambat daripada memuat dari folder lokal atau CDN yang dioptimalkan, dan berisiko broken link.


## Feedback

Kalau ada pertanyaan atau masukan, silakan ditanyakan di grup whatsapp.

