<%
if(session == null || session.getAttribute("user") == null){
    response.sendRedirect("login.jsp");
    return;
}
Integer score = (Integer) session.getAttribute("score");
%>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Your Score: <%= score %> / 10</h2>

<a href="LogoutServlet" class="logout">Logout</a>
</div>

</body>
</html>