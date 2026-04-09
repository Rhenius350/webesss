import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;
import java.sql.*;

public class LoginServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request,
                          HttpServletResponse response)
            throws ServletException, IOException {

        String username = request.getParameter("username");
        String password = request.getParameter("password");

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        if (username == null || password == null) {
            out.println("<html><body>");
            out.println("<h3>Missing credentials!</h3>");
            out.println("<a href='login.html'>Try again</a>");
            out.println("</body></html>");
            return;
        }

        Connection conn = null;
        PreparedStatement stmt = null;
        ResultSet rs = null;

        try {
            conn = DatabaseUtil.getConnection();

            // Check user credentials
            String sql = "SELECT password FROM users WHERE username = ?";
            stmt = conn.prepareStatement(sql);
            stmt.setString(1, username);
            rs = stmt.executeQuery();

            if (rs.next()) {
                String storedPassword = rs.getString("password");
                if (storedPassword.equals(password)) {
                    // Create session
                    HttpSession session = request.getSession();
                    session.setAttribute("username", username);

                    // Set cookie (optional)
                    Cookie cookie = new Cookie("username", username);
                    cookie.setMaxAge(60*60); // 1 hour
                    response.addCookie(cookie);

                    // Redirect to dashboard
                    response.sendRedirect("dashboard");
                } else {
                    out.println("<html><body>");
                    out.println("<h3>Invalid username or password!</h3>");
                    out.println("<a href='login.html'>Try again</a>");
                    out.println("</body></html>");
                }
            } else {
                out.println("<html><body>");
                out.println("<h3>Invalid username or password!</h3>");
                out.println("<a href='login.html'>Try again</a>");
                out.println("</body></html>");
            }

        } catch (SQLException e) {
            e.printStackTrace();
            out.println("<html><body>");
            out.println("<h3>Database error occurred!</h3>");
            out.println("<a href='login.html'>Try again</a>");
            out.println("</body></html>");
        } finally {
            DatabaseUtil.close(conn, stmt, rs);
        }
    }
}