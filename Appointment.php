<?php 
$PageTitle = 'Appointments';
include('header.php')
?>
<main class = "barbershop_main">
    <section Class = "Haircuts">
    <h2 class="section-title">Our Services & Haircuts</h2>
  <div class="haircuts-grid">
    <!-- Repeat this card structure for all 20 haircuts -->
    <div class="haircut-card">
      <img src="fade.webp" alt="Low Fade" class="haircut-img">
      <h3>Low Fade</h3>
      <p class="haircut-price">$30.00</p>
      <p class="haircut-desc">A clean, classic taper fading seamlessly into the skin.</p>
    </div>
    
    <div class="haircut-card">
      <img src="buzz.webp" alt="Buzz Cut" class="haircut-img">
      <h3>Buzz Cut</h3>
      <p class="haircut-price">$20.00</p>
      <p class="haircut-desc">Uniform short length all around for a sharp, low-maintenance look.</p>
    </div>
  </div>
    </section>
    <section Class = "Barbers">
        <table id="Barbers_table">
            <caption class = table_title><strong>Barbers</strong></caption>
            <tr style="margin-bottom: 20px;">
                <td class="Barber_cell">
                    <h2>Barber 1</h2>
                    <button class="BookApp" onclick="Clickbookbarber(this)" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 1 specializes in traditional cuts and beard trims.</p>
                </td>
                <td class="Barber_cell">
                    <h2>Barber 2</h2>
                    <button class="BookApp" onclick="Clickbookbarber(this)" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 2 specializes in modern styles and haircuts.</p>
                </td>
                <td class="Barber_cell">
                    <h2>Barber 3</h2>
                    <button class="BookApp" onclick="Clickbookbarber(this)" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 3 specializes in unique styles and personalized cuts.</p>
                </td>
            </tr>
            <tr>
                <td class="Barber_cell">
                    <h2>Barber 4</h2>
                    <button class="BookApp" onclick="Clickbookbarber(this)" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 4 specializes in fades and creative designs.</p>
                </td>
                <td class="Barber_cell">
                    <h2>Barber 5</h2>
                    <button class="BookApp" onclick="Clickbookbarber(this)" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 5 specializes in classic cuts and grooming services.</p>
                </td>
                <td class="Barber_cell">
                    <h2>Barber 6</h2>
                    <button class="BookApp" onclick="Clickbookbarber(this)" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 6 specializes in trendy styles and color treatments.</p>
                </td>
            </tr>
        </table>
        <div class="Calendar_container">
            <div class="Calendar_wrapper">
            <button onclick="Exitbookbarber()" class="menu-button">
            <span class="dash"></span>
            <span class="dash"></span>
        </button>
            <h1 style="text-align: left;"></h1>
        <?php include('Calendar.php'); ?>
        <script>CreateCalendar();</script>
        </div>
    </div>
    </section>
</main>
</body>
</html>
<?php include ('footer.php');?>