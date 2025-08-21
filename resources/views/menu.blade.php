<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('image/domino_logo.png') }}">
    <script src="{{ asset('js/template.js') }}" defer></script>
    <script src="{{ asset('js/menu.js') }}" defer></script>
</head>
<body style="margin: 0;">
    <div id="preloader"></div>
    <div class="menu">
        <div class="container_menu">
            <div class="container_menu_left">
                <ul>
                    <a href="/"><li><img src="{{ asset('image/domino_logo.png') }}" width="65" height="65"></li></a>
                    <a href="/"><li>Home</li></a>
                    <a href="{{ route('menu') }}"><li>Menu</li></a>
                    <a href="cart"><li>Order</li></a>
                    <a href="contact"><li>Contact</li></a>
                </ul>
            </div>
            <div class="container_menu_right">
                <ul>
                    <li><p id="numberItemInCart">0</p></li>
                    <li><a href="cart"><img src="{{ asset('icon/cart.png') }}" width="25" height="25"></a></li>
                    <li><a href="account"><img src="{{ asset('icon/user.png') }}" width="23" height="23"></a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="body_container">
        <div class="menu_container">
            @foreach ($categories as $category)
                <h1>{{ $category->category_name }}</h1>
                <div class="pizza">
                    <div class="pizza_menu">
                        @foreach ($category->products as $product)
                            <div class="menu">
                                <img src="{{ asset($product->image) }}" alt="{{ $product->product_name }}">
                                <div class="info_bar">
                                    <p><b>{{ $product->product_name }}</b><br>{{ number_format($product->price, 2) }}$</p>
                                    <button class="add-to-cart" 
                                            data-id="{{ $product->id }}" 
                                            data-name="{{ $product->product_name }}" 
                                            data-price="{{ $product->price }}">Add to Cart</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <footer style="background-color: #0b648f; margin-top: 50px;">
        <div class="footer_table">
            <table>
                <tr>
                    <td>
                        <div class="footer_left">
                            <p>Our Social media:</p>
                            <ul>
                                <li><a href="https://www.facebook.com/DominosPizzaCambodia/" target="_blank"><img src="{{ asset('icon/facebook.png') }}"></a></li>
                                <li><a href="https://www.instagram.com/dominos/?hl=en" target="_blank"><img src="{{ asset('icon/instagram.png') }}"></a></li>
                                <li><a href="https://www.tiktok.com/@dominos.pizza.cam" target="_blank"><img src="{{ asset('icon/tiktok.png') }}"></a></li>
                                <li><a href="https://www.youtube.com/@dominos" target="_blank"><img src="{{ asset('icon/youtube.png') }}"></a></li>
                            </ul>
                        </div>
                    </td>
                    <td><div class="footer_right"></div></td>
                </tr>
            </table>
        </div>
        <div class="description">
            <p><br><br>Any Delivery Charge is not a tip paid to your driver.<br>Please reward your driver for awesomeness. Our drivers carry less than 10$. Minimum purchase required for delivery. Payment is strictly Cash On Delivery.<br><br>Operating hours: 10:00 AM - 10:00 PM. Delivery service from 10:00 AM - 9:30 PM.<br><br>Domino's Pizza Cambodia reserves the right to modify this policy. Major changes will be posted on our homepage.<br><br>Our Guarantee: If you're not satisfied with your Domino's Pizza experience, we'll make it right or refund your money.</p>
        </div>
    </footer>
</body>
</html>