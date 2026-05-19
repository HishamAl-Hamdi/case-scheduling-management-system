@extends('layouts.app')

@section('content')

<!-- <div class="container-fluid py-4"> -->
    <!-- Header -->
    <!-- <div class="header-container text-center mb-4">
        <h1><i class="fas fa-gavel me-2"></i>Case Scheduling Management System</h1>
    </div> -->

        <!-- Navigation and Add Button -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
            <h2 class="mb-2">Court Rooms Management</h2>
            <div class="d-flex">
                @php $dashUrl = route('dashboard'); @endphp
                <a href="{{ $dashUrl }}" class="btn btn-secondary me-2 mb-2">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#roomModal"
                    onclick="openAddModal()">
                    <i class="fas fa-plus me-1"></i> Add New Room
                </button>
            </div>
        </div>

        <!-- Success Popup -->
        @if(session('success'))
        <div id="successPopup">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
        @endif

        <!-- Court Rooms Table -->
        <div class="card shadow-sm rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <span><i class="fas fa-list me-2"></i> Court Room Records</span>
                <div class="d-flex mt-2 mt-md-0">
                    <form id="searchForm" method="POST" action="{{ route('courtrooms.search') }}" class="d-flex">
                        @csrf
                        <input type="search" name="q" value="{{ old('q', session('courtrooms_filters.q') ?? '') }}" class="form-control form-control-sm me-2" placeholder="General search..." id="searchInput">
                        <input type="text" name="room_name" value="{{ old('room_name', session('courtrooms_filters.room_name') ?? '') }}" class="form-control form-control-sm me-2" placeholder="Room name">
                        <input type="text" name="location" value="{{ old('location', session('courtrooms_filters.location') ?? '') }}" class="form-control form-control-sm me-2" placeholder="Location">
                        <button type="submit" class="btn btn-sm btn-light"><i class="fas fa-filter"></i></button>
                    </form>

                    @if(session('courtrooms_filters'))
                        <form method="POST" action="{{ route('courtrooms.filters.clear') }}" class="ms-2 d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Clear Filters</button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="roomsTable">
                        <thead>
                            <tr>
                                <th>Room ID</th>
                                <th>Room Name</th>
                                <th>Location</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rooms as $room)
                            @php
                                // Use plain numeric id for client-side actions; server-side controllers use route-model binding or numeric ids.
                                $plainId = $room->getKey();
                            @endphp
                            <tr>
                                <td>{{ $room->room_id }}</td>
                                <td>{{ $room->room_name }}</td>
                                <td>{{ $room->location }}</td>
                                <td>{{ $room->description }}</td>
                                <td>
                                    <span
                                        class="status-badge {{ $room->is_active ? 'status-active' : 'status-inactive' }}">
                                        {{ $room->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="action-buttons">
                                    <button class="btn btn-sm btn-info" data-room-id="{{ $plainId }}" onclick="showDetails(this.dataset.roomId)">View</button>
                                        <button class="btn btn-sm btn-warning" data-room='@json(array_merge($room->toArray(), ['id' => $plainId]))' onclick="openEditModal(this.dataset.room)">Edit</button>
                                        <button type="button" class="btn btn-sm btn-danger" data-delete-id="{{ $plainId }}" onclick="confirmDelete(this.dataset.deleteId)">
                                            Delete
                                        </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No court rooms found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Room Form Modal (Add/Edit) -->
        <div class="modal fade" id="roomModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form id="roomForm" method="POST" data-default-action="{{ route('courtrooms.store') }}">
                        @csrf
                        <input type="hidden" id="formMethod" name="_method" value="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalTitle">Add New Court Room</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="roomName" class="form-label">Room Name *</label>
                                    <select class="form-select" name="room_name" id="roomName" required>
                                        <option value="">-- Select Room --</option>
                                        <option value="room1">room1</option>
                                        <option value="room2">room2</option>
                                        <option value="room3">room3</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="location" class="form-label">Location *</label>
                                    <input type="text" class="form-control" name="location" id="location" required readonly aria-readonly="true">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="description"
                                    rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive"
                                        checked>
                                    <label class="form-check-label" for="isActive">Active</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                           @php $roomsUrl = route('courtrooms.index'); @endphp
                           <a href="{{ $roomsUrl }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Room</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Room Detail Modal -->
        <div class="modal fade" id="detailModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Court Room Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Room ID:</strong> <span id="detailId"></span></p>
                                <p><strong>Room Name:</strong> <span id="detailName"></span></p>
                                <p><strong>Location:</strong> <span id="detailLocation"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> <span id="detailStatus"></span></p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <strong>Description:</strong>
                            <p id="detailDescription" class="p-2 bg-light rounded"></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal (Updated to match the screenshot) -->
        <div class="modal fade delete-confirm-modal" id="confirmDeleteModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to <strong style="color: #dc3545;">delete</strong> this court room?</p>
                    </div>
                    <div class="modal-footer">
                        <form id="deleteForm" method="POST" action="">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-delete">Yes, Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </div>

@endsection

@push('scripts')
<script>
    // Show success popup
    document.addEventListener('DOMContentLoaded', function() {
        const popup = document.getElementById('successPopup');
        if(popup) {
            setTimeout(() => {
                popup.style.opacity = '1';
                popup.style.transform = 'translate(-50%, -50%) scale(1)';
            }, 100);
            setTimeout(() => {
                popup.style.opacity = '0';
                popup.style.transform = 'translate(-50%, -50%) scale(0.8)';
            }, 3000);
        }
    });

    function openAddModal() {
        document.getElementById('modalTitle').textContent = "Add New Court Room";
        const form = document.getElementById('roomForm');
        form.action = form.getAttribute('data-default-action');
        document.getElementById('formMethod').value = "POST";
    document.getElementById('roomName').value = "";
    document.getElementById('location').value = ""; // will be filled by change listener when roomName selected
        document.getElementById('description').value = "";
        document.getElementById('isActive').checked = true;
        new bootstrap.Modal(document.getElementById('roomModal')).show();
    }

    function openEditModal(room) {
        // If room is passed as a JSON string (from data-room), parse it
        if (typeof room === 'string') {
            try {
                room = JSON.parse(room);
            } catch (err) {
                console.error('Unable to parse room JSON:', err, room);
                return; // abort if we can't parse
            }
        }

        // Basic validation
        if (!room || (room.room_id === undefined && room.id === undefined)) {
            console.error('Invalid room data provided to openEditModal:', room);
            return;
        }

    const id = room.room_id ?? room.id;

        document.getElementById('modalTitle').textContent = "Edit Court Room";
        const form = document.getElementById('roomForm');
    form.action = `/courtrooms/${id}`;
        document.getElementById('formMethod').value = "PUT";
    document.getElementById('roomName').value = room.room_name ?? '';
    // derive location from room_name mapping when editing (server also enforces this)
    const mapping = { room1: 'first_door', room2: 'second_door', room3: 'third_door' };
    document.getElementById('location').value = mapping[document.getElementById('roomName').value] ?? room.location ?? '';
        document.getElementById('description').value = room.description ?? "";
        document.getElementById('isActive').checked = (room.is_active == 1 || room.is_active === true || room.is_active === '1');
        new bootstrap.Modal(document.getElementById('roomModal')).show();
    }

    function showDetails(id) {
        // id is numeric
        fetch(`/courtrooms/${id}`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('detailId').textContent = data.room_id;
                document.getElementById('detailName').textContent = data.room_name;
                document.getElementById('detailLocation').textContent = data.location;
                document.getElementById('detailDescription').textContent = data.description;
                document.getElementById('detailStatus').textContent = data.is_active ? 'Active' : 'Inactive';
                new bootstrap.Modal(document.getElementById('detailModal')).show();
            });
    }

    function confirmDelete(id) {
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/courtrooms/${id}`;
        new bootstrap.Modal(document.getElementById('confirmDeleteModal')).show();
    }
</script>
<script>
    // Auto-fill location based on selected room name
    document.addEventListener('DOMContentLoaded', function() {
        const mapping = { room1: 'first_door', room2: 'second_door', room3: 'third_door' };
        const roomSelect = document.getElementById('roomName');
        const locationInput = document.getElementById('location');
        if (!roomSelect || !locationInput) return;
        // make sure location is readonly in the DOM
        locationInput.readOnly = true;
        locationInput.setAttribute('aria-readonly', 'true');
        roomSelect.addEventListener('change', function() {
            const val = this.value;
            if (mapping[val]) {
                locationInput.value = mapping[val];
            } else {
                locationInput.value = '';
            }
        });
    });
</script>
@endpush