<%@ page session="true" %>

<%
String user = (String) session.getAttribute("user");

if(user == null){
    response.sendRedirect("index.html");
    return;
}

String from = request.getParameter("from");
String to = request.getParameter("to");
String seats = request.getParameter("seats");
%>

<html>
<head>
<title>Bus Booking</title>
</head>

<body>

<h2>Welcome <%= user %></h2>

<h3>Book Bus Ticket</h3>

<form method="post" action="booking.jsp">
From: <input type="text" name="from" required><br><br>
To: <input type="text" name="to" required><br><br>
Seats: <input type="number" name="seats" required><br><br>

<input type="submit" value="Book Ticket">
</form>

<br>

<%
if(from != null && to != null && seats != null){
%>

<h2 style="color:green;">Ticket Booked Successfully!</h2>

<h3>Ticket Details</h3>

Passenger: <%= user %> <br>
From: <%= from %> <br>
To: <%= to %> <br>
Seats: <%= seats %> <br>

<%
}
%>

<br><br>

<a href="LogoutServlet">Logout</a>

</body>
</html>