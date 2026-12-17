<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging out... | Gw esports</title>
    <meta http-equiv="refresh" content="3;url=login.php">
</head>
<body>
    <p style="font-family: Poppins, sans-serif; text-align:center; margin-top:40vh; color:#64748b;">Logging you out...</p>
    <script>
        try {
            localStorage.removeItem('gwUser');
            sessionStorage.removeItem('gwUser');
        } catch (e) {}
        setTimeout(function () { window.top.location.href = 'login.php'; }, 500);
    </script>
</body>
</html>
