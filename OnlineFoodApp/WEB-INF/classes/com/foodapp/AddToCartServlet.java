package com.foodapp;

import java.io.IOException;
import java.util.HashMap;
import java.util.Map;

import javax.servlet.*;
import javax.servlet.http.*;

public class AddToCartServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request,
                          HttpServletResponse response)
                          throws ServletException, IOException {

        HttpSession session = request.getSession();

        Map<String,Integer> cart =
        (Map<String,Integer>) session.getAttribute("cart");

        if(cart == null){
            cart = new HashMap<>();
        }

        int pizza = Integer.parseInt(request.getParameter("quantity_Pizza"));
        int burger = Integer.parseInt(request.getParameter("quantity_Burger"));
        int pasta = Integer.parseInt(request.getParameter("quantity_Pasta"));

        if(pizza > 0)
            cart.put("Pizza", pizza);

        if(burger > 0)
            cart.put("Burger", burger);

        if(pasta > 0)
            cart.put("Pasta", pasta);

        session.setAttribute("cart", cart);

        response.sendRedirect("cart.jsp");
    }
}