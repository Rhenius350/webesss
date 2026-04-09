error id: file:///C:/xampp/tomcat/webapps/quiz/WEB-INF/classes/QuizServlet.java:_empty_/ServletException#
file:///C:/xampp/tomcat/webapps/quiz/WEB-INF/classes/QuizServlet.java
empty definition using pc, found symbol in pc: _empty_/ServletException#
empty definition using semanticdb
empty definition using fallback
non-local guesses:

offset: 241
uri: file:///C:/xampp/tomcat/webapps/quiz/WEB-INF/classes/QuizServlet.java
text:
```scala
import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;

public class QuizServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletExce@@ption, IOException {

        int score = 0;

       if("Hyper Text Markup Language".equals(request.getParameter("q1"))) score++;
if("Design".equals(request.getParameter("q2"))) score++;
if("Server-side language".equals(request.getParameter("q3"))) score++;
if("p".equals(request.getParameter("q4"))) score++;
if("#".equals(request.getParameter("q5"))) score++;
if(".html".equals(request.getParameter("q6"))) score++;
if("color".equals(request.getParameter("q7"))) score++;
if("$".equals(request.getParameter("q8"))) score++;
if("PHP".equals(request.getParameter("q9"))) score++;
if("Apache".equals(request.getParameter("q10"))) score++;

        HttpSession session = request.getSession();
        session.setAttribute("score", score);

        response.sendRedirect("dashboard.jsp");
    }
}
```


#### Short summary: 

empty definition using pc, found symbol in pc: _empty_/ServletException#