@extends('layouts.admin.app')

@section('content')
<div class="container">
    <h2 class="mb-4"> Terms and Condition</h2>

    <form method="POST" action="{{ route('admin.termsandcondition.update', $route->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $route->title }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id ="summernote"  class="form-control summernote">{{ strip_tags($route->description) }}</textarea>
        </div>

        <select class="form-select" name="course" required>
            <option value="">--Select Course--</option>
            <option value="BTech" {{ $term->course == 'BTech' ? 'selected' : '' }}>BTech</option>
            <option value="MTech" {{ $term->course == 'MTech' ? 'selected' : '' }}>MTech</option>
            <option value="MBA" {{ $term->course == 'MBA' ? 'selected' : '' }}>MBA</option>
        </select>


        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="1" {{ $route->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$route->status ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" id="date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Terms and Condition</button>
        <a href="{{ route('admin.termsandcondition.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection

@section('scripts')
<script>
     $(document).ready(function () {
        $('#summernote').summernote({
            height: 200,
            placeholder: 'Type here...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
    });
</script>
@endsection