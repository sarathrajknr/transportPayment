@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light"> Fee Groups /</span> Create
    </h4>

    <div class="card">
        <h5 class="card-header">Add New Fee Group</h5>
        <div class="card-body">

            {{-- Show Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.fee-groups.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Total Amount</label>
                    <input type="number" step="0.01" name="total_amount" id="total_amount" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Amount Per Day</label>
                    <input type="number" step="0.01" name="amount_per_day" id="amount_per_day" class="form-control" readonly>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('admin.fee-groups.index') }}" class="btn btn-secondary">Cancel</a>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const totalInput = document.getElementById('total_amount');
        const perDayInput = document.getElementById('amount_per_day');

        totalInput.addEventListener('input', function () {
            let total = parseFloat(this.value);
            if (!isNaN(total)) {
                let perDay = (total / 240).toFixed(2);
                perDayInput.value = perDay;
            } else {
                perDayInput.value = '';
            }
        });
    });
</script>
@endpush
