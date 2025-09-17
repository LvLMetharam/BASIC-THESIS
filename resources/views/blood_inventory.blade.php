@extends('layouts.app')

@section('title', 'Blood Bank Inventory')

@section('content')
<div class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-6xl mx-auto">

        <!-- Header -->
        <h1 class="text-3xl font-bold text-red-600 mb-10 text-center">Blood Bank Inventory</h1>

        <!-- Add Inventory Button -->
        <div class="text-center mb-6">
            <button onclick="openScanner()" 
                class="bg-red-600 text-white px-6 py-2 rounded-lg shadow hover:bg-red-700 transition">
                ➕ Add Inventory
            </button>
        </div>

        <!-- QR Scanner Modal -->
        <div id="scannerModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
            <div class="bg-white p-6 rounded-xl shadow-xl w-[380px] relative">
                <h2 class="text-xl font-bold text-red-600 mb-4 text-center">📷 Scan Donor QR Code</h2>
                
                <!-- Webcam Scanner -->
                <div id="reader" style="width: 320px; height: 320px; margin: auto;" class="border-2 border-red-400 rounded-lg"></div>

                <p id="scan-result" class="mt-3 text-gray-700 font-medium text-center"></p>

                <!-- Upload File Option -->
                <div class="mt-4 text-center">
                    <label class="block text-sm text-gray-600 mb-1">Or upload QR image</label>
                    <input type="file" id="qr-file" accept="image/*"
                        class="block w-full text-sm text-gray-700 border rounded p-2 cursor-pointer">
                </div>

                <!-- Close Button -->
                <button onclick="closeScanner()" 
                    class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-xl">✖</button>
            </div>
        </div>

<!-- Blood Types Grid -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-8">
    @foreach($bloods as $blood)
        <div class="bg-white rounded-2xl shadow-md p-6 text-center hover:shadow-xl transition">

            <!-- Blood Bag SVG -->
            <div class="relative w-28 h-44 mx-auto">
                <svg viewBox="0 0 120 200" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                    
                    <!-- Bag outline -->
                    <rect x="20" y="20" width="80" height="160" rx="20" ry="20" 
                          fill="#f9fafb" stroke="#374151" stroke-width="2"/>
                    
                    <!-- Blood fill (dynamic height) -->
                    <rect x="20" 
                          y="{{ 180 - min(160, $blood->units_available * 10) }}" 
                          width="80" 
                          height="{{ min(160, $blood->units_available * 10) }}" 
                          rx="20" ry="20" 
                          fill="#dc2626"/>
                    
                    <!-- Tube at bottom -->
                    <rect x="55" y="180" width="10" height="20" fill="#374151" rx="3"/>
                </svg>

                <!-- Blood Type Badge -->
                <span class="absolute -top-3 left-1/2 transform -translate-x-1/2 
                             bg-red-600 text-white font-bold px-3 py-1 
                             rounded-full shadow text-sm">
                    {{ $blood->blood_type }}
                </span>
            </div>

            <!-- Bags Count -->
            <p class="mt-4 text-lg font-semibold text-gray-800">{{ $blood->units_available }} Bags</p>
        </div>
    @endforeach
</div>



    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    let html5QrCode;
    let lastScanned = null; // store last scanned value

    function openScanner() {
        document.getElementById("scannerModal").classList.remove("hidden");

        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("reader");
        }

        startScanner();
    }

    function startScanner() {
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };

        html5QrCode.start(
            { facingMode: "environment" }, // back camera
            config,
            onScanSuccess,
            (errorMessage) => {
                console.log("Scanning error:", errorMessage);
            }
        ).catch(err => {
            console.error("Camera start error:", err);
            document.getElementById("scan-result").innerText = "❌ Cannot access camera.";
        });
    }

    function closeScanner() {
        document.getElementById("scannerModal").classList.add("hidden");
        lastScanned = null; // reset on close
        if (html5QrCode) {
            html5QrCode.stop().then(() => {
                document.getElementById("reader").innerHTML = "";
            }).catch(err => console.error("Stop failed:", err));
        }
    }

    function onScanSuccess(decodedText) {
        // Ignore if it's the same QR as last time
        if (lastScanned === decodedText) {
            return;
        }
        lastScanned = decodedText;

        document.getElementById("scan-result").innerText = "Scanned: " + decodedText;

        fetch("{{ route('scan.blood') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ qr_data: decodedText })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById("scan-result").innerText = "✅ Inventory updated!";
                setTimeout(() => {
                    closeScanner();
                    location.reload();
                }, 1000);
            } else {
                document.getElementById("scan-result").innerText = "⚠ " + data.message;
            }
        });
    }

    // ✅ Handle QR file upload (still works with duplicate prevention)
    document.addEventListener("DOMContentLoaded", () => {
        const fileInput = document.getElementById("qr-file");
        if (fileInput) {
            fileInput.addEventListener("change", async (e) => {
                const file = e.target.files[0];
                if (!file) return;

                if (!html5QrCode) {
                    html5QrCode = new Html5Qrcode("reader");
                }

                try {
                    const result = await html5QrCode.scanFileV2(file, true);
                    onScanSuccess(result.decodedText);
                } catch (err) {
                    console.error("File scan error:", err);
                    document.getElementById("scan-result").innerText = "❌ Cannot read QR from file.";
                }
            });
        }
    });
</script>
@endsection