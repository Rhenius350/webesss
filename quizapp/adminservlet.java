package com.quiz;
import java.io.*;
import java.sql.*;
import javax.servlet.*;
import javax.servlet.http.*;

public class AdminServlet extends HttpServlet {

protected void doGet(HttpServletRequest request, HttpServletResponse response)
throws ServletException, IOException {

response.setContentType("text/html");
PrintWriter out = response.getWriter();

out.println("<h2>All Scores</h2>");
out.println("<table border=1>");
out.println("<tr><th>ID</th><th>Name</th><th>Subject</th><th>Score</th></tr>");

try{

Class.forName("com.mysql.cj.jdbc.Driver");

Connection con = DriverManager.getConnection(
"jdbc:mysql://localhost:3307/quizdb1","root","");

Statement st = con.createStatement();
ResultSet rs = st.executeQuery("select * from users");

while(rs.next()){
out.println("<tr>");
out.println("<td>"+rs.getInt(1)+"</td>");
out.println("<td>"+rs.getString(2)+"</td>");
out.println("<td>"+rs.getString(3)+"</td>");
out.println("<td>"+rs.getInt(4)+"</td>");
out.println("</tr>");
}

con.close();

}catch(Exception e){
e.printStackTrace();
}

out.println("</table>");
}
}
