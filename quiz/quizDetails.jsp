<%
if(session == null || session.getAttribute("user") == null){
    response.sendRedirect("login.jsp");
    return;
}
%>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Welcome <%= session.getAttribute("user") %></h2>

<p>Total Questions: 10</p>
<p>Each question = 1 mark</p>

<a href="quiz.jsp" class="btn">Start Quiz</a>
</div>

</body>
</html>