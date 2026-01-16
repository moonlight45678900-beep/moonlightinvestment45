<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoonlightINV Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


    <div class="main">

        <div class="topbar">
            <h1>Dashboard</h1>
            <div class="user-box">
                <img src="https://i.ibb.co/sWWtWZf/user.png" alt="User">
                <span>Welcome, Investor</span>
            </div>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Total Balance</h3>
                <p class="amount">$12,540.00</p>
                <span class="sub">Updated just now</span>
            </div>

            <div class="card">
                <h3>Active Investments</h3>
                <p class="amount">$8,200.00</p>
                <span class="sub">4 Running Plans</span>
            </div>

            <div class="card">
                <h3>Profit Earned</h3>
                <p class="amount">$1,920.00</p>
                <span class="sub">Since Registration</span>
            </div>

        </div>

        <h2 class="section-title">Recent Transactions</h2>

        <div class="table-box">
            <table>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>

                <tr>
                    <td>Dec 03, 2025</td>
                    <td>Deposit</td>
                    <td>$500</td>
                    <td><span class="badge success">Completed</span></td>
                </tr>

                <tr>
                    <td>Dec 02, 2025</td>
                    <td>Investment</td>
                    <td>$300</td>
                    <td><span class="badge pending">Pending</span></td>
                </tr>

                <tr>
                    <td>Dec 01, 2025</td>
                    <td>Withdrawal</td>
                    <td>$250</td>
                    <td><span class="badge failed">Failed</span></td>
                </tr>

            </table>
        </div>

    </div>

    <h3>Deposit</h3>

<form action="/moonlightt/deposit.php" method="POST">
    <input 
        type="number" 
        name="amount" 
        placeholder="Enter amount" 
        step="0.01" 
        min="1"
        required
    ><br><br>

    <button type="submit" class="dp">Deposit</button>
</form>





</body>
</html>
