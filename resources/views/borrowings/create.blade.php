@extends('layouts.app')

@section('content')
<div style="padding:24px; max-width:700px;">
    <h1>New Borrowing</h1>
    <p>Register a new book borrowing transaction.</p>

    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:12px; margin:15px 0; border-radius:6px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('borrowings.store') }}" method="POST"
          style="margin-top:20px;">
        @csrf

        <div style="margin-bottom:18px;">
            <label>Member</label>
            <select name="member_id" required
                    style="width:100%; padding:10px; margin-top:6px;">
                <option value="">Select Member</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->member_code }} - {{ $member->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:18px;">
            <label>Book</label>
            <select name="book_id" required
                    style="width:100%; padding:10px; margin-top:6px;">
                <option value="">Select Book</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                        {{ $book->title }} (Stock: {{ $book->stock }})
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:20px;">
            <label>Quantity</label>
            <input type="number" name="quantity" min="1"
                   value="{{ old('quantity', 1) }}" required
                   style="width:100%; padding:10px; margin-top:6px;">
        </div>

        <button type="submit"
                style="background:#086343; color:white; padding:10px 18px; border:0; border-radius:5px; cursor:pointer;">
            Save Borrowing
        </button>

        <a href="{{ route('borrowings.index') }}"
           style="margin-left:10px; color:#555; text-decoration:none;">
            Cancel
        </a>
    </form>
</div>
@endsection