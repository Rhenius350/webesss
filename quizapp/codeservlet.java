package com.quiz;
import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;

public class CodeServlet extends HttpServlet {

protected void doPost(HttpServletRequest request, HttpServletResponse response)
throws ServletException, IOException {

String code = request.getParameter("code");

HttpSession session = request.getSession();

if("CN2024".equals(code)) {
session.setAttribute("subject","CN");
response.sendRedirect("namePage.html");
}
else if("OS2024".equals(code)) {
session.setAttribute("subject","OS");
response.sendRedirect("namePage.html");
}
else {
response.getWriter().println("Invalid Code");
}
}
}