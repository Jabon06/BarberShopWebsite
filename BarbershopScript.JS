function ClickMenuButton() {
    console.log("Menu button clicked");
    const navBarbershop = document.querySelector('.nav_barbershop');
    navBarbershop.classList.toggle('clicked');
}
function CreateCalendar(){
    let calendarcontent = "";
    let x = 1;
    const calendar = document.getElementById("calendar_cell");
    const currentDate = new Date();
    const currentMonth = currentDate.getMonth();
    const currentYear = currentDate.getFullYear();
    const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    const lastDay = new Date(currentYear, currentMonth, daysInMonth).getDay();
    const month = document.querySelector("#Calendar caption strong");
    monthnames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    daysinweek = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
    month.textContent = monthnames[currentMonth] + " " + currentYear;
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
            calendarcontent += "<td class='Calendar_day'><div class='cell-wrapper'><span class='day-number'>" + day + "<br><br>" + x++ + "</span><button class='Book_App' onclick = 'console.log(\"Book button clicked\")'>Book</button></div> </td>";

        }
        calendarcontent += "</tr>";
    }
    calendar.innerHTML = calendarcontent;
}

