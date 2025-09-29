<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <title>Minute Burger</title>
  <style>
    body {
      font-family: Arial, sans-serif;
    }
    .form-container {
      max-width: 600px;
      margin: auto;
      padding: 20px;
    }
    .form-row {
      display: flex;
      gap: 10px;
      margin-bottom: 15px;
    }
    input, select, textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }
    textarea {
      resize: vertical;
      min-height: 80px;
    }
    .submit-btn {
      padding: 12px;
      background-color: #007BFF;
      border: none;
      border-radius: 6px;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }
    .submit-btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  echo "<h3>Form Submission Result:</h3>";
  echo "First Name: " . htmlspecialchars($_POST['first_name']) . "<br>";
  echo "Last Name: " . htmlspecialchars($_POST['last_name']) . "<br>";
  echo "Email: " . htmlspecialchars($_POST['email']) . "<br>";
  echo "Mobile: " . htmlspecialchars($_POST['mobile']) . "<br>";
  echo "Region: " . htmlspecialchars($_POST['region']) . "<br>";
  echo "Capital: " . htmlspecialchars($_POST['capital']) . "<br>";
  echo "Franchise Location: " . htmlspecialchars($_POST['franchise_location']) . "<br>";
  echo "Questions: " . htmlspecialchars($_POST['questions']) . "<br>";
}
?>

<body class="font-sans">

  <!-- Navbar -->
  <nav class="bg-[#FF8201] text-[#402514] sticky top-0 w-full shadow z-50">
    <div class="container mx-auto flex justify-between items-center p-4">
      <a href="#home" class="w-20 h-20"><img src="logo.png" alt="MB"></a>
      <ul class="flex space-x-6 text-lg font-bold">
        <li><a href="#about" class="hover:text-[#FFF4E8] hover:underline decoration-[#FFF4E8]">About Us</a></li>
        <li><a href="#history" class="hover:text-[#FFF4E8] hover:underline decoration-[#FFF4E8]">History</a></li>
        <li><a href="#contact" class="hover:text-[#FFF4E8] hover:underline decoration-[#FFF4E8]">Contact Us</a></li>
      </ul>
    </div>
  </nav>

  <!-- Home Section -->
  <section id="home" class="bg-[url(mbbg.png)] bg-fixed flex flex-col justify-center items-center text-center mx-auto py-60 scroll-mt-25">
    <div class="flex justify-center items-center gap-20">
      <div class="flex flex-col">
        <h1 class="text-7xl font-bold text-[#FF8200]">Take a Bite Out of Success:</h1>
        <h1 class="text-7xl font-bold text-[#402514]">Build Something Profitable</h1>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="bg-white mx-auto py-20 scroll-mt-20">
    <div class="flex gap-30">
      <div class="text-5xl font-bold text-[#402514] px-15">
        <h1>We Create Everyday <span class="text-[#FF8200]">Happiness</span></h1>
        <h1>by Serving More <span class="text-[#FF8200]">Delicious</span>,</h1>
        <h1>More <span class="text-[#FF8200]">Affordable</span> and</h1>
        <h1>More <span class="text-[#FF8200]">Nutritious</span> Food</h1>
      </div>
      <img src="Borger.png" class="rounded-full bg-[#FFF4E8] w-100 h-70" alt="">
    </div>

    <div class="px-5">
      <h2 class="text-2xl text-left text-[#402514] pt-10 pl-10 pr-170">
        For over 40 years Minute Burger has created everyday happiness through emotional connection and the positive impact the food will have on customers’ lives, Appeals to the primary sensory experience and ensures customer satisfaction by serving delicious food.
      </h2>
      <h2 class="text-2xl text-left text-[#402514] py-7 pl-10 pr-170">
        We make it affordable and address the key consumer concern and makes the brand accessible to a wider audience and lastly we prioritized the health and well-being, a growing concern for many consumers by making all products nutritious.
      </h2>
    </div>
  </section>

  <!-- History Section -->
  <section id="history" class="bg-[url(brgbg.png)] bg-cover bg-center p-20 scroll-mt-20">
    <div class="item-center text-center pb-6">
      <h2 class="text-5xl font-bold text-[#402514]">The Minute Burger Journey</h2>
      <h2 class="text-xl text-[#402514] pt-5">Bringing affordable, freshly cooked burgers to every Filipino.</h2>

      <div class="container mx-auto mt-10 max-w-4xl bg-[#FFF4E8] px-10 rounded-2xl">
        <h1 class="text-2xl pt-10 text-[#402514]">
        Since 1982, Minute Burger has been serving Filipinos with delicious, freshly cooked burgers that are big on taste but light on the budget. Built on the idea of providing affordable and convenient meals, we quickly became known for our signature Buy One, Take One burgers an offer that generations of customers have grown to love.
        </h1>
        <h1 class="text-2xl pt-5 text-[#402514]">
        In the 1990s, we opened our doors to franchising, giving entrepreneurs across the country the opportunity to grow with us. Now we’re proud to have hundreds of branches nationwide.
        </h1>
        <h1 class="text-2xl pt-5 text-[#402514] pb-10">
        From our humble beginnings to becoming one of the most trusted and recognizable burger brands in the Philippines, we remain committed to serving quality food that’s always affordable, always satisfying, and always made for you.
        </h1>
      </div>
    </div>
  </section>

  <!-- Contact Us Section -->
  <section id="contact" class="bg-[url(mbbg.png)] p-10 bg-fixed scroll-mt-20">
    <div class="bg-white p-20 container mx-auto my-10 rounded-2xl">
      <div class="text-[#402514]">
        <h2 class="text-4xl font-bold text-[#402514]">Interested in Franchising?</h2>
        <h1 class="pb-10">
          Join a Proven Brand with a Commitment to Quality, Innovation, and <br>
          Success - <span class="font-bold">Let’s Build the Future Together</span>
        </h1>
      </div>

      <div>
        <form method="post" action="">
          <!-- First and Last Name -->
          <div class="form-row">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
          </div>
          <!-- Email and Mobile -->
          <div class="form-row">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="mobile" placeholder="Mobile Number" required>
          </div>
          <div class="px-50 py-5">
            <input class="bg-[#599441] h-15 hover:bg-[#2B5818] text-white font-semibold text-2xl" type="submit" value="Start Your Journey" class="submit-btn">
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="bg-[#FD8F1D] text-[#402514] text-center p-4">
        <div class="flex justify-center space-x-6 mb-4">
          <a href="https://www.facebook.com/MinuteBurger/" target="_blank" class="hover:text-blue-600 text-2xl">
            <i class="fab fa-facebook"></i>
          </a>
          <a href="https://www.instagram.com/minuteburger/" target="_blank" class="hover:text-pink-500 text-2xl">
            <i class="fab fa-instagram"></i>
          </a>
        </div>
          <p class="font-bold">&copy; 2025 Minute Burger</p>
          <p>Minute Burger is a division of Leslie Corporation</p>
    </div>
  </footer>
</body>
</html>
