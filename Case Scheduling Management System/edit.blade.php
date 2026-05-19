<!-- @extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Case</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cases.update', $case->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="case_number" class="form-label">Case Number</label>
            <input type="text" name="case_number" value="{{ $case->case_number }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="case_title" class="form-label">Case Title</label>
            <input type="text" name="case_title" value="{{ $case->case_title }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="case_type" class="form-label">Case Type</label>
            <input type="text" name="case_type" value="{{ $case->case_type }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="filing_date" class="form-label">Filing Date</label>
            <input type="date" name="filing_date" value="{{ $case->filing_date->format('Y-m-d') }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="case_status" class="form-label">Case Status</label>
            <input type="text" name="case_status" value="{{ $case->case_status }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ $case->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Case</button>
    </form>
</div>
@endsection -->
