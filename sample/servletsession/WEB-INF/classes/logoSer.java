import java.io.*;
import java.util.*;
import javax.servlet.*;
import javax.servlet.http.*;
public class logoSer extends HttpServlet{
    public void doGet(HttpServletRequest request, HttpServletResponse response)throws IOException{
        response.setContentType("text/html");
        PrintWriter out=response.getWriter();
        HttpSession session=request.getSession(false);
        if(session!=null){
            session.invalidate();
        }
        Cookie cookies[]=request.getCookies();
        for(Cookie cookie:cookies){
            cookie.setMaxAge(0);
            response.addCookie(cookie);
        }
         response.sendRedirect("index.html");
    }}