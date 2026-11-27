@extends('layouts.app')

@section('content')
<div style="padding: 24px;">
    <h1>Borrowings</h1>
    <p>Manage book borrowing and return transactions.</p>

    <a href="{{ route('borrowings.create') }}"
       style="display:inline-block; background:#086343; color:white; padding:10px 16px; border-radius:6px; text-decoration:none; margin:15px 0;">
        + New Borrowing
    </a>

    @if(session('success'))
        <div style="background:#d1fae5; color:#065f46; padding:12px; margin-bottom:15px; border-radius:6px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:12px; margin-bottom:15px; border-radius:6px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <table style="width:100%; border-collapse:collapse; margin-top:15px;">
        <thead>
            <tr style="background:#086343; color:white;">
                <th style="padding:12px;">No</th>
                <th style="padding:12px;">Member</th>
                <th style="padding:12px;">Book</th>
                <th style="padding:12px;">Quantity</th>
                <th style="padding:12px;">Borrowing Date</th>
                <th style="padding:12px;">Due Date</th>
                <th style="padding:12px;">Status</th>
                <th style="padding:12px;">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($borrowings as $borrowing)
                <tr style="border-bottom:1px solid #ddd; text-align:center;">
                    <td style="padding:12px;">{{ $loop->iteration }}</td>
                    <td style="padding:12px;">{{ $borrowing->member->name }}</td>
                    <td style="padding:12px;">
                        @foreach($borrowing->details as $detail)
                            {{ $detail->book->title }}<br>
                        @endforeach
                    </td>
                    <td style="padding:12px;">
                        @foreach($borrowing->details as $detail)
                            {{ $detail->quantity }}<br>
                        @endforeach
                    </td>
                    <td style="padding:12px;">{{ $borrowing->borrowing_date->format('d/m/Y') }}</td>
                    <td style="padding:12px;">{{ $borrowing->due_date->format('d/m/Y') }}</td>
                    <td style="padding:12px;">
                        <span style="padding:5px 10px; border-radius:5px; color:white; background:{{ $borrowing->status === 'borrowed' ? '#d97706' : '#086343' }};">
                            {{ ucfirst($borrowing->status) }}
                        </span>
                    </td>
                    <td style="padding:12px;">
                        @if($borrowing->status === 'borrowed')
                            <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to return this book?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="background:#2563eb; color:white; border:0; padding:8px 12px; border-radius:5px; cursor:pointer;">
                                    Return
                                </button>
                            </form>
                        @else
                            <span style="color:#086343;">Completed</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="padding:20px; text-align:center;">
                        No borrowing transactions found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection