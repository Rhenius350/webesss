import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;
import javax.xml.parsers.*;
import org.w3c.dom.*;

public class StudentServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        String id = request.getParameter("studentId");

        try {

            File file = new File(getServletContext().getRealPath("/WEB-INF/students.xml"));

            DocumentBuilderFactory factory = DocumentBuilderFactory.newInstance();
            DocumentBuilder builder = factory.newDocumentBuilder();
            Document doc = builder.parse(file);

            NodeList list = doc.getElementsByTagName("student");

            boolean found = false;

            for (int i = 0; i < list.getLength(); i++) {

                Element element = (Element) list.item(i);

                String studentId = element.getElementsByTagName("id").item(0).getTextContent();

                if (studentId.equals(id)) {

                    String name = element.getElementsByTagName("name").item(0).getTextContent();
                    String mark = element.getElementsByTagName("mark").item(0).getTextContent();

                    out.println("<html>");
                    out.println("<head>");
                    out.println("<title>Student Details</title>");
                    out.println("<link rel='stylesheet' href='style.css'>");
                    out.println("</head>");
                    out.println("<body>");

                    out.println("<div class='result-box'>");
                    out.println("<h2>Student Details</h2>");
                    out.println("<div class='detail'>Student ID : " + studentId + "</div>");
                    out.println("<div class='detail'>Name : " + name + "</div>");
                    out.println("<div class='detail'>Mark : " + mark + "</div>");
                    out.println("<a href='index.html' class='back-btn'>Search Another Student</a>");
                    out.println("</div>");

                    out.println("</body>");
                    out.println("</html>");

                    found = true;
                    break;
                }
            }

            if (!found) {
                out.println("<h3 style='text-align:center;color:red;'>Student record not found</h3>");
                out.println("<center><a href='index.html'>Go Back</a></center>");
            }

        } catch (Exception e) {
            out.println("<h3>Error reading XML file</h3>");
        }
    }
}