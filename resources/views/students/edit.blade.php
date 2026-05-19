<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: #1f2937; background: #f8fafc; }
        .container { max-width: 680px; margin: 0 auto; }
        form { background: white; border: 1px solid #e5e7eb; border-radius: 6px; padding: 24px; }
        label { display: block; font-weight: 700; margin-bottom: 6px; }
        input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        .field { margin-bottom: 16px; }
        .error { color: #dc2626; margin-top: 6px; font-size: 14px; }
        .actions { display: flex; gap: 10px; align-items: center; }
        .button { display: inline-block; padding: 10px 14px; border-radius: 6px; background: #2563eb; color: white; text-decoration: none; border: 0; cursor: pointer; font-size: 14px; }
        .button.secondary { background: #64748b; }
    </style>
</head>
<body>
    <main class="container">
        <h1>Edit Student</h1>

        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $student->name) }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="phone">Phone</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $student->phone) }}" required>
                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <button class="button" type="submit">Update</button>
                <a class="button secondary" href="{{ route('students.index') }}">Cancel</a>
            </div>
        </form>
    </main>
</body>
</html>
