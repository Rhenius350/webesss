import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;
import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class DashboardServlet extends HttpServlet {

    private List<String> getUserNotes(String username) {
        List<String> notes = new ArrayList<>();
        Connection conn = null;
        PreparedStatement stmt = null;
        ResultSet rs = null;

        try {
            conn = DatabaseUtil.getConnection();
            String sql = "SELECT note FROM notes WHERE username = ? ORDER BY created_at DESC";
            stmt = conn.prepareStatement(sql);
            stmt.setString(1, username);
            rs = stmt.executeQuery();

            while (rs.next()) {
                notes.add(rs.getString("note"));
            }
        } catch (SQLException e) {
            e.printStackTrace();
        } finally {
            DatabaseUtil.close(conn, stmt, rs);
        }

        return notes;
    }

    private void addUserNote(String username, String note) {
        Connection conn = null;
        PreparedStatement stmt = null;

        try {
            conn = DatabaseUtil.getConnection();
            String sql = "INSERT INTO notes (username, note) VALUES (?, ?)";
            stmt = conn.prepareStatement(sql);
            stmt.setString(1, username);
            stmt.setString(2, note);
            stmt.executeUpdate();
        } catch (SQLException e) {
            e.printStackTrace();
        } finally {
            DatabaseUtil.close(conn, stmt);
        }
    }

    private void deleteUserNote(String username, int noteIndex) {
        Connection conn = null;
        PreparedStatement stmt = null;

        try {
            conn = DatabaseUtil.getConnection();
            // Get the note ID at the specified index
            String selectSql = "SELECT id FROM notes WHERE username = ? ORDER BY created_at DESC LIMIT 1 OFFSET ?";
            stmt = conn.prepareStatement(selectSql);
            stmt.setString(1, username);
            stmt.setInt(2, noteIndex);
            ResultSet rs = stmt.executeQuery();

            if (rs.next()) {
                int noteId = rs.getInt("id");
                rs.close();
                stmt.close();

                // Delete the note
                String deleteSql = "DELETE FROM notes WHERE id = ?";
                stmt = conn.prepareStatement(deleteSql);
                stmt.setInt(1, noteId);
                stmt.executeUpdate();
            }
        } catch (SQLException e) {
            e.printStackTrace();
        } finally {
            DatabaseUtil.close(conn, stmt);
        }
    }

    protected void doGet(HttpServletRequest request,
                         HttpServletResponse response)
            throws ServletException, IOException {

        HttpSession session = request.getSession(false);

        if (session == null || session.getAttribute("username") == null) {
            response.sendRedirect("login.html");
            return;
        }

        String username = (String) session.getAttribute("username");

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        // Get notes from database
        List<String> notes = getUserNotes(username);

        out.println("<html><head><title>Dashboard</title></head><body>");
        out.println("<h1>Welcome, " + username + " 👋</h1>");
        out.println("<a href='logout'>Logout</a>");

        // Add Note Form
        out.println("<h2>Add a Note</h2>");
        out.println("<form method='post' action='dashboard'>");
        out.println("<textarea name='note' required></textarea><br>");
        out.println("<button type='submit'>Add Note</button>");
        out.println("</form>");

        // List notes
        out.println("<h2>Your Notes</h2>");
        if (notes.isEmpty()) {
            out.println("<p>No notes yet.</p>");
        } else {
            for (int i = 0; i < notes.size(); i++) {
                out.println("<div style='border:1px solid black; margin:5px; padding:5px;'>");
                out.println("<p>" + notes.get(i).replaceAll("<", "&lt;").replaceAll(">", "&gt;") + "</p>");
                out.println("<a href='dashboard?delete=" + i + "'>Delete</a>");
                out.println("</div>");
            }
        }

        out.println("</body></html>");
    }

    protected void doPost(HttpServletRequest request,
                          HttpServletResponse response)
            throws ServletException, IOException {

        HttpSession session = request.getSession(false);

        if (session == null || session.getAttribute("username") == null) {
            response.sendRedirect("login.html");
            return;
        }

        String username = (String) session.getAttribute("username");
        String note = request.getParameter("note");

        if (note != null && !note.trim().isEmpty()) {
            addUserNote(username, note);
        }

        response.sendRedirect("dashboard");
    }

    // Override service method to handle delete param in GET
    @Override
    protected void service(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        String deleteIndexStr = request.getParameter("delete");
        if (deleteIndexStr != null) {
            HttpSession session = request.getSession(false);
            if (session != null && session.getAttribute("username") != null) {
                String username = (String) session.getAttribute("username");
                try {
                    int deleteIndex = Integer.parseInt(deleteIndexStr);
                    deleteUserNote(username, deleteIndex);
                } catch (NumberFormatException e) {
                    // Ignore invalid delete parameter
                }
            }
            response.sendRedirect("dashboard");
        } else {
            super.service(request, response);
        }
    }
}