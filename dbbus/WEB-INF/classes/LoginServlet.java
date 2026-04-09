import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;
import java.sql.*;

public class LoginServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String user = request.getParameter("username");
        String pass = request.getParameter("password");

        try {
            Class.forName("com.mysql.cj.jdbc.Driver");

            Connection con = DriverManager.getConnection(
                    "jdbc:mysql://localhost:3306/busdb",
                    "root",
                    ""
            );

            PreparedStatement ps = con.prepareStatement(
                    "SELECT * FROM users WHERE username=? AND password=?"
            );

            ps.setString(1, user);
            ps.setString(2, pass);

            ResultSet rs = ps.executeQuery();

            if (rs.next()) {

                HttpSession session = request.getSession();
                session.setAttribute("user", user);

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

            con.close();

        } catch (Exception e) {
            e.printStackTrace();
        }
    }
}