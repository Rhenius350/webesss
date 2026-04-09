import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;
import java.sql.*;

public class RegisterServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request,
                          HttpServletResponse response)
            throws ServletException, IOException {

        String username = request.getParameter("username");
        String password = request.getParameter("password");

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        if (username == null || username.trim().isEmpty() ||
            password == null || password.trim().isEmpty()) {
            out.println("<html><body>");
            out.println("<h3>Username and password cannot be empty!</h3>");
            out.println("<a href='register.html'>Go back to Register</a>");
            out.println("</body></html>");
            return;
        }

        Connection conn = null;
        PreparedStatement stmt = null;

        try {
            conn = DatabaseUtil.getConnection();

            // Check if user already exists
            String checkSql = "SELECT username FROM users WHERE username = ?";
            stmt = conn.prepareStatement(checkSql);
            stmt.setString(1, username);
            ResultSet rs = stmt.executeQuery();

            if (rs.next()) {
                out.println("<html><body>");
                out.println("<h3>User already exists!</h3>");
                out.println("<a href='register.html'>Try again</a>");
                out.println("</body></html>");
                return;
            }

            rs.close();
            stmt.close();

            // Insert new user
            String insertSql = "INSERT INTO users (username, password) VALUES (?, ?)";
            stmt = conn.prepareStatement(insertSql);
            stmt.setString(1, username);
            stmt.setString(2, password);
            stmt.executeUpdate();

            out.println("<html><body>");
            out.println("<h2>Registration Successful!</h2>");
            out.println("<a href='login.html'>Click here to Login</a>");
            out.println("</body></html>");

        } catch (SQLException e) {
            e.printStackTrace();
            out.println("<html><body>");
            out.println("<h3>Database error occurred!</h3>");
            out.println("<a href='register.html'>Try again</a>");
            out.println("</body></html>");
        } finally {
            DatabaseUtil.close(conn, stmt);
        }
    }
}