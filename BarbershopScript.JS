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
    "the-fade",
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
  if(calendarDate == Today){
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
    const currentDay = currentDate.getDate();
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
    for(let i = 0; i < 5; i++){
        calendarcontent += "<tr>";
        for(let j = 0; j < 7; j++){
            let currentloopdate = new Date(currentYear, currentMonth, x);
            if(x > daysInMonth || (i == 5 && lastDay < 6)){
                break;
            }
            if(i == 0 && j < firstDay){
                calendarcontent += "<td></td>";
                continue;
            }
            let day = daysinweek[j];
            x++;
            if(isPastDay(currentYear, currentMonth , x)){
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

function SelectDateAndProceed(button) {
    const selectedDay = button.getAttribute('data-date');
    const monthYearText = document.querySelector("#Calendar caption strong").textContent; // e.g., "December 2026"
    
    
    const selectedDateDisplay = document.getElementById('SelectedDateDisplay');
    if (selectedDateDisplay) {
        selectedDateDisplay.textContent = `Selected Date: ${monthYearText.split(' ')[0]} ${selectedDay}, ${monthYearText.split(' ')[1]}`;
    }

    const calendarView = document.getElementById('calendarViewSection');
    const haircutView = document.getElementById('haircutViewSection');
    if (calendarView && haircutView) {
        switchView(calendarView, haircutView);
    }
}

function GoBackToCalendar() {
    const calendarView = document.getElementById('calendarViewSection');
    const haircutView = document.getElementById('haircutViewSection');
    switchView(haircutView, calendarView);
}

function ConfirmationScreen(){
    const Calendar_container = document.querySelector('.Calendar_container');
    const haircutView = document.getElementById('haircutViewSection');
    const confirmationview = document.getElementById('Confirmation_Screen');
    const nearesth1 = Calendar_container.querySelector('h1');
    if (nearesth1) {
        nearesth1.textContent = "Confirm Appointment with " + current_barber;
    }
    switchView(haircutView, confirmationview);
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
    }, 300);
}

function Barberservices(button){
    let lastidchar = button.id.at(-1) - 1;
    let currentservice = barber_services[lastidchar] || [];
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

    const barberNumber = button.id.at(-1);
    document.querySelectorAll('.time-slot-group').forEach((slotGroup) => {
        slotGroup.style.display = slotGroup.dataset.barber === barberNumber ? 'block' : 'none';
    });
    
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

function onetimeslot(){
    let timeslotlist = document.getElementById('Timeslots');
    const checkboxes = timeslotlist.querySelectorAll('input[type="checkbox"]');

    checkboxes.forEach((timeslot) => {
        timeslot.addEventListener('change', () => {
            if(timeslot.checked){
                checkboxes.forEach((box) =>{
                    if(box !== timeslot){
                        box.checked = false;
                    }
                })
            }
        })
    });
}