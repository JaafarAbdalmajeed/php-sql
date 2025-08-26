<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Report</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">

        <div class="navbar">
            <div class="navbar-brand">Customer Report System</div>
        </div>

        <h1>Customer Report</h1>


        <div class="search-form">
            <form id="searchForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="q" placeholder="Search name or email">
                    </div>
                    <div class="form-group">
                        <label for="sort" class="form-label">Sort By</label>
                        <select class="form-select" id="sort" name="sort">
                            <option value="spent">Total Spent</option>
                            <option value="last">Last Order Date</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="dir" class="form-label">Order</label>
                        <select class="form-select" id="dir" name="dir">
                            <option value="DESC">Descending</option>
                            <option value="ASC">Ascending</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-outline-secondary" onclick="resetSearch()">Reset</button>
                    </div>
                </div>
            </form>
        </div>


        <div id="loadingIndicator" class="loading-indicator" style="display: none;">
            <div class="spinner"></div>
            <p>Loading...</p>
        </div>


        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Orders Count</th>
                        <th>Total Spent</th>
                        <th>Avg Order Value</th>
                        <th>Last Order Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="customersTableBody">
                </tbody>
            </table>
        </div>


        <div class="pagination-container">
            <ul class="pagination" id="paginationContainer">
            </ul>
        </div>
    </div>


    <script src="assets/js/report.js"></script>
</body>
</html>
