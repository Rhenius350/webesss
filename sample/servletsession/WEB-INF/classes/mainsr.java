import java.io.*;
import java.util.*;
import javax.servlet.*;
import javax.servlet.http.*;
public class mainsr extends HttpServlet{
    public void doGet(HttpServletRequest request, HttpServletResponse response)throws IOException{
        response.setContentType("text/html");
        PrintWriter out=response.getWriter();
        HttpSession session=request.getSession(false);
        if(session==null || session.getAttribute("username")==null){
            response.sendRedirect("index.html");
        }
        out.println("<h1>SESSION ID:"+session.getId()+"</h1>");
        Cookie cookies[]=request.getCookies();
        int temp=0;
        for(Cookie cookie:cookies){
            if(cookie.getName().equals("sessionid")){
                out.println("<h1>COOKIE ID:"+cookie.getValue()+"</h1>");
                temp=1;          
            }
        }
        if(temp==0){
            response.sendRedirect("index.html");
        }
        out.println("<a href='logout'><button>LOGOUT</button></a>");
    }}