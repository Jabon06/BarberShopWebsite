<?php
$PageTitle = 'Barbershop';
include('header.php');
?>
    <main class="barbershop_main">

        <section id="Home">
        <h1 class = "Message">  PRECISION. 
STYLE. QUALITY.</h1>
        <h2 style="margin-bottom: 50px;">WCC'S MOST FAMOUS BARBERSHOP</h2>
        <a href="Appointment.php" class="BookApp">Book an Appointment</a>
        <p style="font-size: 1em; margin-top: 40px; "  >Valhalla, NY EST. 2026</p>
        </section>

      <section id="About"> 
    <div class="About"> 
        <h1 style="text-align: left;">About Us</h1> 
        <p class="barbershop_text"> 
        Welcome to WCC's Barbershop! We are a family-owned business that has been serving the community for over 20 years. Our team of experienced barbers is dedicated to providing high-quality haircuts and grooming services for men, women, and children. We take pride in our work and strive to create a welcoming and comfortable environment for all of our clients. Whether you're looking for a classic haircut or a modern style,we have the skills and expertise to help you look and feel your best. Thank you for choosing WCC's Barbershop! 
    </p> 
    </div> 

    <div class="Img"> 
        <aside style="text-align: right;">
        <img src="Barbershoplounge.jpg" class="barbershop_image" style="width: 100%; height: auto;">
        </aside> 
    </div> 
    </section>

    <section id="Contact">
        <div class="Contact">
    <h3 style="color: Tan; border-left: 3px solid Tan; padding-left: 10px;"> Located at 75 grasslands Rd Valhalla, NY</h3>
       <br>
       <h3 style="color: Tan; border-left: 3px solid Tan; padding-left: 10px;"> Contact: <a href="tel:+19141234567" Class="Telephone">(914) 123-4567</a><h3>
       <hr>
       <h2 style="text-align: left; margin-left: 60px;">Hours Of Operation</h2>
         <table id = "Hours">
            <tr>
                <th style="text-decoration: underline;">Day</th>
                <th style="text-decoration: underline;">Hours</th>
                <tr>
                    <td>Monday</td>
                    <td>9am - 9pm</td>
                </tr>
                <tr>
                    <td>Tuesday</td>
                    <td>9am - 9pm</td>
                </tr>
                <tr>
                    <td>Wednesday</td>
                    <td>9am - 9pm</td>
                </tr>
                <tr>
                    <td>Thursday</td>
                    <td>9am - 9pm</td>
                </tr>
                <tr>
                    <td>Friday</td>
                    <td>10am - 8pm</td>
                </tr>
                 <tr>
                    <td>Saturday</td>
                    <td>11am - 7pm</td>
                </tr>
                <tr>
                    <td>Sunday</td>
                    <td>11am - 6pm</td>
                </tr>
        </table>
    </div>
    </section>
</body>
<?php
include ('footer.php');
?>
</html>