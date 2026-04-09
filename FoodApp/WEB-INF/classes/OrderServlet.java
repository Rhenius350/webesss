import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;
import java.sql.*;

public class OrderServlet extends HttpServlet {

    protected void doPost(HttpServletRequest req, HttpServletResponse res)
            throws IOException {

      res.setContentType("text/html;charset=UTF-8");
res.setCharacterEncoding("UTF-8");
PrintWriter out = res.getWriter();

        String name = req.getParameter("name");
        String phone = req.getParameter("phone");
        String address = req.getParameter("address");
        String food = req.getParameter("food_item");

        int qty = 1;
        try {
            qty = Integer.parseInt(req.getParameter("quantity"));
        } catch (Exception e) {
            out.println("Invalid quantity!");
            return;
        }

        double price = 0;
        if (food.equals("Pizza")) price = 200;
        else if (food.equals("Burger")) price = 100;
        else if (food.equals("Biryani")) price = 150;

        double total = price * qty;

        Connection con = null;
        PreparedStatement ps = null;

        try {
            Class.forName("com.mysql.cj.jdbc.Driver");

            con = DriverManager.getConnection(
                "jdbc:mysql://localhost:3306/foodapp",
                "root",
                ""
            );

            ps = con.prepareStatement(
                "INSERT INTO orders(name, phone, address, food_item, quantity, total_price) VALUES (?, ?, ?, ?, ?, ?)"
            );

            ps.setString(1, name);
            ps.setString(2, phone);
            ps.setString(3, address);
            ps.setString(4, food);
            ps.setInt(5, qty);
            ps.setDouble(6, total);

            int rows = ps.executeUpdate();

            if (rows > 0) {
                out.println("<h2> Order Placed Successfully!</h2>");
                out.println("<p>Total Amount: ₹" + total + "</p>");
            } else {
                out.println(" Failed to place order");
            }

        } catch (Exception e) {
            out.println("<h3>Error: " + e.getMessage() + "</h3>");
        } finally {
            try { if (ps != null) ps.close(); } catch (Exception e) {}
            try { if (con != null) con.close(); } catch (Exception e) {}
        }
    }
}