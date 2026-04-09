<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Quiz Login</h2>

<form action="LoginServlet" method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>

<%
String error = (String)request.getAttribute("error");
if(error != null){
%>
<p class="error"><%= error %></p>
<% } %>

</div>

</body>
</html>