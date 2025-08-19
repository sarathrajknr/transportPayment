@extends('layouts.busmanager.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">{{ $existingInstruction ? 'Update Instruction' : 'Add Instruction' }}</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('busmanager.rto_instructions.store') }}">
        @csrf
        <div class="mb-3">
            <label for="instruction" class="form-label">Instruction</label>
            <textarea name="instruction" id="summernote" class="form-control summernote">{!! old('instruction', optional($existingInstruction)->instruction) !!}</textarea>
            @error('instruction')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-{{ $existingInstruction ? 'primary' : 'success' }}">
            {{ $existingInstruction ? 'Update Instruction' : 'Submit Instruction' }}
        </button>
        
    </form>
</div>
@endsection

@section('custom-scripts')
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
