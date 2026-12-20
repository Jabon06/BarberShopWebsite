const barber_services = [
  // Barber 1: Traditional Cuts & Beard Trims
  [
    "the-side-part",
    "the-crew-cut",
    "beard-trim",
    "beard-shaping",
    "9am",
    "10am",
    "11am",
    "1pm",
    "2pm",
    "3pm",
    "4pm"
  ],
  
  // Barber 2: Modern Styles & Haircuts
  [
    "classic-quiff",
    "undercut",
    "hair-wash",
    "hair-styling",
    "10am",
    "11am",
    "12pm",
    "2pm",
    "3pm",
    "4pm",
    "5pm"
  ],
  
  // Barber 3: Unique Styles & Personalized Cuts
  [
    "long-round-layered",
    "tousled-the-bad-boy-cut",
    "kids-haircut",
    "11am",
    "12pm",
    "1pm",
    "3pm",
    "4pm",
    "5pm",
    "6pm"
  ],
  
  // Barber 4: Fades & Creative Designs
  [
    "drop-fade",
    "low-fade",
    "high-fade",
    "taper-fade",
    "line-up-shape-up",
    "9am",
    "10am",
    "11am",
    "12pm",
    "1pm",
    "2pm",
    "4pm",
    "5pm"
  ],
  
  // Barber 5: Classic Cuts & Grooming Services
  [
    "classic-pompadour",
    "the-buzz-cut-military-cut",
    "bald-head",
    "hot-towel-shave",
    "eyebrow-trim",
    "11am",
    "12pm",
    "1pm",
    "2pm",
    "3pm",
    "5pm",
    "6pm",
    "7pm",
    "8pm"
  ],
  
  // Barber 6: Trendy Styles & Color Treatments
  [
    "undercut",
    "tousled-the-bad-boy-cut",
    "classic-pompadour",
    "the-side-part",
    "color-treatments",
    "11am",
    "12pm",
    "1pm",
    "2pm",
    "3pm",
    "4pm",
    "6pm",
    "7pm",
    "8pm"
  ]
];

let current_barber = '';
function ClickMenuButton() {
    const navBarbershop = document.querySelector('nav.nav_barbershop');
    if (navBarbershop) {
        navBarbershop.classList.toggle('clicked');
    }
}

function Clickbookbarber(button) {
    resetCart(); // clear any selections left over from a different barber
    Barberservices(button);
    const Calendar_container = document.querySelector('.Calendar_container');
    if (!Calendar_container) return;

    Calendar_container.classList.toggle('active');
    const nearesth1 = Calendar_container.querySelector('h1');
    const parentCell = button.closest('td');
    const nearesth2 = parentCell ? parentCell.querySelector('h2') : null;
    if (nearesth1 && nearesth2) {
        current_barber = nearesth2.textContent;
        nearesth1.textContent = "Book with " + nearesth2.textContent;
    }
}

let Today = new Date();
let current_hour = Today.getHours();
let closingdate = new Date();
closingdate.setHours(0,0,0,0);

function isPastDay(year, month, day) {
  const calendarDate = new Date(year, month, day);
  // Two Date objects are never == to each other, so compare them as text
  if(calendarDate.toDateString() === Today.toDateString()){
    return current_hour > 21;
  }
  return calendarDate < closingdate
}
function CreateCalendar(){
    let calendarcontent = "";
    const calendar = document.getElementById("calendar_cell");
    if (!calendar) return;

    const currentDate = new Date();
    const currentMonth = currentDate.getMonth();
    const currentYear = currentDate.getFullYear();
    const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    const lastDay = new Date(currentYear, currentMonth, daysInMonth).getDay();
    const month = document.querySelector("#Calendar caption strong");
    const monthnames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    const daysinweek = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
    if (month) {
        month.textContent = monthnames[currentMonth] + " " + currentYear;
    }

    let x = 0;
    // Some months need 6 rows (e.g. 31 days starting on a Friday)
    for(let i = 0; i < 6; i++){
        if (x >= daysInMonth) break;
        calendarcontent += "<tr>";
        for(let j = 0; j < 7; j++){
            if(x >= daysInMonth){
                break;
            }
            if(i == 0 && j < firstDay){
                calendarcontent += "<td></td>";
                continue;
            }
            let day = daysinweek[j];
            x++;
            let closed_day = 1;
            if(isPastDay(currentYear, currentMonth , x) || j == closed_day){
            calendarcontent += "<td class='Calendar_day pastday'><div class='cell-wrapper'><span class='day-number'>" + day + "<br><br>" + x + "</span></div> </td>";
        }
        else
            {
                calendarcontent += "<td class='Calendar_day'><div class='cell-wrapper'><span class='day-number'>" + day + "<br><br>" + x + "</span><button class='Book_App' data-date='" + x + "' onclick='SelectDateAndProceed(this)'>Book</button></div> </td>";
            }
    }
        calendarcontent += "</tr>";
    }
    calendar.innerHTML = calendarcontent;
}
let selected_date = '';
function SelectDateAndProceed(button) {
    const selectedDay = button.getAttribute('data-date');
    const monthYearText = document.querySelector("#Calendar caption strong").textContent; // e.g., "December 2026"
    
    
    const selectedDateDisplay = document.getElementById('SelectedDateDisplay');
    if (selectedDateDisplay) {
        selectedDateDisplay.textContent = `Selected Date: ${monthYearText.split(' ')[0]} ${selectedDay}, ${monthYearText.split(' ')[1]}`;
        selected_date = selectedDateDisplay.textContent;
    }

    const calendarView = document.getElementById('calendarViewSection');
    const haircutView = document.getElementById('haircutViewSection');
    if (calendarView && haircutView) {
        switchView(calendarView, haircutView);
    }
    markTakenSlots();
}

function GoBackToCalendar() {
    const calendarView = document.getElementById('calendarViewSection');
    const haircutView = document.getElementById('haircutViewSection');
    const confirmationview = document.getElementById('Confirmation_Screen');
    switchView(haircutView, calendarView);
    switchView(confirmationview,calendarView);
}

function GoBackToCart() {
    const haircutView = document.getElementById('haircutViewSection');
    const confirmationview = document.getElementById('Confirmation_Screen');
    switchView(confirmationview, haircutView);
}

function ConfirmationScreen(){
    // Don't let people confirm an empty cart
    const picked = document.querySelectorAll('.schedule li:not(.timeslot) input:checked');
    if (!selected_time) {
        alert('Please pick a time slot.');
        return;
    }
    if (picked.length === 0) {
        alert('Please choose at least one service.');
        return;
    }

    const Calendar_container = document.querySelector('.Calendar_container');
    const haircutView = document.getElementById('haircutViewSection');
    const confirmationview = document.getElementById('Confirmation_Screen');
    const nearesth1 = Calendar_container.querySelector('h1');
    if (nearesth1) {
        nearesth1.textContent = "Confirm Appointment with " + current_barber;
    }
    switchView(haircutView, confirmationview);
    checkoutlist();
}

function switchView(hideView, showView) {
    hideView.classList.remove('active');
    hideView.classList.add('hidden');
    showView.classList.remove('hidden');
    showView.classList.add('active');
}

function Exitbookbarber(){
    const Calendar_container = document.querySelector('.Calendar_container');
    if (Calendar_container) {
        Calendar_container.classList.remove('active');
    }
    
    setTimeout(() => {
        document.getElementById('calendarViewSection').classList.add('active');
        document.getElementById('calendarViewSection').classList.remove('hidden');
        document.getElementById('haircutViewSection').classList.add('hidden');
        document.getElementById('haircutViewSection').classList.remove('active');
        document.getElementById('Confirmation_Screen').classList.add('hidden');
        document.getElementById('Confirmation_Screen').classList.remove('active');
    }, 300);
}

let currentservice = null;

function Barberservices(button){
    let lastidchar = button.id.at(-1) - 1;
    currentservice = barber_services[lastidchar] || [];
    const listItems = document.querySelectorAll('.schedule li');
    listItems.forEach((item) => {
        const exists = currentservice.includes(item.id);
        if (exists) {
            item.style.display = 'block'; // Show if the barber does this service

            }
         else {
            item.style.display = 'none';  // Hide if they do not
        }
    });

}

// Clears every checkbox and running total so each booking starts fresh
function resetCart(){
    document.querySelectorAll('.schedule input[type="checkbox"]').forEach((box) => {
        box.checked = false;
    });
    currenttotal = 0;
    currenttime = 0;
    selected_time = '';
    selected_date = '';
    const textoutput = document.getElementById('cost_time');
    if (textoutput) textoutput.textContent = '';
}
let currenttotal = 0;
let currenttime = 0;
function updatetotals(event){

    let listitem = event.target.closest('li');
    if(!listitem) return;
    const cost = Number(listitem.dataset.cost) || 0;
    const time = Number(listitem.dataset.time) || 0;

        if(event.target.checked){
        currenttotal += cost;
        currenttime += time;
        console.log('added');
        }
        else{
        currenttotal -= Number(listitem.dataset.cost);
        currenttime -= Number(listitem.dataset.time);
        console.log('subtracted');
        }
        let textouput = document.getElementById('cost_time');
        textouput.innerHTML = "Total: $" + currenttotal + " Time: " + currenttime + " mins.";
}
// The chosen time lives in its own variable, so it never gets
// added to a barber's list in barber_services
let selected_time = '';

function onetimeslot(){
    const checkboxes = document.querySelectorAll('#Timeslots input[type="checkbox"]');
    checkboxes.forEach((timeslot) => {
        timeslot.addEventListener('change', () => {
            if (timeslot.checked) {
                // Only one time slot can be checked at once
                checkboxes.forEach((box) => {
                    if (box !== timeslot) box.checked = false;
                });
                selected_time = timeslot.closest('label').textContent.trim();
            } else {
                selected_time = '';
            }
        });
    });
}

function checkoutlist() {
    const checkout = document.getElementById('checkout');
    if (!checkout) return;

    const checked = document.querySelectorAll('.schedule li:not(.timeslot) input:checked');
    let total = 0;
    let minutes = 0;

    let html = `<li><span>Barber</span><span>${current_barber}</span></li>`;
    html += `<li><span>Date</span><span>${selected_date.replace('Selected Date: ', '')}</span></li>`;
    html += `<li><span>Time</span><span>${selected_time}</span></li>`;

    const services = [];
    checked.forEach((box) => {
        const li = box.closest('li');
        const cost = Number(li.dataset.cost) || 0;
        total += cost;
        minutes += Number(li.dataset.time) || 0;
        services.push(li.dataset.name);
        html += `<li><span>${li.dataset.name}</span><span>${cost ? '$' + cost.toFixed(2) : 'Price varies'}</span></li>`;
    });

    html += `<li class="total"><span>Total (about ${minutes} min)</span><span>$${total.toFixed(2)}</span></li>`;
    checkout.innerHTML = html;

    // Each time slot is one hour, so warn if the services won't fit
    const warning = document.getElementById('time_warning');
    if (warning) {
        warning.textContent = minutes > 60
            ? 'Heads up: these services take longer than your one-hour slot.'
            : '';
    }

    // Fill in the hidden form field that gets sent to BookAppointment.php
    const bookingData = document.getElementById('bookingData');
    if (bookingData) {
        bookingData.value = JSON.stringify({
            barber: current_barber,
            date: selected_date.replace('Selected Date: ', ''),
            time: selected_time,
            services: services,
            total: total,
            minutes: minutes
        });
    }
}

function saveBookingLocally() {
    const bookings = JSON.parse(localStorage.getItem('bookings') || '[]');
    bookings.push({
        barber: current_barber,
        date: selected_date,
        time: selected_time.split(' - ')[0]   // "9am - 10am" becomes "9am", matching the li ids
    });
    localStorage.setItem('bookings', JSON.stringify(bookings));
}

function getTakenSlots() {
    const bookings = JSON.parse(localStorage.getItem('bookings') || '[]');
    return bookings
        .filter(b => b.barber === current_barber && b.date === selected_date)
        .map(b => b.time);
}

// takenTimes is an array like ["9am", "2pm"]
function markTakenSlots() {
    const takenTimes = getTakenSlots();
    document.querySelectorAll('#Timeslots li').forEach((li) => {
        const box = li.querySelector('input');
        const taken = takenTimes.includes(li.id);

        box.disabled = taken;
        if (taken && box.checked) {
            box.checked = false;   // un-check it if they had picked it
            selected_time = '';
        }
        // toggle adds the class when taken is true and removes it when false,
        // so changing dates or barbers resets the slots automatically
        li.classList.toggle('greyed-out', taken);
    });
}