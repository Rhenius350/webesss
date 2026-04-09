```jsp
<%@ page session="true" %>
<%@ page import="java.util.*" %>

<%
    String user = (String) session.getAttribute("username");
    if(user == null){
        response.sendRedirect("login.jsp");
        return;
    }

    Map<String,Integer> cart = (Map<String,Integer>) session.getAttribute("cart");

    Map<String,Integer> prices = new HashMap<>();
    prices.put("Pizza", 200);
    prices.put("Burger", 100);
    prices.put("Pasta", 150);

    int total = 0;
%>

<!DOCTYPE html>
<html>
<head>
    <title>Cart - OnlineFoodApp</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Your Cart</h2>

<%
if(cart == null || cart.isEmpty()){
%>

<p>Your cart is empty. Please add items from the menu.</p>

<%
}else{
%>

<table border="1" cellpadding="8">

<tr>
<th>Item</th>
<th>Quantity</th>
<th>Price</th>
<th>Remove</th>
</tr>

<%
for(String item : cart.keySet()){

    int qty = cart.get(item);
    int price = prices.getOrDefault(item,0) * qty;
    total += price;
%>

<tr>

<td><%= item %></td>

<td><%= qty %></td>

<td><%= price %></td>

<td>
<form action="RemoveItemServlet" method="post">

<input type="hidden" name="item" value="<%= item %>">

<button type="submit">Remove</button>

</form>
</td>

</tr>

<%
}
%>

</table>

<h3>Total Price : <%= total %></h3>

<%
}
%>

<br>

<a href="home.jsp">
<button>Back to Menu</button>
</a>

<a href="LogoutServlet">
<button>Logout</button>
</a>

</div>

</body>
</html>
```
