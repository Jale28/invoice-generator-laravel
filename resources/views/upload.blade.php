<!DOCTYPE html>
<html>
<head>
    <title>File Upload</title>
</head>
<body>

    <h2>Upload a File</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
        <p>Uploaded File: {{ session('file') }}</p>
    @endif

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('upload.file') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Select file:</label>
        <input type="file" name="upload_file" required>
        <br><br>
        <button type="submit">Upload</button>
    </form>

    {{-- Back Button --}}
    <div style="margin-top: 30px;">
        <a href="{{ route('dashboard') }}" style="padding: 10px 20px; background-color: #555; color: white; text-decoration: none; border-radius: 5px;">
            ← Back to Dashboard
        </a>
    </div>

</body>
</html>
