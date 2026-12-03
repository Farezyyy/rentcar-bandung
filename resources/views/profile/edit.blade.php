@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <h1 class="h3 mb-1">Profil</h1>
    <p class="text-muted mb-4">Perbarui data akun dan password kamu di sini.</p>

    <div class="row g-4">
        <div class="col-lg-8">
            @include('profile.partials.update-profile-information-form')
            @include('profile.partials.update-password-form')
        </div>

        <div class="col-lg-4">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
