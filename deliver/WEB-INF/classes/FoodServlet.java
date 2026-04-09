import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;
import javax.xml.parsers.*;
import org.w3c.dom.*;

public class FoodServlet extends HttpServlet {
    protected void doPost(HttpServletRequest request,
                          HttpServletResponse response)
                          throws ServletException, IOException {
        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        String id = request.getParameter("foodId");

        try {
            String path = getServletContext().getRealPath("/data/food.xml");
            File file = new File(path);

            DocumentBuilderFactory factory = DocumentBuilderFactory.newInstance();
            DocumentBuilder builder = factory.newDocumentBuilder();
            Document doc = builder.parse(file);
            doc.getDocumentElement().normalize();

            NodeList list = doc.getElementsByTagName("food");
            boolean found = false;

            // Start HTML page with styling
            out.println("<!DOCTYPE html>");
            out.println("<html>");
            out.println("<head>");
            out.println("<title>Food Details</title>");
            out.println("<style>");
            out.println("body {");
            out.println("  font-family: 'Georgia', serif;");
            out.println("  background: linear-gradient(to bottom, #fdf6e3, #ffeedd);");
            out.println("  display: flex;");
            out.println("  justify-content: center;");
            out.println("  align-items: center;");
            out.println("  height: 100vh;");
            out.println("  margin: 0;");
            out.println("}");
            out.println(".card {");
            out.println("  background-color: #fff8e7;");
            out.println("  border: 3px solid #d4af37;");
            out.println("  border-radius: 15px;");
            out.println("  padding: 30px;");
            out.println("  box-shadow: 0 10px 20px rgba(0,0,0,0.2);");
            out.println("  text-align: center;");
            out.println("  width: 350px;");
            out.println("}");
            out.println("h2 { color: #b8860b; }"); 
            out.println("p { font-size: 18px; margin: 10px 0; }");
            out.println("</style>");
            out.println("</head>");
            out.println("<body>");

            for(int i = 0; i < list.getLength(); i++) {
                Node node = list.item(i);

                if(node.getNodeType() == Node.ELEMENT_NODE) {
                    Element e = (Element) node;
                    String foodId = e.getElementsByTagName("id").item(0).getTextContent();

                    if(foodId.equals(id)) {
                        String name = e.getElementsByTagName("name").item(0).getTextContent();
                        String price = e.getElementsByTagName("price").item(0).getTextContent();

                        out.println("<div class='card'>");
                        out.println("<h2>Food Details</h2>");
                        out.println("<p><strong>Name:</strong> " + name + "</p>");
                        out.println("<p><strong>Price:</strong> Rs. " + price + "</p>");
                        out.println("</div>");

                        found = true;
                        break;
                    }
                }
            }

            if(!found) {
                out.println("<div class='card'>");
                out.println("<h2 style='color:red;'>Food ID Not Found</h2>");
                out.println("</div>");
            }

            out.println("</body>");
            out.println("</html>");

        } catch(Exception e) {
            out.println("<div class='card'>");
            out.println("<h2 style='color:red;'>Error:</h2>");
            out.println("<p>" + e.getMessage() + "</p>");
            out.println("</div>");
        }
    }
}