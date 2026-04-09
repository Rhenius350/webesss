package com.quiz;
import java.io.*;
import java.sql.*;
import javax.servlet.*;
import javax.servlet.http.*;

public class ScoreServletCN extends HttpServlet {

protected void doPost(HttpServletRequest request, HttpServletResponse response)
throws ServletException, IOException {

int score = 0;
String[] ans = {"1","1","1","1","1","1","1","1","1","1"};

for(int i=0;i<10;i++){
String a = request.getParameter("q"+i);
if(a!=null && a.equals(ans[i])) score++;
}

HttpSession session = request.getSession();
String user = (String) session.getAttribute("username");

try{
Class.forName("com.mysql.cj.jdbc.Driver");
Connection con = DriverManager.getConnection(
"jdbc:mysql://localhost:3307/quizdb1","root","");

PreparedStatement ps = con.prepareStatement(
"INSERT INTO users(username,subject,score) VALUES(?,?,?)");

ps.setString(1,user);
ps.setString(2,"CN");
ps.setInt(3,score);
ps.executeUpdate();

con.close();

}catch(Exception e){e.printStackTrace();}

response.getWriter().println("Score: "+score+"/10");
}
}
