const barber_services = [
  // Barber 1: Traditional Cuts & Beard Trims
  [
    "the-side-part",
    "the-crew-cut",
    "beard-trim",
    "beard-shaping"
  ],
  
  // Barber 2: Modern Styles & Haircuts
  [
    "classic-quiff",
    "undercut",
    "hair-wash",
    "hair-styling"
  ],
  
  // Barber 3: Unique Styles & Personalized Cuts
  [
    "long-round-layered",
    "tousled-the-bad-boy-cut",
    "kids-haircut"
  ],
  
  // Barber 4: Fades & Creative Designs
  [
    "the-fade",
    "low-fade",
    "high-fade",
    "taper-fade",
    "line-up-shape-up"
  ],
  
  // Barber 5: Classic Cuts & Grooming Services
  [
    "classic-pompadour",
    "the-buzz-cut-military-cut",
    "bald-head",
    "hot-towel-shave",
    "eyebrow-trim"
  ],
  
  // Barber 6: Trendy Styles & Color Treatments
  [
    "undercut",
    "tousled-the-bad-boy-cut",
    "classic-pompadour",
    "the-side-part",
    "color-treatments"
  ]
];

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
    let cost = '';
    let time = '';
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
let currenttotal = 0;
let currenttime = 0;

function selectedoption(){
    const listItems = document.querySelectorAll('.schedule li');
    listItems.forEach((item) => {
        if(item.style.display == 'block'){
            const checkbox = item.querySelector('input[type="checkbox"]');

        if (checkbox) {
            checkbox.removeEventListener('change', updatetotals);
            checkbox.addEventListener('change', updatetotals);
        }
        
    }
});
}

function updatetotals(event){
    event.stopPropagation();

        if(event.target.checked){
        currenttotal += Number(listitem.dataset.cost);
        currenttime += Number(listitem.dataset.time);
        console.log('added');
        }
        else{
        currenttotal -= Number(listitem.dataset.cost);
        currenttime -= Number(listitem.dataset.time);
        console.log('subtracted');
        }
        console.log("Total Cost: $" + currenttotal + " " + "Total Time: " + currenttime + " mins.");
}
selectedoption();