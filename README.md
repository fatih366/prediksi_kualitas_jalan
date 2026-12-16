# 🛣️ Klasifikasi Kondisi Permukaan Jalan Berbasis Citra Menggunakan Convolutional Neural Network

**By Kelompok 9**

### 👥 Anggota Kelompok 9

| No. | Nama Anggota | NIM |
|:---:|---|:---:|
| 1 | Kenzo William | F1G125036 |
| 2 | Jafar | F1G125034 |
| 3 | Fatihah Maulana | F1G125031 |


---


## 📂 Dokumentasi Project

| No. | Jenis Dokumentasi | File / Link |
|:---:|---|---|
| 1 | 📄 Link materi | [Lihat Google drive](https://drive.google.com/drive/folders/1PagNdryyscJQppDcicrouVa6xhl15-7s?usp=sharing) |
| 2 | 🎥 Video Presentasi | [Tonton di YouTube](https://youtu.be/tmiqOxw_C3k?si=nO2NzNsvMGXFhh91) |
| 3 | 📊 Dataset | [Akses Dataset](LINK_DATASET) |

---




Proyek ini membangun model *supervised classification* untuk mengenali kondisi permukaan jalan dari foto ke dalam tiga kelas, yaitu **berlubang**, **jalan normal**, dan **retak**. Model berupa *Convolutional Neural Network* (CNN) tiga blok konvolusi yang dibangun dari awal, dilatih dengan data yang dibagi tanpa kebocoran (*data leakage*), lalu dievaluasi pada data uji terpisah hingga mencapai akurasi **89,19%**.

## 📌 Latar Belakang

Jalan merupakan infrastruktur dasar yang menopang mobilitas orang dan barang. Permukaan jalan yang rusak, misalnya berlubang dan retak, dapat mengganggu kenyamanan serta membahayakan keselamatan pengguna jalan. Pemantauan melalui pengamatan visual oleh petugas memerlukan waktu dan berpotensi menghasilkan penilaian yang berbeda antarpetugas.

Kemajuan *deep learning* di bidang visi komputer membuka peluang untuk mengenali kondisi jalan secara otomatis dari foto. Namun, kualitas evaluasi model sangat bergantung pada cara data disiapkan: foto yang hampir kembar dan perbedaan karakteristik pengambilan gambar dapat membuat model tampak akurat padahal memanfaatkan jalan pintas (*shortcut*). Karena itu, proyek ini juga menekankan pemeriksaan kualitas data dan pembagian data yang terkendali.

Proyek ini mendukung **SDGs 9: Industri, Inovasi, dan Infrastruktur**. Model berfungsi sebagai model dasar (*baseline*) untuk membantu pemantauan kondisi jalan secara lebih cepat dan konsisten.

## 📊 Dataset

- **Sumber:** Dataset foto jalan (`dataset.zip`) yang terdiri atas tiga folder kelas
- **🔗 Link Dataset:** [ISI LINK DATASET DI SINI](https://LINK-DATASET-ANDA)
- **Jumlah Data:** 1.485 citra berwarna (RGB)
- **Kelas (Target):**
  - `berlubang` : 544 citra (cekungan berisi air, tanah, atau pecahan aspal)
  - `jalan_normal` : 481 citra (permukaan beton atau aspal yang relatif rata)
  - `retak` : 460 citra (garis tunggal hingga jaringan retak yang rapat)
- **Catatan:** Folder asli `pothole`, `no_damage`, dan `crack` diubah namanya menjadi `berlubang`, `jalan_normal`, dan `retak`. Rasio kelas terbesar terhadap terkecil adalah 1,18 sehingga distribusi kelas relatif seimbang.
- **Pembagian Data:**

| Kelas | Latih | Validasi | Uji | Total |
|---|---|---|---|---|
| berlubang | 381 | 82 | 81 | 544 |
| jalan_normal | 337 | 72 | 72 | 481 |
| retak | 322 | 69 | 69 | 460 |
| **Total** | **1.040** | **223** | **222** | **1.485** |

## 🛠️ Tools & Library

| Tools / Library | Kegunaan |
|---|---|
| Python | Bahasa pemrograman utama |
| Google Colab / Jupyter | Lingkungan pengembangan dan analisis dataset |
| TensorFlow / Keras | Membangun, melatih, dan menyimpan model CNN |
| Scikit-learn | Analisis pembanding (pohon keputusan) dan evaluasi model |

## 📂 Struktur Repository

> Sesuaikan dengan isi repository Anda.

```text
.
├── dataset.zip
├── split.csv
├── model_v1.keras
├── notebooks/
│   └── CNN_Kerusakan_Jalan_Evaluasi.ipynb
├── README.md
└── requirements.txt
```

## ⚙️ Metode

Proyek ini dilakukan melalui beberapa tahapan sistematis:

1. **Pengumpulan Data:** Mengumpulkan 1.485 foto jalan ke dalam tiga folder kelas (`berlubang`, `jalan_normal`, `retak`).
2. **Pembersihan & EDA:** Verifikasi keterbacaan berkas, deteksi duplikat persis dengan hash MD5, deteksi citra mirip dengan *average hash* (aHash) 8×8, serta statistik resolusi, kecerahan, kontras, warna, ukuran berkas, dan sumber foto tiap kelas.
3. **Pembagian Data Tanpa Kebocoran:** Citra mirip dikelompokkan di dalam kelas yang sama menggunakan aHash 16×16 (jarak Hamming ≤ 20 bit dari 256 bit). Setiap kelompok dimasukkan utuh ke satu subset dengan rasio 70% latih, 15% validasi, dan 15% uji pada tiap kelas.
4. **Praproses:** *Center crop* menjadi persegi lalu *resize* ke 128×128 piksel. Nilai piksel (0–255) diskalakan dengan faktor 1/255 di dalam model.
5. **Pelatihan CNN:** Arsitektur tiga blok konvolusi dilatih dengan optimizer Adam (learning rate 10⁻³), *batch size* 32, 20 epoch, dan loss *sparse categorical cross-entropy*. Checkpoint disimpan pada akurasi validasi tertinggi.
6. **Evaluasi Model:** Menguji checkpoint terbaik pada data uji dengan akurasi, test loss, *confusion matrix*, precision, recall, dan F1-score.

**Arsitektur CNN (model dasar v1):**

```text
Input 128×128×3 → Rescaling (1/255)
→ Conv2D(32, 3×3) + ReLU + MaxPooling
→ Conv2D(64, 3×3) + ReLU + MaxPooling
→ Conv2D(128, 3×3) + ReLU + MaxPooling
→ Flatten → Dense(64, ReLU) → Dense(3, Softmax)
```

Total parameter: **2.190.659** (8,36 MB). Model v1 dilatih tanpa augmentasi, *batch normalization*, maupun *dropout*.

## 📈 Hasil & Evaluasi

**Akurasi data uji: 89,19%** (198 dari 222 citra benar) dengan test loss 0,6415.

| Kelas | Precision | Recall | F1-score | Support |
|---|---|---|---|---|
| berlubang | 0,9189 | 0,8395 | 0,8774 | 81 |
| jalan_normal | 0,9054 | 0,9306 | 0,9178 | 72 |
| retak | 0,8514 | 0,9130 | 0,8811 | 69 |
| **Macro average** | **0,8919** | **0,8944** | **0,8921** | 222 |

**Confusion Matrix** (baris = aktual, kolom = prediksi):

| Aktual \ Prediksi | berlubang | jalan_normal | retak |
|---|---|---|---|
| **berlubang** | 68 | 4 | 9 |
| **jalan_normal** | 3 | 67 | 2 |
| **retak** | 3 | 3 | 63 |

**Model:** CNN tiga blok konvolusi (`model_v1.keras`), dipilih sebagai model dasar karena F1-score ketiga kelas berdekatan (0,877 sampai 0,918) sehingga tidak condong kuat pada satu kelas.

## 🔍 Interpretasi & Temuan

- **Kesalahan terbesar:** 9 citra berlubang diprediksi sebagai retak (diduga karena tepi lubang sering diliputi retakan, namun dugaan ini belum diuji). Recall kelas berlubang paling rendah (0,8395), sehingga 13 dari 81 lubang terlewat dan menjadi indikator penting yang perlu ditingkatkan.
- **Overfitting:** Akurasi latih mencapai 98,7% berbanding akurasi validasi terbaik 87,9% (selisih akhir 14,3 poin). Pola ini lazim pada model tanpa augmentasi, *batch normalization*, dan *dropout*.
- **Risiko jalan pintas (*shortcut*):** Fitur non-konten seperti kecerahan, warna, dan ukuran citra saja sudah menebak kelas dengan akurasi 82%. Komposisi sumber foto juga sangat timpang antarkelas (480 dari 481 citra jalan normal berasal dari sumber IMG, sedangkan 473 dari 544 citra berlubang berasal dari sumber KAG). Temuan ini bukan bukti CNN memanfaatkan jalan pintas, tetapi alasan untuk menguji model lintas sumber.
- **Keterbatasan:** Data uji hanya 222 citra (rentang ketidakpastian sekitar ±4 poin), dan 9 citra uji masih memiliki citra mirip pada data latih di ambang kemiripan yang lebih longgar (≤ 24 bit). Hasil sebaiknya dipandang sebagai *baseline*, bukan model siap pakai di lapangan.
- **Saran pengembangan:**
  - Latih ulang dengan augmentasi, *batch normalization*, dan *dropout*, lalu bandingkan dengan v1.
  - Uji lintas sumber: latih pada satu sumber foto (IMG atau KAG), uji pada yang lain.
  - Tingkatkan recall kelas berlubang.

## 📚 Referensi

Kenzo William, Jafar, dan Fatihah Maulana, "Klasifikasi Kondisi Permukaan Jalan Berbasis Citra Menggunakan Convolutional Neural Network," *AnoaTIK: Jurnal Teknologi Informasi dan Komputer*, Program Studi Ilmu Komputer, Universitas Halu Oleo.
