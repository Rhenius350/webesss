<%@ page import="java.sql.*" %>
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

boolean booked = false;

if(from != null && to != null && seats != null){
    try{
        Class.forName("com.mysql.cj.jdbc.Driver");

        Connection con = DriverManager.getConnection(
        "jdbc:mysql://localhost:3306/busdb","root","");

        PreparedStatement ps = con.prepareStatement(
        "INSERT INTO bookings(username, from_place, to_place, seats) VALUES(?,?,?,?)");

        ps.setString(1, user);
        ps.setString(2, from);
        ps.setString(3, to);
        ps.setInt(4, Integer.parseInt(seats));

        ps.executeUpdate();
        booked = true;

        con.close();
    }catch(Exception e){
        e.printStackTrace();
    }
}
%>

<html>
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
if(booked){
%>

<h2 style="color:green;">Ticket Booked Successfully!</h2>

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