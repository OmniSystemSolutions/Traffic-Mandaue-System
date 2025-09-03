@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Ticket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* small inline style for map height in tailwind container */
        .map-iframe{ height:300px }
    </style>
</head>
<body class="bg-gray-100">
    </header>

     <!-- Page Content -->
    <main class="p-6">
    <!-- Citation Form -->
    <form id="citationForm" class="max-w-2xl mx-auto bg-white p-6 rounded-2xl shadow-md space-y-4" method="POST" action="{{ route('tickets.store') }}">
        @csrf

        <h2 class="text-xl font-bold text-gray-700">Traffic Citation Ticket</h2>

        <!-- Driver Info -->
            <div>
            <label class="block text-sm font-medium text-gray-600">Date & Time</label>
            <input type="datetime-local" id="date_time" name="date_time" value="{{ old('date_time') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600">Ticket No</label>
            <input type="text" id="ticket_no" name="ticket_no" value="{{ old('ticket_no') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600">Driver's Name</label>
            <input type="text" id="driverName" name="driver_name" value="{{ old('driver_name') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600">Address</label>
            <input type="text" id="driverAddress" name="driver_address" value="{{ old('driver_address') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600">Driver's License No.</label>
            <input type="text" id="licenseNo" name="driver_license_no" value="{{ old('driver_license_no') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600">Vehicle Plate No.</label>
            <input type="text" id="vehiclePlate" name="vehicle_plate_no" value="{{ old('vehicle _plate_no') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-600">Make</label>
                <input type="text" id="make" name="make" value="{{ old('make') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Color</label>
                <input type="text" id="color" name="color" value="{{ old('color') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600">Registered Owner</label>
            <input type="text" id="registeredOwner" name="registered_owner" value="{{ old('registered_owner') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600">Owner Address</label>
            <input type="text" id="ownerAddress" name="registered_address" value="{{ old('registered_address') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Violation Checklist -->
        <div>
            <h3 class="text-lg font-semibold text-gray-700 mt-4 mb-2">Violation List</h3>
            <div class="space-y-2">
                @foreach($violations as $v)
                <label class="flex items-center">
                    <input type="checkbox" class="violation-checkbox" name="violations[]" value="{{ $v->id }}" data-price="{{ $v->price }}" data-label="{{ $v->name }}" {{ in_array($v->id, old('violations', [])) ? 'checked' : '' }}>
                    <span class="ml-2 text-gray-700">{{ $v->name }} (₱{{ number_format($v->price,0) }})</span>
                </label>
                @endforeach
            </div>
        </div>

        <!-- Other Violation -->
        <div>
            <label class="block text-sm font-medium text-gray-600">Other Violation (Please specify)</label>
            <input type="text" id="otherViolation" name="other_violation" value="{{ old('other_violation') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Admit or Under Protest -->
        <div>
            <h3 class="text-sm font-medium text-gray-600">Disposition</h3>
            <label class="flex items-center">
                <input type="radio" name="disposition" value="Admit" class="mr-2" {{ old('disposition','Admit') === 'Admit' ? 'checked' : '' }}>
                Admit
            </label>
            <label class="flex items-center">
                <input type="radio" name="disposition" value="Under Protest" class="mr-2" {{ old('disposition') === 'Under Protest' ? 'checked' : '' }}>
                Under Protest
            </label>
        </div>

        <div class="flex gap-3">
            <button type="button" id="getLocationBtn" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                <!-- Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11.25c.414 0 .75.336.75.75s-.336.75-.75-.75.336-.75.75-.75z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19.5c4.142 0 7.5-3.358 7.5-7.5S16.142 4.5 12 4.5 4.5 7.858 4.5 12s3.358 7.5 7.5 7.5z" />
                </svg>
                Get Location
            </button>

            <div class="flex-1"></div>

            <button type="submit" class="w-48 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Submit Citation</button>
        </div>

    </form>
    </main>

    <!-- Google Maps Iframe -->
    <div class="max-w-2xl mx-auto mt-4">
        <iframe id="mapFrame" class="w-full map-iframe rounded-xl shadow" style="border:0;" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" src=""></iframe>
    </div>
  
    <script>
    // Dropdown Menu Logic
        const userMenuButton = document.getElementById("userMenuButton");
        const userMenu = document.getElementById("userMenu");

    // Toggle dropdown on click
        if(userMenuButton){
            userMenuButton.addEventListener("click", () => {
                userMenu.classList.toggle("hidden");
            });
        }

    // Close dropdown when clicking outside
    document.addEventListener("click", (event) => {
        if (!userMenuButton.contains(event.target) && !userMenu.contains(event.target)) {
            userMenu.classList.add("hidden");
        }
    });
  
        // Violation Checkbox Logic
        const checkboxes = document.querySelectorAll(".violation-checkbox");
        let total = 0;

        checkboxes.forEach(cb => {
            cb.addEventListener("change", function() {
                const amount = parseInt(this.dataset.price || 0);
                if (this.checked) {
                    total += amount;
                } else {
                    total -= amount;
                }
                console.log("Current Total: ₱" + total);
            });
        });

        // On submit, show summary then submit if confirmed
        document.getElementById("citationForm").addEventListener("submit", function(e) {
            e.preventDefault();

            // const name = document.getElementById("driverName").value;
            // const address = document.getElementById("driverAddress").value;
            // const license = document.getElementById("licenseNo").value;
            // const otherViolation = document.getElementById("otherViolation").value;
            // const disposition = document.querySelector("input[name='disposition']:checked").value;

            const dateTime = document.getElementById("date_time").value;
            const ticketNo = document.getElementById("ticket_no").value;
            const name = document.getElementById("driverName").value;
            const address = document.getElementById("driverAddress").value;
            const license = document.getElementById("licenseNo").value;
            const vehiclePlate = document.getElementById("vehiclePlate").value;
            const make = document.getElementById("make").value;
            const color = document.getElementById("color").value;
            const registeredOwner = document.getElementById("registeredOwner").value;
            const ownerAddress = document.getElementById("ownerAddress").value;
            const otherViolation = document.getElementById("otherViolation").value;
            const disposition = document.querySelector("input[name='disposition']:checked").value;


            let selectedViolations = [];
            checkboxes.forEach(cb => {
                if (cb.checked) selectedViolations.push(cb.dataset.label);
            });

            if (otherViolation) selectedViolations.push(otherViolation);

            Swal.fire({
                title: "Citation Summary",
                html: `
                    <div class="text-left">
                    <p><strong>Date & Time:</strong> ${dateTime}</p>
                    <p><strong>Ticket No:</strong> ${ticketNo}</p>
                    <p><strong>License No:</strong> ${license}</p>
                    <p><strong>Driver Name:</strong> ${name}</p>
                    <p><strong>Driver Address:</strong> ${address}</p>
                    <p><strong>Vehicle Plate No:</strong> ${vehiclePlate}</p>
                    <p><strong>Make:</strong> ${make}</p>
                    <p><strong>Color:</strong> ${color}</p>
                    <p><strong>Registered Owner:</strong> ${registeredOwner}</p>
                    <p><strong>Owner Address:</strong> ${ownerAddress}</p>
                    <p><strong>Disposition:</strong> ${disposition}</p>
                    <hr class="my-2">
                    <p><strong>Violations:</strong></p>
                    <ul class="list-disc pl-5">
                            ${selectedViolations.map(v => `<li>${v}</li>`).join("")}
                    </ul>
                    <hr class="my-2">
                    <p class="text-lg font-bold">Total: ₱${total}</p>
                    </div>
                `,
                imageUrl: "{{ asset('traffic-fine-logo.png') }}",
                imageWidth: 80,
                imageHeight: 80,
                imageAlt: "Traffic Fine Logo",
                showCancelButton: true,
                confirmButtonText: 'Confirm and Save',
                customClass: { popup: 'rounded-2xl shadow-lg' }
            }).then((result) => {
                if (result.isConfirmed) {
                    // submit the form normally
                    e.target.submit();
                }
            });
        });

    // Get Location Button Logic
    const getLocationButton = document.getElementById("getLocationBtn");
    const mapFrame = document.getElementById("mapFrame");

    getLocationButton.addEventListener("click", () => {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                console.log("Latitude:", lat, "Longitude:", lng);

                // Embed Google Map into iframe
                mapFrame.src = `https://www.google.com/maps?q=${lat},${lng}&hl=es;z=14&output=embed`;
            }, (error) => {
                alert("Error getting location: " + error.message);
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    });
</script>

</body>
</html>
@endsection
