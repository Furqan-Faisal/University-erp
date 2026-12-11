<?php

$roles = [
    'student' => [
        'title' => 'Student Dashboard',
        'desc' => 'Your enrollments, attendance, and results will appear here once that module is built.',
        'icon' => 'school'
    ],
    'teacher' => [
        'title' => 'Teacher Dashboard',
        'desc' => 'Use "My Classes" to mark attendance for your assigned subjects.',
        'icon' => 'history_edu'
    ],
    'registrar' => [
        'title' => 'Registrar Dashboard',
        'desc' => 'Manage university structure, enrollments, and academic sessions here.',
        'icon' => 'how_to_reg'
    ],
    'hod' => [
        'title' => 'HOD Dashboard',
        'desc' => 'Department overview and teacher management will appear here.',
        'icon' => 'groups'
    ],
    'dean' => [
        'title' => 'Dean Dashboard',
        'desc' => 'Faculty overview and higher-level analytics will appear here.',
        'icon' => 'domain'
    ],
    'accountant' => [
        'title' => 'Accountant Dashboard',
        'desc' => 'Fee structures and payment management will appear here.',
        'icon' => 'payments'
    ]
];

$template = <<<EOT
@extends('layouts.app')
@section('title', '{title}')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">{title}</h3>
</div>

<!-- Welcome Banner -->
<div class="card border-0 mb-4" style="background: linear-gradient(135deg, var(--erp-primary) 0%, #1e3a8a 100%); color: white;">
    <div class="card-body p-4 p-md-5 position-relative overflow-hidden">
        <div class="position-relative z-index-1">
            <h4 class="fw-bold mb-2">Welcome Back, {{ auth()->user()->name }}!</h4>
            <p class="mb-0 text-white-50" style="max-width: 500px;">{desc}</p>
        </div>
        <span class="material-symbols-outlined position-absolute" style="font-size: 180px; opacity: 0.1; right: -20px; top: -30px; transform: rotate(-15deg);">{icon}</span>
    </div>
</div>
@endsection
EOT;

$views_dir = 'e:/Project_ERP/erp/resources/views/dashboard';

foreach ($roles as $role => $data) {
    $filepath = $views_dir . '/' . $role . '.blade.php';
    if (file_exists($filepath)) {
        $content = str_replace(
            ['{title}', '{desc}', '{icon}'],
            [$data['title'], $data['desc'], $data['icon']],
            $template
        );
        file_put_contents($filepath, $content);
        echo "Updated $filepath\n";
    }
}
