@extends('layouts.app')

@section('title', 'Announcements')

@section('content')

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Announcements</h5>
            <p class="text-muted small mb-0">Post and manage notices for students, teachers, parents and visitors</p>
        </div>
        <a href="{{ route('announcements.create') }}" class="btn" style="background:#1a9c6d;color:#fff;">
            <i class="bi bi-plus-lg"></i> New Announcement
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($announcements->isEmpty())
                <p class="text-muted text-center py-4 mb-0">No announcements posted yet.</p>
            @else
                <table class="table table-hover align-middle mb-0">
                    <thead style="background:#f8f9fa;">
                        <tr>
                            <th class="ps-4">Title</th>
                            <th>Audience</th>
                            <th>Posted By</th>
                            <th>Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($announcements as $announcement)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold">{{ $announcement->title }}</div>
                                    <div class="text-muted small">{{ \Illuminate\Support\Str::limit($announcement->body, 70) }}</div>
                                </td>
                                <td>
                                    @if ($announcement->audience == 'public')
                                        <span class="badge bg-success">Public</span>
                                    @else
                                        <span class="badge bg-light text-dark border">{{ ucfirst($announcement->audience) }}</span>
                                    @endif
                                </td>
                                <td>{{ $announcement->author->name }}</td>
                                <td>{{ $announcement->created_at->format('d M, Y') }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

@endsection