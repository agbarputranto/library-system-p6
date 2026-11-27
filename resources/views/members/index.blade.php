@extends('layouts.app')

@section('content')

    <h1 class="page-title">Members</h1>

    <p class="page-description">
        Manage registered library members.
    </p>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form tambah anggota --}}
    <div class="card">
        <h3>Add New Member</h3>

        <form action="{{ route('members.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 12px;">
                <label>Member Name</label><br>
                <input type="text" name="name"
                    value="{{ old('name') }}" required>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Member Code</label><br>
                <input type="text" name="member_code"
                    value="{{ old('member_code') }}" required>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Phone</label><br>
                <input type="text" name="phone"
                    value="{{ old('phone') }}">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Address</label><br>
                <textarea name="address">{{ old('address') }}</textarea>
            </div>

            <button type="submit"
                style="padding: 8px 16px; background-color: #086343; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Add Member
            </button>
        </form>
    </div>

    {{-- Daftar anggota --}}
    <div class="card">
        <h3>Member List</h3>

        <table border="1" cellpadding="10" cellspacing="0"
            style="width: 100%; border-collapse: collapse;">

            <thead>
                <tr style="background-color: #086343; color: white;">
                    <th>No</th>
                    <th>Member Code</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $member->member_code }}</td>
                        <td>{{ $member->name }}</td>
                        <td>{{ $member->phone ?? '-' }}</td>
                        <td>{{ $member->address ?? '-' }}</td>

                        <td>
                            <div style="display: flex; gap: 8px; align-items: center;">

                                {{-- Tombol Edit --}}
                                <a href="{{ route('members.edit', $member) }}"
                                    style="display: inline-block; padding: 6px 12px; background-color: #2563eb; color: white; text-decoration: none; border-radius: 4px; font-size: 14px;">
                                    Edit
                                </a>

                                {{-- Tombol Delete --}}
                                <form action="{{ route('members.destroy', $member) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this member?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        style="padding: 6px 12px; background-color: #dc2626; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">
                            No members registered yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

@endsection