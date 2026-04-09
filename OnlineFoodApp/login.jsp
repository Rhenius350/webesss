<%@ page language="java" %>
<!DOCTYPE html>
<html>
<head>
    <title>Login - OnlineFoodApp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Login</h2>

    <form action="LoginServlet" method="post">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Login</button>
    </form>

    <p style="color:red;">
        ${requestScope.error}
    </p>
</div>
</body>
</html>