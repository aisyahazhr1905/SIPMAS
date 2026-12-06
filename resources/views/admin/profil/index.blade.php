@extends('layouts.admin')

@section('title', 'Profil Admin - SIPMAS')

@section('breadcrumb', 'Profil')

@section('content')

<div class="page-header">
    <div>
        <h1>Profil Admin</h1>
        <p>Informasi akun administrator SIPMAS.</p>
    </div>
</div>

<div class="profile-card">

    <div class="profile-avatar">
        AD
    </div>

    <div class="profile-info">
        <h2>{{ Auth::user()->nama_lengkap ?? 'Admin SIPMAS' }}</h2>

        <p>
            {{ Auth::user()->email ?? '-' }}
        </p>

        <span class="role-badge">
            ADMIN
        </span>
    </div>

</div>

<style>
.page-header {
    margin-bottom: 24px;
}

.page-header h1 {
    margin: 0;
    color: #183b5d;
    font-size: 32px;
}

.page-header p {
    margin-top: 6px;
    color: #6b8299;
    font-size: 16px;
}

.profile-card {
    background: #ffffff;
    border: 1px solid #d7e1eb;
    border-radius: 16px;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 24px;
    max-width: 700px;
}

.profile-avatar {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: #2f7fbd;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 700;
}

.profile-info h2 {
    margin: 0 0 8px;
    color: #183b5d;
}

.profile-info p {
    margin: 0 0 12px;
    color: #6b8299;
}

.role-badge {
    display: inline-block;
    background: #2f7fbd;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}
</style>

@endsection