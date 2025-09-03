@extends('layouts.app')

@section('content')
    <h1>Admin Dashboard</h1>
    <p>Quick links:</p>
    <ul>
        <li><a href="{{ route('tickets.index') }}">Tickets</a></li>
        <li><a href="{{ route('violations.index') }}">Violations</a></li>
        <li><a href="{{ route('users.index') }}">Users</a></li>
    </ul>
@endsection
