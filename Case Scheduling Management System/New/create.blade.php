@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Create Court Room</h2>
        <a href="{{ route('courtrooms.index') }}" class="btn btn-secondary">Back to Rooms</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('courtrooms.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="roomName" class="form-label">Room Name *</label>
                        <input type="text" class="form-control" name="room_name" id="roomName" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="location" class="form-label">Location *</label>
                        <input type="text" class="form-control" name="location" id="location" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" name="description" id="description" rows="4"></textarea>
                </div>

                <div class="mb-3 form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="is_active" id="isActive" checked>
                    <label for="isActive" class="form-check-label">Active</label>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('courtrooms.index') }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
