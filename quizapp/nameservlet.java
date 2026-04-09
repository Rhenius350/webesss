package com.quiz;
import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;

public class NameServlet extends HttpServlet {

protected void doPost(HttpServletRequest request, HttpServletResponse response)
throws ServletException, IOException {

String name = request.getParameter("username");

HttpSession session = request.getSession();
session.setAttribute("username", name);

String subject = (String) session.getAttribute("subject");

if("CN".equals(subject))
response.sendRedirect("cnQuiz.html");
else
response.sendRedirect("osQuiz.html");

}
}