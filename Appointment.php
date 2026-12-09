<?php 
$PageTitle = 'Appointments';
include('header.php')
?>
<main class = "barbershop_main">
    <section Class = "Barbers">
        <table id="Barbers_table">
            <caption class = table_title><strong>Barbers</strong></caption>
            <tr style="margin-bottom: 20px;">
                <td class="Barber_cell">
                    <h2>Barber 1</h2>
                    <button class="BookApp" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 1 specializes in traditional cuts and beard trims.</p>
                </td>
                <td class="Barber_cell">
                    <h2>Barber 2</h2>
                    <button class="BookApp" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 2 specializes in modern styles and haircuts.</p>
                </td>
                <td class="Barber_cell">
                    <h2>Barber 3</h2>
                    <button class="BookApp" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 3 specializes in unique styles and personalized cuts.</p>
                </td>
            </tr>
            <tr>
                <td class="Barber_cell">
                    <h2>Barber 4</h2>
                    <button class="BookApp" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 4 specializes in fades and creative designs.</p>
                </td>
                <td class="Barber_cell">
                    <h2>Barber 5</h2>
                    <button class="BookApp" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 5 specializes in classic cuts and grooming services.</p>
                </td>
                <td class="Barber_cell">
                    <h2>Barber 6</h2>
                    <button class="BookApp" style="font-size:1em; padding: 10px 20px;">Book Appointment</button>
                    <br>
                    <p>Barber 6 specializes in trendy styles and color treatments.</p>
                </td>
            </tr>
        </table>
        <div class="Calendar_container">
            <h1 style="text-align: left;">Select a Date</h1>
        <?php include('Calendar.php'); ?>
        <script>CreateCalendar();</script>
    </div>
    </section>
</main>
</body>
</html>
<?php include ('footer.php');?>