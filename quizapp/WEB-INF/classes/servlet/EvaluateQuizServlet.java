package servlet;

import java.io.IOException;
import java.io.PrintWriter;
import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.util.HashMap;
import java.util.Map;

import javax.servlet.ServletException;
import javax.servlet.http.HttpServlet;
import javax.servlet.http.HttpServletRequest;
import javax.servlet.http.HttpServletResponse;

public class EvaluateQuizServlet extends HttpServlet {
    
    // Database credentials matching XAMPP MySQL defaults
    private static final String DB_URL = "jdbc:mysql://localhost:3306/quiz";
    private static final String DB_USER = "root";
    private static final String DB_PASS = "";

    @Override
    protected void doPost(HttpServletRequest request, HttpServletResponse response) 
            throws ServletException, IOException {
        
        response.setContentType("text/html;charset=UTF-8");
        PrintWriter out = response.getWriter();
        
        String username = request.getParameter("username");
        if(username == null || username.trim().isEmpty()) {
            username = "Anonymous User";
        }
        
        Map<Integer, String> correctAnswers = new HashMap<>();
        int score = 0;
        int totalQuestions = 0;
        
        try {
            // Load MySQL driver (requires mysql-connector-java.jar)
            Class.forName("com.mysql.cj.jdbc.Driver");
            Connection conn = DriverManager.getConnection(DB_URL, DB_USER, DB_PASS);
            
            // 1. Fetch correct answers from DB
            PreparedStatement getAnswersStmt = conn.prepareStatement("SELECT id, answer FROM questions");
            ResultSet rs = getAnswersStmt.executeQuery();
            while(rs.next()) {
                correctAnswers.put(rs.getInt("id"), rs.getString("answer"));
            }
            rs.close();
            getAnswersStmt.close();
            
            // 2. Cross-reference User Answers
            Map<String, String[]> parameters = request.getParameterMap();
            for (String paramName : parameters.keySet()) {
                if (paramName.startsWith("q_")) {
                    totalQuestions++;
                    int questionId = Integer.parseInt(paramName.substring(2)); // get the ID part
                    String userAnswer = request.getParameter(paramName);
                    
                    if(correctAnswers.containsKey(questionId) && correctAnswers.get(questionId).equals(userAnswer)) {
                        score++;
                    }
                }
            }
            
            // 3. Save Score to Database
            if(totalQuestions > 0) {
                PreparedStatement insertResultStmt = conn.prepareStatement(
                    "INSERT INTO results (username, score, total) VALUES (?, ?, ?)"
                );
                insertResultStmt.setString(1, username);
                insertResultStmt.setInt(2, score);
                insertResultStmt.setInt(3, totalQuestions);
                insertResultStmt.executeUpdate();
                insertResultStmt.close();
            }
            
            conn.close();
            
            // 4. Render output beautifully
            out.println("<!DOCTYPE html>");
            out.println("<html lang='en'>");
            out.println("<head><meta charset='UTF-8'><title>Quiz Result</title>");
            
            // We use inline styling to keep the Servlet isolated but pretty
            out.println("<style>");
            out.println("body { font-family: 'Segoe UI', system-ui, sans-serif; background-color: #f3f4f6; color: #1f2937; margin: 0; padding: 40px; display: flex; justify-content: center;}");
            out.println(".card { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); width: 100%; max-width: 500px; text-align: center;}");
            out.println(".score { font-size: 3rem; font-weight: 800; color: #2563eb; margin: 20px 0;}");
            out.println(".btn { display: inline-block; background-color: #2563eb; color: #fff; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: 500; border: none; font-size: 1rem; cursor: pointer; transition: background 0.2s; margin-top:20px; width: 100%;}");
            out.println(".btn:hover { background-color: #1d4ed8;}");
            out.println(".msg { color: #10b981; font-weight: 600; font-size: 1.2rem; }");
            out.println("</style>");
            
            out.println("</head>");
            out.println("<body>");
            out.println("<div class='card'>");
            out.println("<h2>Quiz Evaluation Complete</h2>");
            out.println("<p>Great job, " + htmlValidate(username) + "!</p>");
            out.println("<div class='score'>" + score + " / " + totalQuestions + "</div>");
            
            double percentage = totalQuestions > 0 ? ((double)score / totalQuestions) * 100 : 0;
            if(percentage >= 80) out.println("<p class='msg'>Excellent Work!</p>");
            else if (percentage >= 50) out.println("<p style='color: #f59e0b; font-weight: 600; font-size: 1.2rem;'>Good Attempt!</p>");
            else out.println("<p style='color: #ef4444; font-weight: 600; font-size: 1.2rem;'>Keep Studying!</p>");
            
            // Retry button points back to PHP running on localhost (default XAMPP port 80). Adjust URL as necessary!
            out.println("<a href='http://localhost/quiz/user.html' class='btn'>Retry Quiz</a>");
            out.println("</div>");
            out.println("</body></html>");
            
        } catch (Exception e) {
            out.println("<h3>Error during evaluation: " + e.getMessage() + "</h3>");
            e.printStackTrace(out);
        }
    }
    
    // Quick sanitizer just for UI
    private String htmlValidate(String input) {
        return input.replace("<", "&lt;").replace(">", "&gt;");
    }
}
