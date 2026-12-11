@extends('layouts.public')

@section('title', 'Apply Online — University ERP')

@section('content')

<section class="pub-page-header">
    <div class="pub-page-header__bg" aria-hidden="true">
        <img src="{{ asset('images/hero/hero-4.webp') }}" alt="" fetchpriority="high">
        <div class="pub-page-header__overlay"></div>
    </div>
    <div class="pub-page-header__texture" aria-hidden="true"></div>

    <div class="pub-container pub-page-header__inner">
        <p class="pub-page-header__breadcrumb">
            <a href="{{ route('home') }}">Home</a> /
            <a href="{{ route('public.admissions') }}">Admissions</a> / Apply Online
        </p>
        <p class="pub-eyebrow pub-eyebrow--center">Fall 2026 Session</p>
        <h1>Apply Online</h1>
    </div>
</section>

<section class="pub-apply">
    <div class="pub-container">

        <div class="pub-apply__stepper" id="pubStepper">
            <div class="pub-apply__step is-active" data-step="1">
                <span class="pub-apply__step-num">1</span>
                <span class="pub-apply__step-label">Personal Info</span>
            </div>
            <div class="pub-apply__step" data-step="2">
                <span class="pub-apply__step-num">2</span>
                <span class="pub-apply__step-label">Academic History</span>
            </div>
            <div class="pub-apply__step" data-step="3">
                <span class="pub-apply__step-num">3</span>
                <span class="pub-apply__step-label">Documents</span>
            </div>
            <div class="pub-apply__step" data-step="4">
                <span class="pub-apply__step-num">4</span>
                <span class="pub-apply__step-label">Review &amp; Submit</span>
            </div>
        </div>

        <div class="pub-form-card">
            <form method="POST" action="{{ route('public.admissions.apply.submit') }}" enctype="multipart/form-data" id="pubApplyForm">
                @csrf

                @if($errors->any())
                    <div class="pub-alert pub-alert--error">
                        Please review the highlighted fields and try again.
                    </div>
                @endif

                <!-- Step 1: Personal Info -->
                <div class="pub-form-step is-active" data-form-step="1">
                    <h3 class="pub-form-step__title">Personal Information</h3>

                    <div class="pub-form-row">
                        <div class="pub-form-group">
                            <label for="first_name">First Name *</label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                            @error('first_name') <span class="pub-form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="pub-form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                            @error('last_name') <span class="pub-form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="pub-form-row">
                        <div class="pub-form-group">
                            <label for="cnic">CNIC / B-Form Number</label>
                            <input type="text" id="cnic" name="cnic" value="{{ old('cnic') }}" placeholder="e.g. 35202-1234567-1">
                            @error('cnic') <span class="pub-form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="pub-form-group">
                            <label for="date_of_birth">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
                            @error('date_of_birth') <span class="pub-form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="pub-form-row">
                        <div class="pub-form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <option value="">Prefer not to say</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="pub-form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required>
                            @error('phone') <span class="pub-form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="pub-form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email') <span class="pub-form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="pub-form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="2">{{ old('address') }}</textarea>
                    </div>

                    <p class="pub-form-subheading">Guardian Details (optional)</p>
                    <div class="pub-form-row">
                        <div class="pub-form-group">
                            <label for="guardian_name">Guardian Name</label>
                            <input type="text" id="guardian_name" name="guardian_name" value="{{ old('guardian_name') }}">
                        </div>
                        <div class="pub-form-group">
                            <label for="guardian_phone">Guardian Phone</label>
                            <input type="text" id="guardian_phone" name="guardian_phone" value="{{ old('guardian_phone') }}">
                        </div>
                    </div>
                    <div class="pub-form-group">
                        <label for="guardian_relation">Relation</label>
                        <input type="text" id="guardian_relation" name="guardian_relation" value="{{ old('guardian_relation') }}" placeholder="e.g. Father, Mother, Guardian">
                    </div>
                </div>

                <!-- Step 2: Academic History -->
                <div class="pub-form-step" data-form-step="2">
                    <h3 class="pub-form-step__title">Academic History</h3>

                    <div class="pub-form-group">
                        <label for="program_id">Program You're Applying For *</label>
                        <select id="program_id" name="program_id" required>
                            <option value="">Select a program</option>
                            @foreach($programs->groupBy(fn($p) => $p->department->faculty->name ?? 'Other') as $facultyName => $facultyPrograms)
                                <optgroup label="{{ $facultyName }}">
                                    @foreach($facultyPrograms as $program)
                                        <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>
                                            {{ $program->department->name }} — {{ $program->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('program_id') <span class="pub-form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="pub-form-row">
                        <div class="pub-form-group">
                            <label for="previous_qualification">Previous Qualification</label>
                            <input type="text" id="previous_qualification" name="previous_qualification" value="{{ old('previous_qualification') }}" placeholder="e.g. Intermediate (FSc), BS Computer Science">
                        </div>
                        <div class="pub-form-group">
                            <label for="previous_institute">Previous Institute</label>
                            <input type="text" id="previous_institute" name="previous_institute" value="{{ old('previous_institute') }}">
                        </div>
                    </div>

                    <p class="pub-form-hint">Fill in whichever grading system your previous result used — percentage or CGPA.</p>
                    <div class="pub-form-row">
                        <div class="pub-form-group">
                            <label for="previous_percentage">Marks Percentage (%)</label>
                            <input type="number" step="0.01" min="0" max="100" id="previous_percentage" name="previous_percentage" value="{{ old('previous_percentage') }}">
                            @error('previous_percentage') <span class="pub-form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="pub-form-group">
                            <label for="previous_cgpa">CGPA (out of 4.0)</label>
                            <input type="number" step="0.01" min="0" max="4" id="previous_cgpa" name="previous_cgpa" value="{{ old('previous_cgpa') }}">
                            @error('previous_cgpa') <span class="pub-form-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Step 3: Documents -->
                <div class="pub-form-step" data-form-step="3">
                    <h3 class="pub-form-step__title">Upload Documents</h3>
                    <p class="pub-form-hint">Optional at this stage — you can also email documents later during review.</p>

                    <div class="pub-file-grid">
                        <label class="pub-file-upload">
                            <input type="file" name="documents[cnic]" accept=".jpg,.jpeg,.png,.pdf" data-filename-target="filenameCnic">
                            <span class="pub-file-upload__icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            </span>
                            <span class="pub-file-upload__text">
                                <strong>CNIC / B-Form Copy</strong>
                                <span class="pub-file-upload__filename" id="filenameCnic">No file chosen</span>
                            </span>
                        </label>

                        <label class="pub-file-upload">
                            <input type="file" name="documents[photo]" accept=".jpg,.jpeg,.png" data-filename-target="filenamePhoto">
                            <span class="pub-file-upload__icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            </span>
                            <span class="pub-file-upload__text">
                                <strong>Passport-size Photograph</strong>
                                <span class="pub-file-upload__filename" id="filenamePhoto">No file chosen</span>
                            </span>
                        </label>

                        <label class="pub-file-upload">
                            <input type="file" name="documents[transcript]" accept=".jpg,.jpeg,.png,.pdf" data-filename-target="filenameTranscript">
                            <span class="pub-file-upload__icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            </span>
                            <span class="pub-file-upload__text">
                                <strong>Academic Transcript</strong>
                                <span class="pub-file-upload__filename" id="filenameTranscript">No file chosen</span>
                            </span>
                        </label>

                        <label class="pub-file-upload">
                            <input type="file" name="documents[domicile]" accept=".jpg,.jpeg,.png,.pdf" data-filename-target="filenameDomicile">
                            <span class="pub-file-upload__icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            </span>
                            <span class="pub-file-upload__text">
                                <strong>Domicile Certificate</strong>
                                <span class="pub-file-upload__filename" id="filenameDomicile">No file chosen</span>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Step 4: Review -->
                <div class="pub-form-step" data-form-step="4">
                    <h3 class="pub-form-step__title">Review Your Application</h3>
                    <p class="pub-form-hint">Please confirm your details before submitting.</p>

                    <div class="pub-review-box" id="pubReviewBox">
                        <div class="pub-review-row"><span>Name</span><strong id="reviewName">—</strong></div>
                        <div class="pub-review-row"><span>Email</span><strong id="reviewEmail">—</strong></div>
                        <div class="pub-review-row"><span>Phone</span><strong id="reviewPhone">—</strong></div>
                        <div class="pub-review-row"><span>Program</span><strong id="reviewProgram">—</strong></div>
                        <div class="pub-review-row"><span>Previous Qualification</span><strong id="reviewQualification">—</strong></div>
                    </div>

                    <label class="pub-checkbox">
                        <input type="checkbox" required>
                        <span>I confirm the information provided is accurate to the best of my knowledge.</span>
                    </label>
                </div>

                <div class="pub-form-nav">
                    <button type="button" class="pub-btn pub-btn--outline-navy" id="pubFormBack" style="visibility:hidden;">&larr; Back</button>
                    <button type="button" class="pub-btn pub-btn--gold" id="pubFormNext">Next &rarr;</button>
                    <button type="submit" class="pub-btn pub-btn--gold" id="pubFormSubmit" style="display:none;">Submit Application</button>
                </div>

            </form>
        </div>

    </div>
</section>

@endsection
