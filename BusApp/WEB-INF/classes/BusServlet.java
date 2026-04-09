import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;

public class BusServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String name = request.getParameter("name");
        String from = request.getParameter("from");
        String to = request.getParameter("to");
        String seats = request.getParameter("seats");

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        // Ticket Display
        out.println("<html><body>");
        out.println("<h2>🎟 Bus Ticket</h2>");
        out.println("<hr>");
        out.println("<b>Name:</b> " + name + "<br>");
        out.println("<b>From:</b> " + from + "<br>");
        out.println("<b>To:</b> " + to + "<br>");
        out.println("<b>No of Seats:</b> " + seats + "<br>");
        out.println("<hr>");
        out.println("<h3 style='color:green;'>Booking Confirmed ✅</h3>");
        out.println("</body></html>");
    }
}