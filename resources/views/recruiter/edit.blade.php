@extends('layout')

@section('content')
    <h2>Edit Job</h2>
    <form class="form-card" method="POST" action="{{ route('my-jobs.update', $job) }}">
        @csrf
        @method('PUT')
        @include('recruiter.form')
    </form>
@endsection
