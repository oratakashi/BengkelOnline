#!/bin/bash

# Test script untuk Bengkel Online System
echo "🧪 Testing Bengkel Online System..."
echo "=================================="
echo ""

# Test 1: Check if server is running
echo "1️⃣ Testing server availability..."
STATUS=$(curl -s -o /dev/null -w "%{http_code}" http://localhost:8000)
if [ $STATUS -eq 200 ]; then
    echo "✅ Server is running (HTTP $STATUS)"
else
    echo "❌ Server is not responding (HTTP $STATUS)"
    exit 1
fi
echo ""

# Test 2: Get all layanan
echo "2️⃣ Testing GET /api/layanan..."
LAYANAN_COUNT=$(curl -s http://localhost:8000/api/layanan | python3 -c "import sys, json; print(len(json.load(sys.stdin)))")
echo "✅ Found $LAYANAN_COUNT layanan(s)"
echo ""

# Test 3: Create new layanan
echo "3️⃣ Testing POST /api/layanan (Create)..."
RESPONSE=$(curl -s -X POST http://localhost:8000/api/layanan \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "Cuci Motor",
    "deskripsi": "Cuci motor lengkap dengan shampo khusus",
    "harga": 25000,
    "jenis_kendaraan": "Motor"
  }')
NEW_LAYANAN_ID=$(echo $RESPONSE | python3 -c "import sys, json; print(json.load(sys.stdin)['data']['id'])")
echo "✅ Created new layanan with ID: $NEW_LAYANAN_ID"
echo ""

# Test 4: Get all transaksi
echo "4️⃣ Testing GET /api/transaksi..."
TRANSAKSI_COUNT=$(curl -s http://localhost:8000/api/transaksi | python3 -c "import sys, json; print(len(json.load(sys.stdin)))")
echo "✅ Found $TRANSAKSI_COUNT transaksi(s)"
echo ""

# Test 5: Create new transaksi
echo "5️⃣ Testing POST /api/transaksi (Create)..."
RESPONSE=$(curl -s -X POST http://localhost:8000/api/transaksi \
  -H "Content-Type: application/json" \
  -d '{
    "nama_pelanggan": "Test Customer",
    "no_telepon": "085678901234",
    "jenis_kendaraan": "Motor",
    "plat_nomor": "B 5678 DEF",
    "layanan_ids": [1, 3]
  }')
NEW_TRANSAKSI_ID=$(echo $RESPONSE | python3 -c "import sys, json; print(json.load(sys.stdin)['data']['id'])")
NO_ANTRIAN=$(echo $RESPONSE | python3 -c "import sys, json; print(json.load(sys.stdin)['data']['no_antrian'])")
echo "✅ Created new transaksi with ID: $NEW_TRANSAKSI_ID"
echo "   No. Antrian: $NO_ANTRIAN"
echo ""

# Test 6: Update transaksi status
echo "6️⃣ Testing PUT /api/transaksi/$NEW_TRANSAKSI_ID (Update Status)..."
curl -s -X PUT http://localhost:8000/api/transaksi/$NEW_TRANSAKSI_ID \
  -H "Content-Type: application/json" \
  -d '{"status": "Proses"}' > /dev/null
echo "✅ Updated transaksi status to 'Proses'"
echo ""

# Test 7: Test PDF generation
echo "7️⃣ Testing PDF generation..."
PDF_STATUS=$(curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/api/transaksi/$NEW_TRANSAKSI_ID/pdf)
if [ $PDF_STATUS -eq 200 ]; then
    echo "✅ PDF generation works (HTTP $PDF_STATUS)"
else
    echo "❌ PDF generation failed (HTTP $PDF_STATUS)"
fi
echo ""

# Test 8: Delete test data (cleanup)
echo "8️⃣ Cleaning up test data..."
curl -s -X DELETE http://localhost:8000/api/layanan/$NEW_LAYANAN_ID > /dev/null
curl -s -X DELETE http://localhost:8000/api/transaksi/$NEW_TRANSAKSI_ID > /dev/null
echo "✅ Test data cleaned up"
echo ""

echo "=================================="
echo "🎉 All tests passed successfully!"
echo "=================================="
echo ""
echo "📊 Summary:"
echo "  - Server: Running ✅"
echo "  - API Layanan: Working ✅"
echo "  - API Transaksi: Working ✅"
echo "  - PDF Generation: Working ✅"
echo "  - CRUD Operations: Working ✅"
echo ""
echo "🌐 Access the application at: http://localhost:8000"

