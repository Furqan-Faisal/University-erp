@extends('layouts.app')
@section('title', 'Send Email')
@section('content')
    <h3>Send Email / Notice</h3>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('send-email.send') }}" style="max-width: 600px;">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="recipientType">Recipient Type</label>
            <select name="recipient_type" id="recipientType" class="form-select" required>
                <option value="">-- Select --</option>
                <option value="individual">Specific User(s)</option>
                <option value="program">All Students in a Program</option>
                <option value="all_students">All Students</option>
                <option value="all_teachers">All Teachers</option>
            </select>
        </div>

        <div class="mb-3" id="userSelectBox" style="display:none;">
            <label class="form-label" for="userSelect">Select User(s)</label>

            <div class="position-relative mb-2">
                <span class="material-symbols-outlined position-absolute text-secondary"
                    style="right: 12px; top: 50%; transform: translateY(-50%); font-size: 18px;">search</span>
                <input type="text" id="userSearchInput" class="form-control ps-5"
                    placeholder="Search by name or email...">
            </div>

            <select name="user_ids[]" id="userSelect" class="form-select" multiple size="8">
                @foreach ($users as $u)
                    <option value="{{ $u->id }}"
                        data-search="{{ Str::lower($u->name . ' ' . $u->email) }}">
                        {{ $u->name }} ({{ $u->email }})
                    </option>
                @endforeach
            </select>
            <div id="noUserResults" class="text-secondary small mt-1" style="display:none;">No users found.</div>
        </div>

        <div class="mb-3" id="programSelectBox" style="display:none;">
            <label class="form-label" for="program_id">Select Program</label>
            <select name="program_id" id="program_id" class="form-select">
                <option value="">-- Select Program --</option>
                @foreach ($programs as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control" required maxlength="150">
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="body" class="form-control" rows="6" required maxlength="5000"></textarea>
        </div>

        <button class="btn btn-primary">Send Email</button>
    </form>

    <script>
        const typeSelect = document.getElementById('recipientType');
        const userBox = document.getElementById('userSelectBox');
        const programBox = document.getElementById('programSelectBox');

        typeSelect.addEventListener('change', function () {
            userBox.style.display = this.value === 'individual' ? 'block' : 'none';
            programBox.style.display = this.value === 'program' ? 'block' : 'none';
        });

        // Live search filter for the user multi-select
        const userSearchInput = document.getElementById('userSearchInput');
        const userSelect = document.getElementById('userSelect');
        const noUserResults = document.getElementById('noUserResults');
        const userOptions = Array.from(userSelect.options);

        userSearchInput.addEventListener('input', function () {
            const term = this.value.trim().toLowerCase();
            let visibleCount = 0;

            userOptions.forEach(opt => {
                const matches = opt.dataset.search.includes(term);
                opt.style.display = matches ? '' : 'none';
                if (matches) visibleCount++;
            });

            noUserResults.style.display = visibleCount === 0 ? 'block' : 'none';
        });
    </script>
@endsection
