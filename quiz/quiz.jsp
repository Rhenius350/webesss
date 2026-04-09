<%@ page import="java.util.*" %>

<%
if(session == null || session.getAttribute("user") == null){
    response.sendRedirect("login.jsp");
    return;
}

/* Questions + Options */
class Question {
    String question;
    List<String> options;
    String answer;

    Question(String q, String[] opts, String ans){
        question = q;
        options = new ArrayList<>(Arrays.asList(opts));
        answer = ans;
    }
}

List<Question> questions = new ArrayList<>();

questions.add(new Question("HTML stands for?",
    new String[]{"Hyper Text Markup Language","High Text Machine Language","Hyper Tool Multi Language","Home Text Markup Language"},
    "Hyper Text Markup Language"));

questions.add(new Question("CSS is used for?",
    new String[]{"Design","Database","Programming","Networking"},
    "Design"));

questions.add(new Question("PHP is?",
    new String[]{"Server-side language","Frontend language","Database","Operating System"},
    "Server-side language"));

questions.add(new Question("Paragraph tag?",
    new String[]{"p","div","h1","span"},
    "p"));

questions.add(new Question("ID selector symbol?",
    new String[]{"#",".","@","$"},
    "#"));

questions.add(new Question("HTML file extension?",
    new String[]{".html",".ht",".web",".php"},
    ".html"));

questions.add(new Question("CSS property for text color?",
    new String[]{"color","font","text","style"},
    "color"));

questions.add(new Question("PHP variables start with?",
    new String[]{"$","#","@","&"},
    "$"));

questions.add(new Question("Backend language?",
    new String[]{"PHP","HTML","CSS","Bootstrap"},
    "PHP"));

questions.add(new Question("Web server example?",
    new String[]{"Apache","Chrome","Edge","Firefox"},
    "Apache"));

%>

<!DOCTYPE html>
<html>
<head>
<title>EduQuiz - Quiz</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Quiz</h2>

<form action="QuizServlet" method="post">

<%
int i = 1;
for(Question q : questions){

    Collections.shuffle(q.options); // 🔥 shuffle here
%>

<div class="question-box">
<p class="question-title">Q<%=i%>. <%=q.question%></p>

<%
for(String opt : q.options){
%>
<label>
<input type="radio" name="q<%=i%>" value="<%=opt%>" required>
<%=opt%>
</label>
<%
}
%>

</div>

<%
i++;
}
%>

<div style="text-align:center;">
<button type="submit">Submit</button>
</div>

</form>
</div>

</body>
</html>