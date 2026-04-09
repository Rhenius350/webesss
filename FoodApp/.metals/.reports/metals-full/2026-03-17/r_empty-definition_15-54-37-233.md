error id: file:///C:/xampp/tomcat/webapps/FoodApp/WEB-INF/classes/OrderServlet.java:_empty_/HttpServletRequest#
file:///C:/xampp/tomcat/webapps/FoodApp/WEB-INF/classes/OrderServlet.java
empty definition using pc, found symbol in pc: _empty_/HttpServletRequest#
empty definition using semanticdb
empty definition using fallback
non-local guesses:

offset: 181
uri: file:///C:/xampp/tomcat/webapps/FoodApp/WEB-INF/classes/OrderServlet.java
text:
```scala
import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;
import java.sql.*;

public class OrderServlet extends HttpServlet {

    protected void doPost(HttpServ@@letRequest req, HttpServletResponse res)
            throws IOException {

        res.setContentType("text/html");
        PrintWriter out = res.getWriter();

        String name = req.getParameter("name");
        String phone = req.getParameter("phone");
        String address = req.getParameter("address");
        String food = req.getParameter("food_item");
        int qty = Integer.parseInt(req.getParameter("quantity"));

        try {
            Class.forName("com.mysql.cj.jdbc.Driver");

            Connection con = DriverManager.getConnection(
                "jdbc:mysql://localhost:3306/foodapp",
                "root",
                ""
            );

            PreparedStatement ps = con.prepareStatement(
                "INSERT INTO orders(name, phone, address, food_item, quantity) VALUES (?, ?, ?, ?, ?)"
            );

            ps.setString(1, name);
            ps.setString(2, phone);
            ps.setString(3, address);
            ps.setString(4, food);
            ps.setInt(5, qty);

            ps.executeUpdate();

            out.println("<h3>Order Placed Successfully!</h3>");

            con.close();

        } catch (Exception e) {
            out.println("Error: " + e);
        }
    }
}
```


#### Short summary: 

empty definition using pc, found symbol in pc: _empty_/HttpServletRequest#