error id: file:///C:/Tomcat/webapps/OnlineFoodApp/WEB-INF/classes/com/foodapp/AddToCartServlet.java:_empty_/HttpSession#
file:///C:/Tomcat/webapps/OnlineFoodApp/WEB-INF/classes/com/foodapp/AddToCartServlet.java
empty definition using pc, found symbol in pc: _empty_/HttpSession#
empty definition using semanticdb
empty definition using fallback
non-local guesses:

offset: 369
uri: file:///C:/Tomcat/webapps/OnlineFoodApp/WEB-INF/classes/com/foodapp/AddToCartServlet.java
text:
```scala
package com.foodapp;

import java.io.*;
import javax.servlet.*;
import javax.servlet.http.*;
import java.util.*;

public class AddToCartServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request,
                          HttpServletResponse response)
                          throws ServletException, IOException {

        HttpS@@ession session = request.getSession();
        Map<String,Integer> cart = (Map<String,Integer>) session.getAttribute("cart");

        if(cart == null){
            cart = new HashMap<>();
        }

        String[] items = {"Pizza","Burger","Pasta"};

        for(String item : items){
            String qtyStr = request.getParameter("quantity_" + item);
            int qty = 0;
            try { qty = Integer.parseInt(qtyStr); } catch(Exception e) {}
            if(qty > 0){
                cart.put(item, cart.getOrDefault(item,0) + qty);
            }
        }

        session.setAttribute("cart", cart);
        response.sendRedirect("cart.jsp");
    }
}
```


#### Short summary: 

empty definition using pc, found symbol in pc: _empty_/HttpSession#