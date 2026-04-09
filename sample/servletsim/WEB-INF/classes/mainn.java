import java.io.*;
import java.util.*;
import javax.servlet.*;
import javax.servlet.http.*;
public class mainn extends HttpServlet{
    public void doPost(HttpServletRequest request, HttpServletResponse response)throws IOException{
        response.setContentType("text/html");
        PrintWriter out=response.getWriter();
        String name=request.getParameter("name");
        int age=Integer.parseInt(request.getParameter("age"));
        out.println("name:"+name);
        out.println("age:"+age);
 }}