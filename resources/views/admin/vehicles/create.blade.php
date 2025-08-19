@extends('layouts.admin.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Add Vehicle</h2>

    {{-- View RTO Instruction Toggle --}}
    @if($rtoInstruction)
    <div class="mb-4">
        <button class="btn btn-info" type="button" id="toggleRTOBtn">
            View RTO Instruction
        </button>

        <div class="mt-3" id="rtoInstructionContainer" style="display: none;">
            <div class="card card-body">
                {!! $rtoInstruction->instruction !!}

                {{-- Verify Button --}}
                <div class="mt-3 text-end" id="verifyButtonWrapper">
                    <button id="verifyButton" class="btn btn-primary" type="button">
                        Verify Instruction
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Vehicle Form (Initially Hidden) --}}
    <div id="vehicleFormContainer" style="display: none;">
        <form method="POST" action="{{ route('admin.vehicles.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.vehicles.partials.form')

            <button type="submit" class="btn btn-success">Create Vehicle</button>
            <a href="{{ route('admin.vehicles.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('toggleRTOBtn');
        const instructionContainer = document.getElementById('rtoInstructionContainer');
        const verifyBtn = document.getElementById('verifyButton');
        const verifyWrapper = document.getElementById('verifyButtonWrapper');
        const formContainer = document.getElementById('vehicleFormContainer');

        let isRTOVisible = false;
        let isVerified = false;

        // Toggle instruction panel
        toggleBtn.addEventListener('click', function () {
            isRTOVisible = !isRTOVisible;

            instructionContainer.style.display = isRTOVisible ? 'block' : 'none';

            // If instruction panel is reopened after verification, don't show the verify button again
            if (!isRTOVisible) return;

            if (isVerified) {
                verifyWrapper.style.display = 'none'; // Stay hidden
            } else {
                verifyWrapper.style.display = 'block'; // Reset on open if not yet verified
            }
        });

        // Handle verification
        if (verifyBtn) {
            verifyBtn.addEventListener('click', function () {
                isVerified = true;

                // Hide verify button permanently
                verifyWrapper.style.display = 'none';

                // Show form
                formContainer.style.display = 'block';

                // Collapse instruction panel
                instructionContainer.style.display = 'none';
                isRTOVisible = false;

                // Scroll to form
                formContainer.scrollIntoView({ behavior: 'smooth' });
            });
        }
    });
</script>
@endsection
