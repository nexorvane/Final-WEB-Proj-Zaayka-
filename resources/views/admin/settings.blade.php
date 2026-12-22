@extends('layouts.admin', ['pageTitle' => 'Settings | Zaayka Admin'])

@section('content')
<h1>Settings</h1>
<p class="page-sub">{{ session('admin_role') === 'super_admin' ? 'Business details used across the website, your password and staff accounts.' : 'Update your manager account password.' }}</p>

@if (session('admin_role') === 'super_admin')
<form method="post" action="{{ route('admin.settings.handle') }}" class="panel admin-section">
    @csrf
    <input type="hidden" name="form" value="site">
    <div class="panel-head"><h2>Website Details</h2></div>
    <div class="form-grid">
        @foreach ($fields as $key => [$label, $type, $hint])
            <div class="{{ in_array($key, ['address', 'announcement'], true) ? 'full' : '' }}">
                <label for="s_{{ $key }}">{{ $label }}</label>
                <input id="s_{{ $key }}" type="{{ $type }}" name="{{ $key }}" value="{{ setting($key) }}">
                @if ($hint)<p class="field-hint">{{ $hint }}</p>@endif
            </div>
        @endforeach
    </div>
    <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold">{!! icon('check') !!} Save Settings</button></div>
</form>
@endif

<div class="admin-grid-2">
    <form method="post" action="{{ route('admin.settings.handle') }}" class="panel">
        @csrf
        <input type="hidden" name="form" value="password">
        <div class="panel-head"><h2>Change Your Password</h2></div>
        <label for="current_password">Current Password</label><input id="current_password" type="password" name="current_password" required>
        <label for="new_password" style="margin-top:14px">New Password</label><input id="new_password" type="password" name="new_password" minlength="8" required>
        <label for="confirm_password" style="margin-top:14px">Confirm New Password</label><input id="confirm_password" type="password" name="confirm_password" required>
        <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-gold">{!! icon('check') !!} Update Password</button></div>
    </form>

    @if (session('admin_role') === 'super_admin')
    <div class="panel">
        <div class="panel-head"><h2>Staff Accounts</h2></div>
        <table style="margin-bottom:20px">
            <thead><tr><th>User</th><th>Role</th><th>Last Login</th><th></th></tr></thead>
            <tbody>
            @foreach ($admins as $a)
                <tr>
                    <td><strong>{{ $a->full_name }}</strong><br><span class="muted text-sm">@{{ $a->username }}</span></td>
                    <td>{{ $a->role === 'super_admin' ? 'Super Admin' : 'Manager' }}</td>
                    <td class="muted text-sm">{{ $a->last_login ? time_ago($a->last_login) : '—' }}</td>
                    <td>
                        @if ((int) $a->id !== (int) session('admin_id'))
                            <form method="post" action="{{ route('admin.settings.handle') }}">@csrf<input type="hidden" name="form" value="delete_admin"><input type="hidden" name="id" value="{{ (int) $a->id }}"><button class="act danger" data-confirm="Remove this staff account?">{!! icon('trash') !!}</button></form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <h3 style="margin-bottom:12px;font-size:1.1rem">Add Staff Member</h3>
        <form method="post" action="{{ route('admin.settings.handle') }}">
            @csrf
            <input type="hidden" name="form" value="add_admin">
            <div class="form-grid">
                <div><label>Username</label><input name="username" required></div>
                <div><label>Full Name</label><input name="full_name" required></div>
                <div><label>Password (8+ chars)</label><input type="password" name="password" minlength="8" required></div>
                <div><label>Role</label><select name="role"><option value="manager">Manager</option><option value="super_admin">Super Admin</option></select></div>
            </div>
            <div class="form-actions" style="justify-content:flex-start"><button type="submit" class="btn btn-small btn-gold">{!! icon('plus') !!} Add Staff</button></div>
        </form>
    </div>
    @endif
</div>
@endsection
