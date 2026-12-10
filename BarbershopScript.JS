function ClickMenuButton() {
    const navBarbershop = document.querySelector('.nav_barbershop');
    navBarbershop.classList.toggle('clicked');
}

function Clickbookbarber(button) {
const Calendar_container = document.querySelector('.Calendar_container');
    Calendar_container.classList.toggle('active');
    const nearesth1 = Calendar_container.querySelector('h1');
    const parentCell =button.closest('td');
    const nearesth2 = parentCell.querySelector('h2');
    nearesth1.textContent = "Book with " + nearesth2.textContent;
}

function Exitbookbarber(){
    const Calendar_container = document.querySelector('.Calendar_container');
    Calendar_container.classList.remove('active'); 
}

let Today = new Date();
current_hour = Today.getHours();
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
    const currentDate = new Date();
    const currentMonth = currentDate.getMonth();
    const currentYear = currentDate.getFullYear();
    const currentDay = currentDate.getDate();
    const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    const lastDay = new Date(currentYear, currentMonth, daysInMonth).getDay();
    const month = document.querySelector("#Calendar caption strong");
    monthnames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    daysinweek = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
    month.textContent = monthnames[currentMonth] + " " + currentYear;

    let x = 0;
    for(let i = 0; i < 5; i++){
        calendarcontent += "<tr>";
        for(let j = 0; j < 7; j++){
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
                calendarcontent += "<td class='Calendar_day'><div class='cell-wrapper'><span class='day-number'>" + day + "<br><br>" + x + "</span><button class='Book_App' onclick = 'console.log(\"Book button clicked\")'>Book</button></div> </td>";
            }
    }
        calendarcontent += "</tr>";
    }
    calendar.innerHTML = calendarcontent;
}

