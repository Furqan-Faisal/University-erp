@extends('layouts.app')
@section('title', 'Exam Slip')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center w-100 h-100" style="min-height: calc(100vh - 120px);">
    <div class="text-center p-5 bg-white rounded-4 shadow-sm border" style="max-width: 650px; width: 100%;">
        
        <div class="mb-5">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                <span class="material-symbols-outlined" style="font-size: 40px;">history_edu</span>
            </div>
            <h2 class="fw-bold mb-2 text-dark" style="font-size: 2.5rem;">My Exam Slip</h2>
            <p class="text-muted fs-5">Download your official examination slip to present at the exam hall.</p>
        </div>

        @if ($hasUnpaidFees)
            <div class="alert alert-danger text-start shadow-sm border-0 rounded-3 p-4">
                <div class="d-flex align-items-center mb-3">
                    <span class="material-symbols-outlined me-2 fs-4">error</span>
                    <strong class="mb-0 fs-5">Action Required</strong>
                </div>
                <p class="mb-0 fs-6">
                    Your exam slip cannot be generated because you have unpaid fee dues. Please clear your dues from
                    <a href="{{ route('student.fee-challans') }}" class="fw-bold text-danger text-decoration-underline">My Fee Challans</a> first.
                </p>
            </div>
        @elseif ($schedules->isEmpty())
            <div class="alert alert-warning text-start shadow-sm border-0 rounded-3 p-4">
                <div class="d-flex align-items-center mb-3">
                    <span class="material-symbols-outlined me-2 fs-4">warning</span>
                    <strong class="mb-0 fs-5">Not Available</strong>
                </div>
                <p class="mb-0 fs-6">No exam schedule has been published for your courses yet. Please check back later.</p>
            </div>
        @else
            <div class="mt-5 mb-3">
                <a href="{{ route('student.exam-slip.download') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-semibold shadow d-inline-flex align-items-center gap-3 transition-all" style="font-size: 1.25rem;">
                    <span class="material-symbols-outlined" style="font-size: 28px;">download</span>
                    Download Exam Slip PDF
                </a>
            </div>
        @endif
        
    </div>
</div>
@endsection
