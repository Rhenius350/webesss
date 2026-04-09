package com.learnshare;

import java.io.IOException;
import javax.servlet.ServletException;
import javax.servlet.http.HttpServlet;
import javax.servlet.http.HttpServletRequest;
import javax.servlet.http.HttpServletResponse;

public class LoginServlet extends HttpServlet {

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String email = request.getParameter("email");
        String password = request.getParameter("password");

        // Here you would check against database
        boolean loginSuccessful = true; // For demo, always true

        if (loginSuccessful) {
            // Redirect to index/home page
            response.sendRedirect("index.html");
        } else {
            // Redirect back to login page on failure
            response.sendRedirect("login.html");
        }
    }
}