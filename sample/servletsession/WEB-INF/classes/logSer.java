import java.io.*;
import java.util.*;
import javax.servlet.*;
import javax.servlet.http.*;
public class logSer extends HttpServlet{
    public void doPost(HttpServletRequest request, HttpServletResponse response)throws IOException{
        response.setContentType("text/html");
        PrintWriter out=response.getWriter();
        String username=request.getParameter("username");
        String password=request.getParameter("password");
        if(username.equals("aravi")&&password.equals("123")){
            HttpSession session=request.getSession();
            session.setAttribute("username",username);
            String sessionid=session.getId();
            Cookie cookie=new Cookie("sessionid",sessionid);
            cookie.setMaxAge(60*60);
            response.addCookie(cookie);
            response.sendRedirect("main");

        }}}