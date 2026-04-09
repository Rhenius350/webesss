<%@ page session="true" %>
<%
    String user = (String) session.getAttribute("username");
    if(user == null){
        response.sendRedirect("login.jsp");
        return;
    }
%>
<!DOCTYPE html>
<html>
<head>
    <title>Home - OnlineFoodApp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Welcome, <%= user %>!</h2>

    <form action="AddToCartServlet" method="post">
        <h3>Food Menu</h3>
        <label>Pizza - 200</label>
        <input type="number" name="quantity_Pizza" min="0" value="0">
        <br>
        <label>Burger - 100</label>
        <input type="number" name="quantity_Burger" min="0" value="0">
        <br>
        <label>Pasta - 150</label>
        <input type="number" name="quantity_Pasta" min="0" value="0">
        <br><br>
        <button type="submit">Add to Cart</button>
    </form>

    <br>
    <a href="cart.jsp"><button>View Cart</button></a>
    <a href="LogoutServlet"><button>Logout</button></a>
</div>
</body>
</html>