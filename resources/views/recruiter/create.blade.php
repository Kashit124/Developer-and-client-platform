@extends('layout')

@section('content')
    <h2>Post a Job</h2>
    <form class="form-card" method="POST" action="{{ route('my-jobs.store') }}">
        @csrf
        @include('recruiter.form')
    </form>
@endsection
