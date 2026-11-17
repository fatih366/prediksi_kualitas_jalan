
import os
import numpy as np
import tensorflow as tf

from fastapi import FastAPI, UploadFile, File, HTTPException
from PIL import Image
from io import BytesIO

# Inisialisasi aplikasi
app = FastAPI(
    title="API Prediksi Kerusakan Jalan",
    description="API untuk mendeteksi kondisi jalan menggunakan CNN",
    version="1.0.0"
)

# Lokasi model
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "models", "model_v1.keras")

# Urutan kelas sesuai notebook
CLASS_NAMES = ["berlubang", "jalan_normal", "retak"]

# Ukuran gambar sesuai model CNN
IMG_SIZE = (128, 128)

# Memuat model AI
model = tf.keras.models.load_model(MODEL_PATH)


@app.get("/")
def home():
    return {
        "status": "berhasil",
        "pesan": "API Prediksi Kerusakan Jalan aktif"
    }


@app.get("/health")
def health():
    return {
        "status": "aktif",
        "model": "berhasil dimuat"
    }


@app.post("/predict")
async def predict(file: UploadFile = File(...)):

    # Memeriksa format file
    if file.content_type not in ["image/jpeg", "image/png", "image/jpg"]:
        raise HTTPException(
            status_code=400,
            detail="File harus berupa gambar JPG atau PNG"
        )

    try:
        # Membaca gambar
        contents = await file.read()
        image = Image.open(BytesIO(contents)).convert("RGB")

        # Mengubah ukuran gambar
        image = image.resize(IMG_SIZE)

        # Mengubah gambar menjadi array
        image_array = np.array(image, dtype=np.float32)

        # Menambahkan dimensi batch
        image_array = np.expand_dims(image_array, axis=0)

        # Prediksi menggunakan model CNN
        predictions = model.predict(image_array, verbose=0)

        # Mengambil kelas dengan probabilitas tertinggi
        predicted_index = int(np.argmax(predictions[0]))
        predicted_class = CLASS_NAMES[predicted_index]

        confidence = float(predictions[0][predicted_index]) * 100

        return {
            "status": "berhasil",
            "prediksi": predicted_class,
            "confidence": round(confidence, 2),
            "probabilitas": {
                CLASS_NAMES[i]: round(float(predictions[0][i]) * 100, 2)
                for i in range(len(CLASS_NAMES))
            }
        }

    except HTTPException:
        raise

    except Exception as e:
        raise HTTPException(
            status_code=500,
            detail=f"Gagal memproses gambar: {str(e)}"
        )
