<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: #1f2937; background: #f8fafc; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .nav { display: flex; gap: 10px; align-items: center; }
        .button { display: inline-block; padding: 10px 14px; border-radius: 6px; background: #2563eb; color: white; text-decoration: none; border: 0; cursor: pointer; font-size: 14px; }
        .button.secondary { background: #64748b; }
        .button.danger { background: #dc2626; }
        .alert { padding: 12px 14px; border-radius: 6px; background: #dcfce7; color: #166534; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; background: white; border: 1px solid #e5e7eb; }
        th, td { padding: 12px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        th { background: #f1f5f9; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .empty { padding: 24px; background: white; border: 1px solid #e5e7eb; border-radius: 6px; text-align: center; }
    </style>
</head>
<body>
    <main class="container">
        <div class="header">
            <h1>Students</h1>
            <div class="nav">
                <a class="button secondary" href="{{ route('about') }}">About</a>
                <a class="button" href="{{ route('students.create') }}">Add Student</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if ($students->isEmpty())
            <div class="empty">No students yet.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button secondary" href="{{ route('students.show', $student) }}">View</a>
                                    <a class="button secondary" href="{{ route('students.edit', $student) }}">Edit</a>
                                    <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </main>
</body>
</html>
