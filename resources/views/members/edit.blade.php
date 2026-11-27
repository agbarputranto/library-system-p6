@extends('layouts.app')

@section('content')

    <h1 class="page-title">Edit Member</h1>

    <p class="page-description">
        Update library member information.
    </p>

    <div class="card">

        <form action="{{ route('members.update', $member) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Member Name</label>
                <input type="text" name="name"
                    value="{{ old('name', $member->name) }}" required>
            </div>

            <div>
                <label>Member Code</label>
                <input type="text" name="member_code"
                    value="{{ old('member_code', $member->member_code) }}" required>
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone"
                    value="{{ old('phone', $member->phone) }}">
            </div>

            <div>
                <label>Address</label>
                <textarea name="address">{{ old('address', $member->address) }}</textarea>
            </div>

            <button type="submit">Update Member</button>

            <a href="{{ route('members.index') }}">Cancel</a>

        </form>

    </div>

@endsection