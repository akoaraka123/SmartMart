<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>SmartMart Registration</title>
<style>
body {
    font-family: Arial;
    background-color: #e8e8e8;
    margin: 0;
    padding: 20px;
}

.container {
    width: 500px;
    margin: 50px auto;
    background-color: white;
    padding: 30px;
    border: 2px solid #333;
}

h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

form {
    width: 100%;
}

input, select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #999;
    font-size: 14px;
}

button {
    width: 100%;
    padding: 12px;
    background-color: #4CAF50;
    color: white;
    border: none;
    font-size: 16px;
    cursor: pointer;
    margin-top: 10px;
}

button:hover {
    background-color: #45a049;
}

.note {
    text-align: center;
    color: #666;
    font-size: 13px;
    margin-bottom: 20px;
}
</style>
</head>
<body>

<div class="container">
    <h2>SmartMart Customer Registration</h2>
    <p class="note">Fill up the form below</p>
    <form action="save_customer.php" method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email Address" required><br>
        <input type="text" name="address" placeholder="Address" required><br>
        <select name="membership" required>
            <option value="">Select Membership Type</option>
            <option value="None">None</option>
            <option value="Silver">Silver</option>
            <option value="Gold">Gold</option>
            <option value="Premium">Premium</option>
        </select><br>
        <input type="number" name="loyaltyPoints" placeholder="Loyalty Points (Optional)"><br>
        <button type="submit">Submit Registration</button>
    </form>
</div>

</body>
</html>
