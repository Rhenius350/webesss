import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;

public class QuizServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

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