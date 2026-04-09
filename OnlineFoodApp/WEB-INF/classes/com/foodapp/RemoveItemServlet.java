package com.foodapp;

import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;
import java.util.*;

public class RemoveItemServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request,
                          HttpServletResponse response)
                          throws ServletException, IOException {

        String item = request.getParameter("item");
        HttpSession session = request.getSession();
        Map<String,Integer> cart = (Map<String,Integer>) session.getAttribute("cart");

        if(cart != null && cart.containsKey(item)){
            cart.remove(item);
        }

        session.setAttribute("cart", cart);
        response.sendRedirect("cart.jsp");
    }
}