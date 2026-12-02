@hasSection('title')
    @yield('title')
@else
    @php
        $pageTitle = match (true) {
            request()->routeIs('login') => 'Sign in',
            request()->routeIs('register') => 'Activate your account',
            request()->routeIs('password.request', 'password.reset') => 'Reset password',
            request()->routeIs('password.confirm') => 'Confirm password',
            request()->routeIs('verification.notice') => 'Verify email',
            request()->routeIs('*.requests.create') => 'New document request',
            request()->routeIs('*.requests.show') => 'Request details',
            request()->routeIs('*.requests.edit') => 'Edit document request',
            request()->routeIs('*.requests.index') && request()->boolean('archived') => 'Archive',
            request()->routeIs('student.requests.index') => 'My requests',
            request()->routeIs('*.requests.index') => 'Document requests',
            request()->routeIs('*.students.create') => 'Add student',
            request()->routeIs('*.students.edit') => 'Edit student',
            request()->routeIs('*.students.index') => 'Students',
            request()->routeIs('admin.registrars.create') => 'Add registrar',
            request()->routeIs('admin.registrars.edit') => 'Edit registrar',
            request()->routeIs('admin.registrars.index') => 'Registrars',
            request()->routeIs('*.dashboard', 'dashboard') => 'Dashboard',
            request()->routeIs('*.reports') => 'Reports & analytics',
            request()->routeIs('*.academic-calendar') => 'Academic calendar',
            request()->routeIs('admin.settings.programs') => 'Programs',
            request()->routeIs('admin.settings.student-types') => 'Student categories',
            request()->routeIs('admin.settings.document-management.document-weights') => 'Document types',
            request()->routeIs('admin.settings.document-management.student-weights') => 'Priority settings',
            request()->routeIs('admin.settings.document-management.urgency-levels') => 'Urgency levels',
            request()->routeIs('admin.settings.*') => 'Settings',
            request()->routeIs('profile.*') => 'Profile & account',
            request()->routeIs('notifications.*') => 'Notifications',
            default => 'School document services',
        };
    @endphp
    {{ $pageTitle }}
@endif
