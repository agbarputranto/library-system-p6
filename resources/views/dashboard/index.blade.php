@extends('layouts.app')

@section('content')

    <h1 class="page-title">Dashboard</h1>

    <p class="page-description">
        Selamat datang di Library System.
        Kelola dan pantau aktivitas perpustakaan dengan mudah.
    </p>

    {{-- Statistics --}}
    <div class="stats">

        <div class="stat-card">
            <h3>Total Books</h3>
            <div class="stat-number">{{ $bookCount }}</div>
        </div>

        <div class="stat-card">
            <h3>Total Members</h3>
            <div class="stat-number">{{ $memberCount }}</div>
        </div>

        <div class="stat-card">
            <h3>Total Categories</h3>
            <div class="stat-number">{{ $categoryCount }}</div>
        </div>

        <div class="stat-card">
            <h3>Total Borrowings</h3>
            <div class="stat-number">{{ $borrowingCount }}</div>
        </div>

        <div class="stat-card">
            <h3>Active Borrowings</h3>
            <div class="stat-number">{{ $activeBorrowingCount }}</div>
        </div>

        <div class="stat-card">
            <h3>Returned Books</h3>
            <div class="stat-number">{{ $returnedCount }}</div>
        </div>

    </div>

    {{-- Quick Access --}}
    <div class="card" style="margin-top: 25px;">
        <h2>Quick Access</h2>

        <p>
            Access library management features quickly.
        </p>

        <a href="{{ route('books.index') }}" class="button">
            View Books
        </a>

        <a href="{{ route('members.index') }}" class="button">
            View Members
        </a>

        <a href="{{ route('borrowings.index') }}" class="button">
            Manage Borrowings
        </a>
    </div>

    {{-- Recent Borrowings --}}
    <div class="card">
        <h2>Recent Borrowing Transactions</h2>

        <p>Latest five borrowing transactions recorded in the system.</p>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Member</th>
                        <th>Book</th>
                        <th>Quantity</th>
                        <th>Borrowing Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentBorrowings as $borrowing)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $borrowing->member->name }}</td>

                            <td>
                                @foreach($borrowing->details as $detail)
                                    {{ $detail->book->title }}<br>
                                @endforeach
                            </td>

                            <td>
                                @foreach($borrowing->details as $detail)
                                    {{ $detail->quantity }}<br>
                                @endforeach
                            </td>

                            <td>
                                {{ $borrowing->borrowing_date->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $borrowing->due_date->format('d/m/Y') }}
                            </td>

                            <td>
                                <span style="
                                    display:inline-block;
                                    padding:6px 10px;
                                    border-radius:5px;
                                    color:white;
                                    background-color:{{ $borrowing->status === 'borrowed' ? '#d97706' : '#086343' }};
                                ">
                                    {{ ucfirst($borrowing->status) }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;">
                                No borrowing transactions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            <a href="{{ route('borrowings.index') }}" class="button">
                View All Transactions
            </a>
        </div>
    </div>

@endsection