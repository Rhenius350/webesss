error id: file:///C:/xampp/tomcat/webapps/SessionBusApp/WEB-INF/classes/LoginServlet.java:_empty_/HttpServletRequest#
file:///C:/xampp/tomcat/webapps/SessionBusApp/WEB-INF/classes/LoginServlet.java
empty definition using pc, found symbol in pc: _empty_/HttpServletRequest#
empty definition using semanticdb
empty definition using fallback
non-local guesses:

offset: 154
uri: file:///C:/xampp/tomcat/webapps/SessionBusApp/WEB-INF/classes/LoginServlet.java
text:
```scala
import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;

public class LoginServlet extends HttpServlet {

    protected void doPost(H@@ttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String user = request.getParameter("username");
        String pass = request.getParameter("password");

        if ("admin".equals(user) && "1234".equals(pass)) {

            // Create session
            HttpSession session = request.getSession();
            session.setAttribute("user", user);

            // Create cookie
            Cookie cookie = new Cookie("username", user);
            cookie.setPath("/SessionBusApp");
            cookie.setMaxAge(60 * 60);
            response.addCookie(cookie);

            response.sendRedirect("booking.jsp");

        } else {
            response.setContentType("text/html");
            PrintWriter out = response.getWriter();
            out.println("<h3>Invalid Login</h3>");
            out.println("<a href='index.html'>Try Again</a>");
        }
    }
}
```


#### Short summary: 

empty definition using pc, found symbol in pc: _empty_/HttpServletRequest#