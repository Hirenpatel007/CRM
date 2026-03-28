<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 — Session Expired</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#F1F5F9;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .error-container{text-align:center;max-width:500px}
        .error-code{font-size:8rem;font-weight:800;color:#DBEAFE;line-height:1;margin-bottom:10px;letter-spacing:-4px}
        .error-icon{font-size:4rem;color:#3B82F6;margin-bottom:20px}
        .error-title{font-size:1.5rem;font-weight:700;color:#1F2937;margin-bottom:8px}
        .error-message{font-size:1rem;color:#6B7280;margin-bottom:30px;line-height:1.6}
        .error-actions{display:flex;gap:12px;justify-content:center}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:8px;font-size:.9rem;font-weight:500;text-decoration:none;transition:all .2s;border:none;cursor:pointer;font-family:inherit}
        .btn-primary{background:#4F46E5;color:#fff}
        .btn-primary:hover{background:#4338CA}
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">419</div>
        <div class="error-icon"><i class="fas fa-hourglass-end"></i></div>
        <h1 class="error-title">Session Expired</h1>
        <p class="error-message">
            Your session has expired. Please refresh the page and try again.
        </p>
        <div class="error-actions">
            <button class="btn btn-primary" onclick="location.reload()">
                <i class="fas fa-redo"></i> Refresh Page
            </button>
        </div>
    </div>
</body>
</html>