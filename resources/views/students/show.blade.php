<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: #1f2937; background: #f8fafc; }
        .container { max-width: 680px; margin: 0 auto; }
        .panel { background: white; border: 1px solid #e5e7eb; border-radius: 6px; padding: 24px; }
        .row { padding: 12px 0; border-bottom: 1px solid #e5e7eb; }
        .row:last-child { border-bottom: 0; }
        .label { display: block; color: #64748b; font-size: 14px; margin-bottom: 4px; }
        .value { font-size: 18px; }
        .actions { display: flex; gap: 10px; align-items: center; margin-top: 18px; }
        .button { display: inline-block; padding: 10px 14px; border-radius: 6px; background: #2563eb; color: white; text-decoration: none; border: 0; cursor: pointer; font-size: 14px; }
        .button.secondary { background: #64748b; }
    </style>
</head>
<body>
    <main class="container">
        <h1>Student Details</h1>

        <section class="panel">
            <div class="row">
                <span class="label">Name</span>
                <span class="value">{{ $student->name }}</span>
            </div>
            <div class="row">
                <span class="label">Email</span>
                <span class="value">{{ $student->email }}</span>
            </div>
            <div class="row">
                <span class="label">Phone</span>
                <span class="value">{{ $student->phone }}</span>
            </div>

            <div class="actions">
                <a class="button" href="{{ route('students.edit', $student) }}">Edit</a>
                <a class="button secondary" href="{{ route('students.index') }}">Back</a>
            </div>
        </section>
    </main>
</body>
</html>
