# 📡 ESP32 Sensor API Documentation

## Base URL
```
http://localhost:8000/api/anggi/sensor
```

---

## API Endpoints

### 1. **Store Sensor Data** ⬆️
Menerima data dari ESP32 dan menyimpannya ke database.

**Method:** `POST`  
**Endpoint:** `/api/anggi/sensor/store`  
**Content-Type:** `application/json`

**Request Body:**
```json
{
  "device_id": "ESP32_001",
  "vibration_status": true,
  "sound_status": false,
  "rat_count": 5,
  "location": "Ruang Utama"
}
```

**Field Explanation:**
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| device_id | string | ✅ | ID unik untuk setiap ESP32 (max 50 chars) |
| vibration_status | boolean | ✅ | Status getaran (true = terdeteksi, false = normal) |
| sound_status | boolean | ✅ | Status suara (true = terdeteksi, false = normal) |
| rat_count | integer | ✅ | Jumlah tikus terdeteksi (>= 0) |
| location | string | ❌ | Lokasi sensor (opsional, max 100 chars) |

**Success Response (201):**
```json
{
  "status": "success",
  "message": "Data sensor berhasil disimpan",
  "data": {
    "id": 1,
    "device_id": "ESP32_001",
    "vibration_status": true,
    "sound_status": false,
    "rat_count": 5,
    "location": "Ruang Utama",
    "created_at": "2026-05-17T10:30:45.000000Z",
    "updated_at": "2026-05-17T10:30:45.000000Z"
  },
  "timestamp": "2026-05-17T10:30:45.000000Z"
}
```

**Example using cURL:**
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

**Example using Python (requests):**
```python
import requests
import json

data = {
    "device_id": "ESP32_001",
    "vibration_status": True,
    "sound_status": False,
    "rat_count": 5,
    "location": "Ruang Utama"
}

response = requests.post(
    'http://localhost:8000/api/anggi/sensor/store',
    json=data,
    headers={'Content-Type': 'application/json'}
)

print(response.json())
```

---

### 2. **Get Latest Sensor Data** ⬇️
Ambil data sensor terbaru dari device tertentu.

**Method:** `GET`  
**Endpoint:** `/api/anggi/sensor/latest/{device_id}`  

**URL Parameter:**
- `device_id`: ID dari ESP32 (contoh: `ESP32_001`)

**Success Response (200):**
```json
{
  "status": "success",
  "data": {
    "id": 1,
    "device_id": "ESP32_001",
    "vibration_status": true,
    "sound_status": false,
    "rat_count": 5,
    "location": "Ruang Utama",
    "created_at": "2026-05-17T10:30:45.000000Z",
    "updated_at": "2026-05-17T10:30:45.000000Z"
  },
  "timestamp": "2026-05-17T10:30:50.000000Z"
}
```

**Example using cURL:**
```bash
curl -X GET http://localhost:8000/api/anggi/sensor/latest/ESP32_001
```

**Example using Python:**
```python
import requests

response = requests.get('http://localhost:8000/api/anggi/sensor/latest/ESP32_001')
print(response.json())
```

---

### 3. **Get All Sensors** 📊
Ambil data terbaru dari semua device.

**Method:** `GET`  
**Endpoint:** `/api/anggi/sensor/all`  

**Success Response (200):**
```json
{
  "status": "success",
  "total": 2,
  "data": [
    {
      "id": 1,
      "device_id": "ESP32_001",
      "vibration_status": true,
      "sound_status": false,
      "rat_count": 5,
      "location": "Ruang Utama",
      "created_at": "2026-05-17T10:30:45.000000Z",
      "updated_at": "2026-05-17T10:30:45.000000Z"
    },
    {
      "id": 2,
      "device_id": "ESP32_002",
      "vibration_status": false,
      "sound_status": true,
      "rat_count": 3,
      "location": "Dapur",
      "created_at": "2026-05-17T10:25:30.000000Z",
      "updated_at": "2026-05-17T10:25:30.000000Z"
    }
  ],
  "timestamp": "2026-05-17T10:31:00.000000Z"
}
```

**Example using cURL:**
```bash
curl -X GET http://localhost:8000/api/anggi/sensor/all
```

---

### 4. **Get Sensor Status** 📍
Ambil status ringkas dari device tertentu.

**Method:** `GET`  
**Endpoint:** `/api/anggi/sensor/status/{device_id}`  

**URL Parameter:**
- `device_id`: ID dari ESP32 (contoh: `ESP32_001`)

**Success Response (200):**
```json
{
  "status": "success",
  "device_id": "ESP32_001",
  "vibration_detected": true,
  "sound_detected": false,
  "rat_count": 5,
  "location": "Ruang Utama",
  "last_updated": "5 minutes ago",
  "timestamp": "2026-05-17T10:35:00.000000Z"
}
```

**Example using cURL:**
```bash
curl -X GET http://localhost:8000/api/anggi/sensor/status/ESP32_001
```

---

### 5. **Get Sensor History** 📜
Ambil history/riwayat data sensor dari device tertentu.

**Method:** `GET`  
**Endpoint:** `/api/anggi/sensor/history/{device_id}`  

**URL Parameters:**
- `device_id`: ID dari ESP32 (contoh: `ESP32_001`)
- `limit`: Jumlah data per halaman (default: 10)
- `page`: Nomor halaman (default: 1)

**Example URL:**
```
/api/anggi/sensor/history/ESP32_001?limit=20&page=1
```

**Success Response (200):**
```json
{
  "status": "success",
  "total": 50,
  "per_page": 10,
  "current_page": 1,
  "last_page": 5,
  "data": [
    {
      "id": 1,
      "device_id": "ESP32_001",
      "vibration_status": true,
      "sound_status": false,
      "rat_count": 5,
      "location": "Ruang Utama",
      "created_at": "2026-05-17T10:30:45.000000Z",
      "updated_at": "2026-05-17T10:30:45.000000Z"
    }
    // ... more records
  ],
  "timestamp": "2026-05-17T10:35:10.000000Z"
}
```

**Example using cURL:**
```bash
# Get 20 records dari halaman 1
curl -X GET "http://localhost:8000/api/anggi/sensor/history/ESP32_001?limit=20&page=1"
```

---

### 6. **Update Rat Count** ✏️
Update jumlah tikus untuk device tertentu.

**Method:** `PUT`  
**Endpoint:** `/api/anggi/sensor/rat-count/{device_id}`  
**Content-Type:** `application/json`

**URL Parameter:**
- `device_id`: ID dari ESP32 (contoh: `ESP32_001`)

**Request Body:**
```json
{
  "rat_count": 10
}
```

**Success Response (200):**
```json
{
  "status": "success",
  "message": "Rat count berhasil diupdate",
  "data": {
    "id": 1,
    "device_id": "ESP32_001",
    "vibration_status": true,
    "sound_status": false,
    "rat_count": 10,
    "location": "Ruang Utama",
    "created_at": "2026-05-17T10:30:45.000000Z",
    "updated_at": "2026-05-17T10:35:15.000000Z"
  },
  "timestamp": "2026-05-17T10:35:15.000000Z"
}
```

**Example using cURL:**
```bash
curl -X PUT http://localhost:8000/api/anggi/sensor/rat-count/ESP32_001 \
  -H "Content-Type: application/json" \
  -d '{"rat_count": 10}'
```

---

### 7. **Reset Rat Count** 🔄
Reset/setel ulang jumlah tikus ke 0 untuk device tertentu.

**Method:** `POST`  
**Endpoint:** `/api/anggi/sensor/reset-count/{device_id}`  

**URL Parameter:**
- `device_id`: ID dari ESP32 (contoh: `ESP32_001`)

**Success Response (200):**
```json
{
  "status": "success",
  "message": "Rat count berhasil direset",
  "data": {
    "id": 1,
    "device_id": "ESP32_001",
    "vibration_status": true,
    "sound_status": false,
    "rat_count": 0,
    "location": "Ruang Utama",
    "created_at": "2026-05-17T10:30:45.000000Z",
    "updated_at": "2026-05-17T10:36:00.000000Z"
  },
  "timestamp": "2026-05-17T10:36:00.000000Z"
}
```

**Example using cURL:**
```bash
curl -X POST http://localhost:8000/api/anggi/sensor/reset-count/ESP32_001
```

---

## Error Responses

### 400 - Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "device_id": ["The device id field is required."],
    "vibration_status": ["The vibration status field is required."]
  }
}
```

### 404 - Not Found
```json
{
  "status": "error",
  "message": "Device tidak ditemukan"
}
```

### 500 - Server Error
```json
{
  "status": "error",
  "message": "Gagal menyimpan data sensor",
  "error": "Error details here"
}
```

---

## Testing dengan Postman

### Setup Postman Collection

1. **Create New Request**
   - Method: POST
   - URL: `http://localhost:8000/api/anggi/sensor/store`
   - Headers: `Content-Type: application/json`
   - Body (raw JSON):
   ```json
   {
     "device_id": "ESP32_001",
     "vibration_status": true,
     "sound_status": false,
     "rat_count": 5,
     "location": "Ruang Utama"
   }
   ```

2. **Test GET Latest**
   - Method: GET
   - URL: `http://localhost:8000/api/anggi/sensor/latest/ESP32_001`

3. **Test Get All**
   - Method: GET
   - URL: `http://localhost:8000/api/anggi/sensor/all`

---



```cpp
#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>

const char* ssid = "YOUR_SSID";
const char* password = "YOUR_PASSWORD";
const char* serverUrl = "http://192.168.x.x:8000/api/anggi/sensor/store";
const char* deviceId = "ESP32_001";
const char* location = "Ruang Utama";

void setup() {
    Serial.begin(115200);
    WiFi.begin(ssid, password);
    
    while (WiFi.status() != WL_CONNECTED) {
        delay(500);
        Serial.print(".");
    }
    Serial.println("\nWiFi Connected!");
}

void sendSensorData(bool vibration, bool sound, int ratCount) {
    if (WiFi.status() == WL_CONNECTED) {
        HTTPClient http;
        http.begin(serverUrl);
        http.addHeader("Content-Type", "application/json");
        
        StaticJsonDocument<200> doc;
        doc["device_id"] = deviceId;
        doc["vibration_status"] = vibration;
        doc["sound_status"] = sound;
        doc["rat_count"] = ratCount;
        doc["location"] = location;
        
        String jsonString;
        serializeJson(doc, jsonString);
        
        int httpCode = http.POST(jsonString);
        
        if (httpCode == 201) {
            Serial.println("Data sent successfully!");
        } else {
            Serial.print("Error: ");
            Serial.println(httpCode);
        }
        
        http.end();
    }
}

void loop() {
    // Read sensor values
    bool vibrationStatus = digitalRead(VIBRATION_PIN);
    bool soundStatus = digitalRead(SOUND_PIN);
    int ratCount = readRatCount();
    
    // Send data every 10 seconds
    sendSensorData(vibrationStatus, soundStatus, ratCount);
    delay(10000);
}
```

---

## Summary API Endpoints

| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/api/anggi/sensor/store` | Menyimpan data sensor |
| GET | `/api/anggi/sensor/latest/{device_id}` | Ambil data terbaru |
| GET | `/api/anggi/sensor/all` | Ambil semua data terbaru |
| GET | `/api/anggi/sensor/status/{device_id}` | Ambil status ringkas |
| GET | `/api/anggi/sensor/history/{device_id}` | Ambil riwayat data |
| PUT | `/api/anggi/sensor/rat-count/{device_id}` | Update jumlah tikus |
| POST | `/api/anggi/sensor/reset-count/{device_id}` | Reset jumlah tikus |

---

## Web Dashboard
Akses dashboard di: **`http://localhost:8000/proyek/anggi`**
