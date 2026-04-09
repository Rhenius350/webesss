import java.io.*;
import jakarta.servlet.*;
import jakarta.servlet.http.*;

public class SessionServlet extends HttpServlet {

public void doGet(HttpServletRequest request,
HttpServletResponse response)
throws ServletException, IOException {

response.setContentType("text/html");
PrintWriter out = response.getWriter();

HttpSession session = request.getSession();

session.setAttribute("username", "Student");

String user = (String) session.getAttribute("username");

out.println("Session User: " + user);

Cookie cookie = new Cookie("college","GCT");
response.addCookie(cookie);

out.println("<br>Cookie Added");

Cookie[] cookies = request.getCookies();

if(cookies != null){
for(Cookie c : cookies){
out.println("<br>"+c.getName()+" : "+c.getValue());
}
}

}
}