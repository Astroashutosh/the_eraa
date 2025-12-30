<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Expired</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .error-container {
            text-align: center;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            font-size: 6rem;
            color: #dc3545;
        }
        p {
            font-size: 1.25rem;
        }
        a {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1>419</h1>
        <p>Oops! The page has expired due to inactivity.</p>
        <p>Please refresh the page or go back to the previous screen.</p>
        <a href="<?php echo e(url('/')); ?>" class="btn btn-primary">Go to Home</a>
        <a href="javascript:history.back()" class="btn btn-secondary">Go Back</a>
    </div>
</body>
</html>
<?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/errors/419.blade.php ENDPATH**/ ?>