<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DerlyNails - Price List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('img/LogoRosa.png') }}">
    <link rel="stylesheet" href="{{ asset('css/priceList.css') }}">
</head>
<body>
    <section class="price-section">
        <h1 class="price-title">Price List</h1>
        <p class="price-subtitle">Find the best beauty and nail art services with their estimated times.</p>

        <div class="price-table-container">
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Price</th>
                        <th>Estimated Time</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Manicure</td>
                        <td>$20</td>
                        <td>2 hours</td>
                    </tr>
                    <tr>
                        <td>Pedicure</td>
                        <td>$30</td>
                        <td>2.5 hours</td>
                    </tr>
                    <tr>
                        <td>Acrylic Nails</td>
                        <td>$50</td>
                        <td>3 hours</td>
                    </tr>
                    <tr>
                        <td>Gel Nails</td>
                        <td>$40</td>
                        <td>2.5 hours</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="back-home">
            <a href="{{ url('/') }}">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </section>
</body>
</html>
