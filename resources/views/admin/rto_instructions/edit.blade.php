<!-- @extends('layouts.busmanager.app')

@section('content')

<div class="container py-4">
    <h2 class="mb-4">Add Instruction</h2>

    @if(session('stored_instruction'))
        <div class="alert alert-success">
            <strong>Instruction Saved:</strong>
            <div>{!! session('stored_instruction') !!}</div>
        </div>
    @endif

    <form method="POST"
          action="{{ isset($instruction) ? route('busmanager.rto_instructions.update', $instruction->id) : route('busmanager.rto_instructions.store') }}">
        @csrf
        @if(isset($instruction))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="instruction" class="form-label">Instruction</label>
            <textarea name="instruction" id="summernote" class="form-control summernote">{!! old('instruction', session('stored_instruction') ?? ($instruction->instruction ?? '')) !!}</textarea>
        </div>

        <button type="submit" class="btn btn-success">
            {{ isset($instruction) ? 'Update Instruction' : 'Submit Instruction' }}
        </button>
        <a href="{{ route('busmanager.rto_instructions.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
</div>
   
     
@endsection -->
