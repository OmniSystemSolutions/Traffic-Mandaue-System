@extends('layouts.app')

@section('content')
<div class="pt-16 lg:ml-64 px-4">
    <div class="p-6 lg:ml-34 pt-20">

    <div class="mt-4">
        @if(session('success'))
            <div id="successMessage" 
                class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded relative transition-opacity duration-500"
                role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>

            <script>
                // Auto-hide after 3 seconds (3000 ms)
                setTimeout(() => {
                    const msg = document.getElementById('successMessage');
                    if (msg) {
                        msg.style.opacity = '0'; // fade out
                        setTimeout(() => msg.style.display = 'none', 500); // fully remove after fade
                    }
                }, 3000);
            </script>
        @endif
    </div>

    <!-- Ticket Header -->
    <div class="text-center border-b pb-2">
        <h2 class="text-xs font-semibold tracking-wide uppercase">Republic of the Philippines</h2>
        <h2 class="text-xs font-semibold tracking-wide uppercase">City of Mandaue</h2>
        <h2 class="text-xs font-semibold tracking-wide uppercase">Traffic Enforcement of Mandaue</h2>
        <p class="text-[10px] text-gray-600">A. Soriano St., Barangay Centro, Mandaue City (230-4500)</p>
        <h1 class="text-lg font-bold mt-2">TRAFFIC CITATION TICKET</h1>
    </div>
        
    <!-- Citation Form -->
    <form id="citationForm" class="max-w-2xl mx-auto bg-white p-6 rounded-2xl shadow-md space-y-4" method="POST" action="{{ route('tickets.store') }}">
        @csrf

        <div class="grid grid-cols-2 gap-4">
        @auth
    @if (auth()->user()->role === 'employee')
        <div>
            <label class="block text-sm font-medium text-gray-600">Ticket No</label>
            <input
                type="text"
                id="ticket_no"
                name="ticket_no"
                value="{{ old('ticket_no', auth()->user()->ticket_start) }}"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm bg-gray-100"
                readonly
            >
        </div>
        @else
                <div>
                    <label class="block text-sm font-medium text-gray-600">Ticket No</label>
                    <input
                        type="text"
                        id="ticket_no"
                        name="ticket_no"
                        value="{{ old('ticket_no') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>
            @endif
        @else
            <div>
                <label class="block text-sm font-medium text-gray-600">Ticket No</label>
                <input
                    type="text"
                    id="ticket_no"
                    name="ticket_no"
                    value="{{ old('ticket_no') }}"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"
                >
            </div>
        @endauth
        @php
            $dateValue = old('date_time',
                isset($ticket) && $ticket->date_time
                    ? $ticket->date_time->format('Y-m-d\TH:i')
                    : now()->format('Y-m-d\TH:i')
            );
            @endphp

            <input
            type="datetime-local"
            id="date_time"
            name="date_time"
            value="{{ $dateValue }}"
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"
        />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600">Driver's License No.</label>
            <input 
                type="text" 
                id="licenseNo" 
                name="driver_license_no" 
                value="{{ old('driver_license_no') }}" 
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>
        <button 
            id="openModalBtn"
            type="button"
            class="flex items-center gap-2 text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-2 focus:outline-none focus:ring-red-300 font-medium rounded-md text-xs px-3 py-1.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900"
        >
            <img src="{{ asset('/images/view-icon.svg') }}" alt="View Icon" class="w-4 h-4">
            <span>Existing Violation</span>
        </button>

                        <script>
    $(document).ready(function() {
        $('#licenseNo').on('input', function() {
            var licenseNo = $(this).val();
            if (licenseNo) {
                $.ajax({
                    type: 'GET',
                    url: '/get-existing-violations',
                    data: { license_no: licenseNo },
                    success: function(data) {
                        $('#existing-violations-list').html('');
                        $.each(data, function(index, value) {
                            $('#existing-violations-list').append('<li>' + value.ticket_no + '</li>');
                        });
                    }
                });
            } else {
                $('#existing-violations-list').html('');
            }
        });
    });
</script>

        <div>
            <label class="block text-sm font-medium text-gray-600">Driver's Name</label>
            <input 
                type="text" 
                id="driverName" 
                name="driver_name" 
                value="{{ old('driver_name') }}" 
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" 
                required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600">Driver's Address</label>
            <input 
                type="text" 
                id="driverAddress" 
                name="driver_address" 
                value="{{ old('driver_address') }}" 
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <script>
        document.getElementById("licenseNo").addEventListener("blur", function() {
            const licenseNo = this.value.trim();
            if (licenseNo) {
                fetch(`/drivers/fetch/${licenseNo}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById("driverName").value = data.driver_name;
                            document.getElementById("driverAddress").value = data.driver_address;
                        }
                    })
                    .catch(err => console.error("Error fetching driver:", err));
            }
        });
        </script>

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
            <label class="block text-sm font-medium text-gray-600">Registered Address</label>
            <input type="text" id="ownerAddress" name="registered_address" value="{{ old('registered_address') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="flex items-center justify-between mb-2">
        <h3 class="text-sm font-semibold text-gray-700">Violation List</h3>
    </div>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($violations->where('is_checklist', true) as $v)
                        <label class="flex items-center">
                        <input type="checkbox" class="violation-checkbox" 
                            name="violations[]" 
                            value="{{ $v->id }}" 
                            data-price="{{ $v->price }}" 
                            data-label="{{ $v->name }}" 
                            {{ in_array($v->id, old('violations', [])) ? 'checked' : '' }}>
                        <span class="ml-2 text-gray-700">{{ $v->name }} (₱{{ number_format($v->price,0) }})</span>
                    </label>
                    @endforeach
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

        <!-- Footer -->
            <div class="border-t pt-4 mt-6 text-sm text-gray-600">
                <p class="mb-1">Signature of Driver: _________________________</p>
                <p class="mb-1">Apprehending Officer: ______________________</p>
                <p class="mt-4 font-semibold">Mary Francis M. Daquipil<br><span class="text-xs">City Prosecutor - Mandaue City</span></p>
            </div>
            <!-- Fine print notice (Bottom part) -->
        <div class="mt-6 border-t pt-4 text-[11px] leading-snug text-gray-700">
            <p class="mb-2">
                <p id="address"><strong>Place of Violation:</strong>______________________________________________</p> 
            </p>
            <p class="mb-2">
                You are directed to report to the Traffic Enforcement Agency of Mandaue (TEAM) office within 
                <strong>seven (7) days</strong> from the date hereof for disposition/appropriate action to this matter.
            </p>
            <p class="mb-2">
                Failure to appear or report within the period stipulated will mean a waiver and/or a criminal complaint against you shall be filed in court pursuant to the provisions of Ord. No. 20-5-86 as amended and other related traffic ordinances.
            </p>

            <!-- Submit -->
            <div class="flex justify-end mt-4">
                <button type="submit" class="w-48 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">
                    Submit Citation
                </button>
            </div>
                </div>

                </form>
            </div>
        </div>

<!-- Modal backdrop -->
<div 
    id="modalBackdrop"
    class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden"
>
    <!-- Modal -->
    <div class="bg-white rounded-2xl shadow-lg max-w-2xl w-full p-6 relative">
        
        <!-- Close button -->
        <button id="closeModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800">
            ✕
        </button>

        <!-- Header -->
        <h2 class="text-xl font-bold text-gray-800 mb-4">Traffic Citation Tickets</h2>

            <!-- Tabs -->
        <div class="border-b mb-4 flex space-x-4">
            @foreach($tickets as $ticket)
            @if($ticket->driver->driver_license_no == $ticket->driver->driver_license_no)
                <button 
                    class="tab-btn pb-2 px-2 font-medium {{ $loop->first ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600' }}"
                    data-tab="{{ $loop->index }}"
                >
                    Ticket #{{ $ticket->ticket_no }}
                </button>
            @endif
        @endforeach
        </div>

    {{-- Search / input field for driver license no --}}
    <form method="GET" action="{{ route('tickets.create') }}" class="mb-4">
        <label for="license_no" class="block text-sm font-medium">Driver License No:</label>
        <input type="text" name="license_no" id="license_no"
            value="{{ old('license_no', $licenseNo ?? '') }}"
            class="border rounded p-2">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Search</button>
    </form>

    {{-- Existing violations --}}
        <div class="space-y-4 text-sm text-gray-700">
    @forelse($tickets as $ticket)
        <div class="tab-content" id="existing-violation-{{ $ticket->id }}">
            <p><strong>Ticket No.:</strong> {{ $ticket->ticket_no }}</p>
            <p><strong>Date & Time:</strong> {{ $ticket->date_time }}</p>
            <p><strong>Driver’s Name:</strong> {{ $ticket->driver->driver_name }}</p>
            <p><strong>Driver’s Address:</strong> {{ $ticket->driver->driver_address }}</p>
            <p><strong>Driver’s License No.:</strong> {{ $ticket->driver->driver_license_no }}</p>
            <p><strong>Make & Color:</strong> {{ $ticket->make }} - {{ $ticket->color }}</p>
            <div>
                <strong>Violations:</strong>
                <ul class="list-disc pl-5 text-sm">
                    @foreach($ticket->violations as $violation)
                        <li>{{ $violation->name }}</li>
                    @endforeach
                </ul>
                <p class="mt-1 text-xs text-gray-600">
                    ({{ count($ticket->violations) }} violations)
                </p>
            </div>
        </div>
    @empty
        <p class="text-red-600">No existing violations for this license.</p>
    @endforelse
</div>

        <!-- Footer -->
        <div class="mt-6 flex justify-end">
            <button id="closeModalBtn2" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400">
                Close
            </button>
        </div>
    </div>
</div>

<script>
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
                imageUrl: "{{ asset('images/traffic-fine-logo.png') }}",
                imageWidth: 80,
                imageHeight: 80,
                imageAlt: "Traffic Fine Logo",
                showCancelButton: true,
                confirmButtonText: 'Print',
                customClass: { popup: 'rounded-2xl shadow-lg' }
            }).then((result) => {
                if (result.isConfirmed) {
                    // submit the form normally
                    e.target.submit();
                }
            });
        });

        document.getElementById("driver_license_no").addEventListener("blur", function() {
    const licenseNo = this.value.trim();
    if (!licenseNo) return;

    fetch(`/tickets/fetch-driver/${licenseNo}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Autofill driver info
                document.getElementById("driver_name").value = data.driver_name;
                document.getElementById("driver_address").value = data.driver_address;

                // Show violations if tickets exist
                if (data.tickets.length > 0) {
                    let violationsHtml = "";
                    data.tickets.forEach(ticket => {
                        violationsHtml += `
                            <div class="border p-2 mb-2 rounded">
                                <p><strong>Ticket #:</strong> ${ticket.ticket_no}</p>
                                <ul>
                                    ${ticket.violations.map(v => `<li>${v.name} - ₱${v.price}</li>`).join("")}
                                </ul>
                            </div>
                        `;
                    });

                    Swal.fire({
                        title: "Existing Violations",
                        html: violationsHtml,
                        icon: "warning"
                    });
                }
            }
        })
        .catch(err => console.error("Error:", err));
});

</script>

{{-- Get Location Script --}}
<script>
    const pinnedLat = 10.33107;   // latitude
    const pinnedLon = 123.94682;  // longitude

    function getLocation(event) {
        if (event) event.preventDefault();

        if (navigator.geolocation && location.hostname === "localhost") {
            // Allow geolocation only if running on localhost
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            // Always use pinned location when not on localhost
            fetchPinnedLocation();
        }
    }

    function showPosition(position) {
        const lat = position.coords.latitude;
        const lon = position.coords.longitude;

        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`)
            .then(response => response.json())
            .then(data => {
                let fullAddress = data.display_name;
                let parts = fullAddress.split(",").map(s => s.trim());
                let trimmed = parts.slice(0, -3).join(", ");
                document.getElementById("address").innerHTML = `<b>Place of Violation:</b> ${trimmed}`;
            })
            .catch(err => {
                document.getElementById("address").innerText = "Error fetching address: " + err;
            });
    }

    function showError(error) {
        // If geolocation fails, fallback to pinned location
        fetchPinnedLocation();
    }

    function fetchPinnedLocation() {
        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${pinnedLat}&lon=${pinnedLon}&format=json`)
            .then(res => res.json())
            .then(data => {
                let address = data.display_name;
                document.getElementById("address").innerHTML = `<b>Place of Violation:</b> ${address}`;
            })
            .catch(err => {
                document.getElementById("address").innerText = "Error fetching pinned location: " + err;
            });
    }

    // 🚀 Auto-run when page loads
    window.onload = getLocation;
</script>


<script>
    // Elements
    const openBtn = document.getElementById("openModalBtn");
    const modal = document.getElementById("modalBackdrop");
    const closeBtn = document.getElementById("closeModalBtn");
    const closeBtn2 = document.getElementById("closeModalBtn2");
    const tabBtns = document.querySelectorAll(".tab-btn");
    const tabContents = document.querySelectorAll(".tab-content");

    // Open modal
    openBtn.addEventListener("click", () => {
        modal.classList.remove("hidden");
    });

    // Close modal
    function closeModal() {
        modal.classList.add("hidden");
    }
    closeBtn.addEventListener("click", closeModal);
    closeBtn2.addEventListener("click", closeModal);
    modal.addEventListener("click", (e) => {
        if (e.target === modal) closeModal();
    });

    // Tab switching
    tabBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            const tabId = btn.getAttribute("data-tab");

            // Update button styles
            tabBtns.forEach(b => b.classList.remove("border-b-2", "border-blue-600", "text-blue-600"));
            tabBtns.forEach(b => b.classList.add("text-gray-600"));
            btn.classList.add("border-b-2", "border-blue-600", "text-blue-600");

            // Show correct tab
            tabContents.forEach(content => {
                content.classList.add("hidden");
                if (content.getAttribute("data-tab") === tabId) {
                    content.classList.remove("hidden");
                }
            });
        });
    });
</script>


</body>
</html>
@endsection
