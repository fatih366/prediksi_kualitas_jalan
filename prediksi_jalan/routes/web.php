
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Proses prediksi gambar
Route::post('/predict', function (Request $request) {

    // Validasi gambar
    $request->validate([
        'image' => 'required|image|mimes:jpg,jpeg,png|max:10240'
    ]);

    try {

        // Mengambil gambar yang diunggah
        $image = $request->file('image');

        // Mengirim gambar ke FastAPI
        $response = Http::timeout(120)
            ->attach(
                'file',
                file_get_contents($image->getRealPath()),
                $image->getClientOriginalName()
            )
            ->post('http://127.0.0.1:8000/predict');

        // Memeriksa hasil dari FastAPI
        if ($response->successful()) {

            $result = $response->json();

            return view('welcome', [
                'result' => $result
            ]);
        }

        return view('welcome', [
            'error' => 'API gagal memproses gambar: ' . $response->body()
        ]);

    } catch (\Throwable $e) {

        return view('welcome', [
            'error' => 'Tidak dapat terhubung ke API: ' . $e->getMessage()
        ]);
    }
}) ->name('predict');
