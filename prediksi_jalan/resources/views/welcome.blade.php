
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediksi Kerusakan Jalan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            color: #1e293b;
            min-height: 100vh;
        }

        header {
            background: #123b5d;
            color: white;
            padding: 22px 8%;
        }

        header h1 {
            font-size: 24px;
        }

        header p {
            margin-top: 7px;
            color: #dbeafe;
        }

        main {
            max-width: 950px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .intro {
            text-align: center;
            margin-bottom: 30px;
        }

        .intro h2 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .intro p {
            color: #64748b;
            line-height: 1.6;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        .upload-area {
            border: 2px dashed #94a3b8;
            border-radius: 12px;
            padding: 35px 20px;
            text-align: center;
            background: #f8fafc;
        }

        .upload-area p {
            color: #64748b;
            margin-bottom: 18px;
        }

        input[type="file"] {
            max-width: 100%;
            margin-bottom: 18px;
        }

        #preview {
            display: none;
            max-width: 100%;
            max-height: 300px;
            margin: 20px auto 0;
            border-radius: 10px;
        }

        button {
            background: #1674b8;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background: #105b91;
        }

        button:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .result {
            margin-top: 25px;
            padding: 22px;
            background: #eff6ff;
            border-radius: 10px;
        }

        .result h3 {
            margin-bottom: 15px;
        }

        .result p {
            margin: 9px 0;
        }

        .error {
            margin-top: 20px;
            padding: 15px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 8px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            .intro h2 {
                font-size: 24px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>Prediksi Kerusakan Jalan</h1>
    <p>Sistem Deteksi Kerusakan Jalan Berbasis CNN</p>
</header>

<main>
    <section class="intro">
        <h2>Deteksi Kondisi Jalan</h2>
        <p>
            Unggah gambar jalan untuk mengetahui apakah kondisi jalan
            berlubang, normal, atau retak menggunakan teknologi
            Artificial Intelligence.
        </p>
    </section>

    <section class="card">
        <form action="{{ route('predict') }}" method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="upload-area">
                <h3>Unggah Gambar Jalan</h3>
                <p>Pilih gambar dengan format JPG, JPEG, atau PNG.</p>

                <
<div class="pilihan-gambar">
    <h3>Pilih Sumber Gambar</h3>

    <!-- Upload gambar -->
    <div>
        <h4>1. Upload Gambar</h4>
        <input
            type="file"
            name="image"
            id="image"
            accept="image/jpeg,image/png"
        >
    </div>

    <!-- Kamera langsung -->
    <div>
        <h4>2. Ambil Foto dari Kamera</h4>

        <button type="button" id="openCamera">
            Buka Kamera
        </button>

        <div id="cameraArea" style="display:none;">
            <video
                id="camera"
                autoplay
                playsinline
                style="width:100%; max-width:400px;"
            ></video>

            <br>

            <button type="button" id="takePhoto">
                Ambil Foto
            </button>

            <button type="button" id="closeCamera">
                Tutup Kamera
            </button>
        </div>

        <canvas id="canvas" style="display:none;"></canvas>

        <input type="hidden" name="camera_image" id="cameraImage">
    </div>

    <!-- Pratinjau -->
    <img
        id="preview"
        alt="Pratinjau gambar jalan"
        style="display:none;"
    >
</div>

                >

                <img id="preview" alt="Pratinjau gambar jalan">

                <br>

                <button type="submit" id="submitButton">
                    Prediksi Sekarang
                </button>
            </div>
        </form>

        @if(isset($result))
            <div class="result">
                <h3>Hasil Prediksi</h3>

                <p>
                    <strong>Kondisi Jalan:</strong>
                    {{ $result['prediksi'] }}
                </p>

                <p>
                    <strong>Confidence:</strong>
                    {{ $result['confidence'] }}%
                </p>

                <h4>Probabilitas Setiap Kelas</h4>

                @foreach($result['probabilitas'] as $kelas => $nilai)
                    <p>{{ $kelas }}: {{ $nilai }}%</p>
                @endforeach
            </div>
        @endif

        @if(isset($error))
            <div class="error">
                {{ $error }}
            </div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $message)
                    <p>{{ $message }}</p>
                @endforeach
            </div>
        @endif
    </section>
</main>

<footer>
    Sistem Prediksi Kerusakan Jalan &copy; 2026
</footer>

<script>
    const inputGambar = document.getElementById('image');
    const preview = document.getElementById('preview');

// TAMBAHAN FITUR

const openCamera = document.getElementById('openCamera');
const closeCamera = document.getElementById('closeCamera');
const takePhoto = document.getElementById('takePhoto');
const camera = document.getElementById('camera');
const cameraArea = document.getElementById('cameraArea');
const canvas = document.getElementById('canvas');

let cameraStream = null;

// Membuka kamera
openCamera.addEventListener('click', async function () {
    try {
        cameraStream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: { ideal: 'environment' } },
            audio: false
        });

        camera.srcObject = cameraStream;
        cameraArea.style.display = 'block';
    } catch (error) {
        alert('Kamera tidak dapat dibuka. Periksa izin kamera pada browser.');
        console.error(error);
    }
});

// Mengambil foto
takePhoto.addEventListener('click', function () {
    if (!camera.videoWidth) {
        alert('Kamera belum siap. Tunggu beberapa saat.');
        return;
    }

    canvas.width = camera.videoWidth;
    canvas.height = camera.videoHeight;

    const context = canvas.getContext('2d');
    context.drawImage(camera, 0, 0);

    canvas.toBlob(function (blob) {
        if (!blob) {
            alert('Gagal mengambil foto.');
            return;
        }

        const file = new File([blob], 'foto-jalan.jpg', {
            type: 'image/jpeg'
        });

        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        inputGambar.files = dataTransfer.files;

        inputGambar.dispatchEvent(new Event('change', {
            bubbles: true
        }));

        alert('Foto berhasil diambil!');
        closeCamera.click();
    }, 'image/jpeg', 0.9);
});

// Menutup kamera
closeCamera.addEventListener('click', function () {
    if (cameraStream) {
        cameraStream.getTracks().forEach(track => track.stop());
        cameraStream = null;
    }

    camera.srcObject = null;
    cameraArea.style.display = 'none';
});


    inputGambar.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });

    document.querySelector('form').addEventListener('submit', function () {
        const button = document.getElementById('submitButton');
        button.disabled = true;
        button.textContent = 'Sedang Memproses...';
    });
</script>

</body>
</html>
