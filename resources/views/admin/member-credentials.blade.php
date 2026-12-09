@extends('admin.layout', ['active' => 'members'])
@section('title', 'Member login credentials')
@section('content')
<h1>Member login credentials</h1>
@include('admin.partials.member-credentials')
<a href="{{ route('admin.members.index') }}" class="admin-btn">Back to members</a>
@endsection
