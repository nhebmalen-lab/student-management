<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Student Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: #1f2937; background: #f8fafc; }
        .container { max-width: 820px; margin: 0 auto; }
        .panel { background: white; border: 1px solid #e5e7eb; border-radius: 6px; padding: 28px; }
        h1 { margin-top: 0; }
        p { line-height: 1.7; }
        ul { line-height: 1.8; padding-left: 22px; }
        .button { display: inline-block; padding: 10px 14px; border-radius: 6px; background: #2563eb; color: white; text-decoration: none; border: 0; cursor: pointer; font-size: 14px; margin-top: 12px; }
    </style>
</head>
<body>
    <main class="container">
        <section class="panel">
            <h1>About Student Management</h1>

            <p>
                Student Management is a Laravel CRUD application for keeping student records organized.
                It lets users add, view, update, and delete student information from one simple interface.
            </p>

            <p>The system stores each student's basic details:</p>

            <ul>
                <li>Name</li>
                <li>Email address</li>
                <li>Phone number</li>
            </ul>

            <p>
                This project uses Laravel routes, controllers, models, migrations, Blade views, and form
                validation to demonstrate a complete beginner-friendly CRUD workflow.
            </p>

            <a class="button" href="{{ route('students.index') }}">Back to Students</a>
        </section>
    </main>
</body>
</html>
