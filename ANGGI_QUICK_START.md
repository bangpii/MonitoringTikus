# 🚀 Quick Start Guide - Anggi ESP32 Sensor

## Langkah-Langkah Setup

### 1. **Jalankan Migration**
```bash
php artisan migrate
```

Ini akan membuat tabel `esp_sensors` di database Anda.

---

## Testing API

### **Cara 1: Menggunakan cURL**

#### Test 1: Kirim Data Sensor
```bash
curl -X POST http://localhost:8000/api/anggi/sensor/store \
  -H "Content-Type: application/json" \
  -d '{
    "device_id": "ESP32_001",
    "vibration_status": true,
    "sound_status": false,
    "rat_count": 5,
    "location": "Ruang Utama"
  }'
```

#### Test 2: Ambil Data Terbaru
```bash
curl -X GET http://localhost:8000/api/anggi/sensor/latest/ESP32_001
```

#### Test 3: Ambil Semua Data
```bash
curl -X GET http://localhost:8000/api/anggi/sensor/all
```

#### Test 4: Ambil Status
```bash
curl -X GET http://localhost:8000/api/anggi/sensor/status/ESP32_001
```

---

### **Cara 2: Menggunakan Postman**

1. Import Request:
   - Method: `POST`
   - URL: `http://localhost:8000/api/anggi/sensor/store`
   - Tab Headers: Tambah `Content-Type: application/json`
   - Tab Body (raw):
   ```json
   {
     "device_id": "ESP32_001",
     "vibration_status": true,
     "sound_status": false,
     "rat_count": 5,
     "location": "Ruang Utama"
   }
   ```
   - Click **Send**

2. Test GET Requests:
   - Method: `GET`
   - URL: `http://localhost:8000/api/anggi/sensor/all`
   - Click **Send**

---

### **Cara 3: Menggunakan Browser atau View Dashboard**

Kunjungi: **`http://localhost:8000/proyek/anggi`**

Halaman ini menampilkan:
- Status getaran terbaru ✅
- Status suara terbaru 🔊
- Jumlah tikus terbaru 🐭
- Daftar semua device yang terdaftar
- Status koneksi setiap device (Online/Offline)
- Button untuk test API secara langsung

---

## API Endpoints yang Tersedia untuk ESP32

### **POSTING DATA (ESP32 → Server)**
```
POST /api/anggi/sensor/store
```
Kirim data sensor setiap kali ada update.

**Body:**
```json
{
  "device_id": "ESP32_001",
  "vibration_status": true,
  "sound_status": false,
  "rat_count": 5,
  "location": "Ruang Utama"
}
```

---

### **MENGAMBIL DATA (Server → ESP32)**

#### 1. Ambil Data Terbaru Device Sendiri
```
GET /api/anggi/sensor/latest/ESP32_001
```

#### 2. Ambil Semua Device
```
GET /api/anggi/sensor/all
```

#### 3. Ambil Status Ringkas
```
GET /api/anggi/sensor/status/ESP32_001
```

#### 4. Ambil History/Riwayat
```
GET /api/anggi/sensor/history/ESP32_001?limit=10&page=1
```

---

### **MANIPULASI DATA**

#### 1. Update Jumlah Tikus
```
PUT /api/anggi/sensor/rat-count/ESP32_001
```
**Body:**
```json
{
  "rat_count": 10
}
```

#### 2. Reset Jumlah Tikus ke 0
```
POST /api/anggi/sensor/reset-count/ESP32_001
```

---

## Database Structure

Tabel: `esp_sensors`

| Column | Type | Notes |
|--------|------|-------|
| id | INT | Primary Key, Auto Increment |
| device_id | VARCHAR(50) | ID unik ESP32 |
| vibration_status | BOOLEAN | true/false |
| sound_status | BOOLEAN | true/false |
| rat_count | INT | 0 atau lebih |
| location | VARCHAR(100) | Lokasi sensor (nullable) |
| created_at | TIMESTAMP | Waktu create |
| updated_at | TIMESTAMP | Waktu terakhir update |

---

## File Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── AnggiController.php          ← Web view controller
│       └── Api/
│           └── AnggiSensorController.php ← API controller
├── Models/
│   └── EspSensor.php                     ← Database model

routes/
├── web.php                              ← Route web /proyek/anggi
└── api.php                              ← Route API /api/anggi/sensor

resources/
└── views/
    └── proyek/
        └── anggi/
            └── index.blade.php           ← Dashboard HTML

database/
└── migrations/
    └── 2026_05_17_000000_create_esp_sensors_table.php ← Table schema
```

---

## Contoh Request dengan Python

```python
import requests
import json
from datetime import datetime

API_URL = "http://localhost:8000/api/anggi/sensor"
DEVICE_ID = "ESP32_001"

# 1. Kirim Data
data = {
    "device_id": DEVICE_ID,
    "vibration_status": True,
    "sound_status": False,
    "rat_count": 5,
    "location": "Ruang Utama"
}

response = requests.post(
    f"{API_URL}/store",
    json=data
)
print("Store Response:", response.json())

# 2. Ambil Data Terbaru
response = requests.get(f"{API_URL}/latest/{DEVICE_ID}")
print("Latest Data:", response.json())

# 3. Ambil Semua Data
response = requests.get(f"{API_URL}/all")
print("All Sensors:", response.json())

# 4. Ambil Status
response = requests.get(f"{API_URL}/status/{DEVICE_ID}")
print("Status:", response.json())

# 5. Update Rat Count
update_data = {"rat_count": 10}
response = requests.put(
    f"{API_URL}/rat-count/{DEVICE_ID}",
    json=update_data
)
print("Update Response:", response.json())

# 6. Reset Count
response = requests.post(f"{API_URL}/reset-count/{DEVICE_ID}")
print("Reset Response:", response.json())
```

---

## Contoh Request dengan Node.js/JavaScript

```javascript
const API_URL = "http://localhost:8000/api/anggi/sensor";
const DEVICE_ID = "ESP32_001";

// 1. Kirim Data
async function sendSensorData() {
    const data = {
        device_id: DEVICE_ID,
        vibration_status: true,
        sound_status: false,
        rat_count: 5,
        location: "Ruang Utama"
    };

    const response = await fetch(`${API_URL}/store`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(data)
    });

    const result = await response.json();
    console.log("Response:", result);
}

// 2. Ambil Data Terbaru
async function getLatestData() {
    const response = await fetch(`${API_URL}/latest/${DEVICE_ID}`);
    const data = await response.json();
    console.log("Latest Data:", data);
}

// 3. Ambil Semua Data
async function getAllSensors() {
    const response = await fetch(`${API_URL}/all`);
    const data = await response.json();
    console.log("All Sensors:", data);
}

// Call functions
sendSensorData();
```

---

## Notes

- ✅ API tidak memerlukan authentication/API key
- ✅ Semua response dalam format JSON
- ✅ Database otomatis mengindeks `device_id` untuk performa query
- ✅ Data tersimpan dengan timestamp
- ✅ Dashboard di `/proyek/anggi` real-time menampilkan status device

---

## Troubleshooting

### Problem: 404 Not Found
**Solution:** Pastikan:
- Server Laravel running (`php artisan serve`)
- URL benar
- Gunakan base URL yang sesuai (localhost:8000 atau IP address)

### Problem: 500 Server Error
**Solution:**
- Check Laravel logs: `storage/logs/laravel.log`
- Pastikan migration sudah dijalankan: `php artisan migrate`

### Problem: Data tidak tersimpan
**Solution:**
- Check apakah database connection benar di `.env`
- Pastikan request body format JSON benar
- Verify Content-Type header: `application/json`

---

## Dokumentasi Lengkap
Lihat file: `ANGGI_API_DOCUMENTATION.md`
